<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Category, Enquiry, MenuItem};
use App\Support\RichText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * One generic CRUD controller driven by config/admin.php
 */
class ResourceController extends Controller
{
    protected function cfg(string $resource): array
    {
        return config("admin.resources.$resource") ?? abort(404);
    }

    protected function modelClass(array $cfg): string
    {
        return 'App\\Models\\'.$cfg['model'];
    }

    public function index(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        $model = $this->modelClass($cfg);

        $query = $model::query();
        if ($request->user()->isEditor() && $resource === 'posts') {
            $query->where('author_id', $request->user()->id);
        }
        $filterCategories = [];
        $filterForms = collect();
        if (isset($cfg['menu_location'])) {
            $query->where('location', $cfg['menu_location']);
        }
        foreach ($cfg['columns'] as $col) {
            if (str_contains($col[0], '.')) {
                $query->with(explode('.', $col[0])[0]);
            }
        }

        $request->validate(['search' => 'nullable|string|max:255']);
        if ($request->filled('search')) {
            $term = '%'.$request->input('search').'%';
            $searchableColumns = $this->searchableColumns($cfg, $model);

            if ($searchableColumns) {
                $query->where(function ($q) use ($searchableColumns, $term) {
                    foreach ($searchableColumns as $column) {
                        if (isset($column['relation'])) {
                            $q->orWhereHas($column['relation'], fn ($relationQuery) => $relationQuery->where($column['column'], 'like', $term));
                        } else {
                            $q->orWhere($column['column'], 'like', $term);
                        }
                    }
                });
            }
        }

        if ($resource === 'yatras') {
            $request->validate([
                'status' => 'nullable|in:active,inactive',
                'type' => 'nullable|in:domestic,international',
                'category_id' => 'nullable|integer|exists:categories,id',
                'featured' => 'nullable|in:yes,no',
            ]);

            if ($request->filled('status')) {
                $query->where('is_active', $request->input('status') === 'active');
            }
            if ($request->filled('type')) {
                $type = $request->input('type');
                $query->where(fn ($q) => $q
                    ->whereHas('categories', fn ($categories) => $categories->where('type', $type))
                    ->orWhereHas('category', fn ($category) => $category->where('type', $type)));
            }
            if ($request->filled('category_id')) {
                $categoryId = $request->input('category_id');
                $query->where(fn ($q) => $q
                    ->whereHas('categories', fn ($categories) => $categories->whereKey($categoryId))
                    ->orWhere('category_id', $categoryId));
            }
            if ($request->filled('featured')) {
                $query->where('is_featured', $request->input('featured') === 'yes');
            }

            $filterCategories = Category::orderBy('name')->pluck('name', 'id');
        }
        if ($resource === 'enquiries') {
            $request->validate([
                'status' => 'nullable|in:new,contacted,converted,closed',
                'form' => 'nullable|string|max:100',
            ]);

            $query->with(['yatra', 'fleet']);
            if ($request->filled('status')) {
                $query->where('status', $request->input('status'));
            }
            if ($request->filled('form')) {
                $query->where('source_form', $request->input('form'));
            }
            $filterForms = Enquiry::query()
                ->whereNotNull('source_form')
                ->where('source_form', '!=', '')
                ->distinct()
                ->orderBy('source_form')
                ->pluck('source_form');
        }
        if (isset($cfg['menu_location'])) {
            if ($cfg['menu_location'] === 'header') {
                $query->orderBy('parent_id')->orderBy('sort_order');
            } else {
                $query->orderBy('column_order')->orderBy('footer_column')->orderBy('sort_order');
            }
        } else {
            [$col, $dir] = $cfg['order'] ?? ['id', 'desc'];
            $query->orderBy($col, $dir);
        }
        $items = $query->paginate(20)->withQueryString();

        return view('admin.resource.index', compact('resource', 'cfg', 'items', 'filterCategories', 'filterForms'));
    }

    protected function searchableColumns(array $cfg, string $model): array
    {
        $instance = new $model;
        $columns = [];

        foreach ($cfg['columns'] as $definition) {
            $path = $definition[0];
            $type = $definition[2] ?? null;
            if (in_array($type, ['image', 'bool'], true)) {
                continue;
            }

            if (str_contains($path, '.')) {
                [$relation, $column] = explode('.', $path, 2);
                if (! method_exists($instance, $relation)) {
                    continue;
                }

                $related = $instance->{$relation}()->getRelated();
                if (Schema::connection($related->getConnectionName())->hasColumn($related->getTable(), $column)) {
                    $columns[] = ['relation' => $relation, 'column' => $column];
                }

                continue;
            }

            if (Schema::connection($instance->getConnectionName())->hasColumn($instance->getTable(), $path)) {
                $columns[] = ['column' => $path];
            }
        }

        return $columns;
    }

    public function create(string $resource)
    {
        $cfg = $this->cfg($resource);
        abort_if(($cfg['can_create'] ?? true) === false, 404);
        $item = new ($this->modelClass($cfg));

        return view('admin.resource.form', ['resource' => $resource, 'cfg' => $cfg, 'item' => $item, 'options' => $this->options($cfg, $item)]);
    }

    public function store(Request $request, string $resource)
    {
        $cfg = $this->cfg($resource);
        abort_if(($cfg['can_create'] ?? true) === false, 404);
        $model = $this->modelClass($cfg);
        if ($request->user()->isEditor() && $resource === 'posts') {
            $request->merge(['author_id' => $request->user()->id]);
        }

        $this->applyMenuLocation($request, $cfg);
        $data = $this->menuAttributes($this->payload($request, $cfg, null), $cfg);
        $item = $model::create($data);
        $this->syncConfiguredRelations($request, $cfg, $item);

        return redirect()->route('admin.resource.index', $resource)->with('success', $cfg['singular'].' created.');
    }

    public function edit(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        abort_if(($cfg['can_edit'] ?? true) === false, 404);
        $item = $this->findItem($cfg, $id);
        if ($request->user()->isEditor() && ($resource !== 'posts' || (int) $item->author_id !== (int) $request->user()->id)) {
            abort(403);
        }

        return view('admin.resource.form', ['resource' => $resource, 'cfg' => $cfg, 'item' => $item, 'options' => $this->options($cfg, $item)]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        abort_if(($cfg['can_edit'] ?? true) === false, 404);
        $item = $this->findItem($cfg, $id);
        if ($request->user()->isEditor() && ($resource !== 'posts' || (int) $item->author_id !== (int) $request->user()->id)) {
            abort(403);
        }
        if ($request->user()->isEditor() && $resource === 'posts') {
            $request->merge(['author_id' => $request->user()->id]);
        }
        $this->applyMenuLocation($request, $cfg);

        $item->update($this->menuAttributes($this->payload($request, $cfg, $item), $cfg));
        $this->syncConfiguredRelations($request, $cfg, $item);

        return redirect()->route('admin.resource.index', $resource)->with('success', $cfg['singular'].' updated.');
    }

    public function destroy(Request $request, string $resource, int $id)
    {
        $cfg = $this->cfg($resource);
        $item = $this->findItem($cfg, $id);
        if ($request->user()->isEditor() && ($resource !== 'posts' || (int) $item->author_id !== (int) $request->user()->id)) {
            abort(403);
        }

        if (isset($item->image) && $item->image && ! str_starts_with($item->image, 'http')) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();

        return back()->with('success', $cfg['singular'].' deleted.');
    }

    protected function findItem(array $cfg, int $id)
    {
        $model = $this->modelClass($cfg);
        $query = $model::query();
        if (isset($cfg['menu_location'])) {
            $query->where('location', $cfg['menu_location']);
        }

        return $query->findOrFail($id);
    }

    protected function applyMenuLocation(Request $request, array $cfg): void
    {
        if (isset($cfg['menu_location'])) {
            $request->merge(['location' => $cfg['menu_location']]);
        }
    }

    protected function menuAttributes(array $data, array $cfg): array
    {
        if (($cfg['model'] ?? null) === 'MenuItem' && isset($cfg['menu_location'])) {
            $data['location'] = $cfg['menu_location'];
            if ($cfg['menu_location'] === 'footer') {
                $data['parent_id'] = null;
                $data['menu_type'] = 'link';
            }
        }

        return $data;
    }

    /** Validate + build the attribute array (handles checkboxes, images, slugs). */
    protected function payload(Request $request, array $cfg, $item): array
    {
        $rules = [];
        foreach ($cfg['fields'] as $f) {
            $rule = $f['rules'] ?? 'nullable';
            if ($cfg['model'] === 'User' && $f['name'] === 'password') {
                $rule = $item ? 'nullable|string|min:8' : 'required|string|min:8';
            }
            if ($cfg['model'] === 'User' && $f['name'] === 'email' && $item) {
                $rule = ['required', 'email', Rule::unique('users', 'email')->ignore($item->id)];
            }
            if ($f['type'] === 'faq_list') {
                $rules['faqs'] = 'nullable|array|max:30';
                $rules['faqs.*.question'] = 'nullable|string|max:255';
                $rules['faqs.*.answer'] = 'nullable|string';
                continue;
            }
            if ($f['type'] === 'itinerary') {
                $rules['itinerary_days'] = 'nullable|array|max:100';
                $rules['itinerary_days.*.title'] = 'nullable|string|max:255';
                $rules['itinerary_days.*.content'] = 'nullable|string';
                continue;
            }
            if ($f['type'] === 'hotel_options') {
                $rules[$f['name']] = 'nullable|array';
                foreach (array_keys($f['tiers']) as $tier) {
                    $prefix = $f['name'].'.'.$tier;
                    $rules[$prefix] = 'nullable|array|max:30';
                    $rules[$prefix.'.*.nights'] = 'nullable|required_with:'.$prefix.'.*.description|integer|min:1|max:365';
                    $rules[$prefix.'.*.description'] = 'nullable|required_with:'.$prefix.'.*.nights|string|max:500';
                }
                continue;
            }
            if ($f['type'] === 'richtext') {
                $rule = str_starts_with($rule, 'required') ? 'required|string' : 'nullable|string';
            }
            if ($f['type'] === 'multi_select') {
                $rules[$f['name']] = 'nullable|array';
                $rules[$f['name'].'.*'] = $f['item_rules'] ?? 'string';
                continue;
            }
            if ($f['type'] === 'image') {
                $rule = (($f['required_on_create'] ?? false) && ! $item ? 'required' : 'nullable').'|image|max:5120';
            }
            if ($f['type'] === 'checkbox') {
                $rule = 'nullable|boolean';
            }
            if ($f['type'] === 'url') {
                $rule = [
                    'required',
                    'string',
                    'max:1024',
                    static function ($attribute, $value, $fail) {
                        $isRelativePath = str_starts_with($value, '/') && ! str_starts_with($value, '//');
                        $isAnchor = str_starts_with($value, '#');
                        $scheme = parse_url($value, PHP_URL_SCHEME);
                        $isWebUrl = filter_var($value, FILTER_VALIDATE_URL)
                            && in_array(strtolower((string) $scheme), ['http', 'https'], true);

                        if (! $isRelativePath && ! $isAnchor && ! $isWebUrl) {
                            $fail('The URL must be a site path, anchor, or HTTP(S) link.');
                        }
                    },
                ];
            }
            if ($cfg['model'] === 'MenuItem' && $f['name'] === 'parent_id') {
                $rule = [
                    'nullable',
                    'integer',
                    Rule::exists('menu_items', 'id')->where(function ($query) use ($item) {
                        $query->whereNull('parent_id')
                            ->where('location', 'header')
                            ->whereIn('menu_type', ['dropdown', 'mega']);
                        if ($item) {
                            $query->where('id', '!=', $item->id);
                        }
                    }),
                    static function ($attribute, $value, $fail) use ($item, $request) {
                        if ($value && $request->input('location') !== 'header') {
                            $fail('Submenu items can only be placed in the header.');
                        }
                        if ($item && $item->children()->exists() && ($value || $request->input('location') !== 'header')) {
                            $fail('A menu item with children must remain a top-level header item.');
                        }
                    },
                ];
            }
            if ($cfg['model'] === 'MenuItem' && $f['name'] === 'menu_type') {
                $rule = [
                    'required',
                    Rule::in(['link', 'dropdown', 'mega']),
                    static function ($attribute, $value, $fail) use ($item, $request) {
                        if ($request->filled('parent_id') && $value !== 'link') {
                            $fail('Submenu items must use the normal link style.');
                        }
                        if ($item && $item->children()->exists() && $value === 'link') {
                            $fail('Choose Dropdown or Mega menu while this item has submenu items.');
                        }
                    },
                ];
            }
            if ($cfg['model'] === 'MenuItem' && $f['name'] === 'location') {
                $rule = [
                    'required',
                    Rule::in(['header', 'footer']),
                    static function ($attribute, $value, $fail) use ($item) {
                        if ($item && $item->children()->exists() && $value !== 'header') {
                            $fail('A menu item with children must remain in the header.');
                        }
                    },
                ];
            }
            if ($f['type'] === 'images') {
                $maxImages = $f['max_images'] ?? null;
                $rules[$f['name']] = ['nullable', 'array'];
                $rules[$f['name'].'.*'] = 'image|max:5120';
                $rules['remove_'.$f['name']] = 'nullable|array';
                if ($maxImages) {
                    $name = $f['name'];
                    $rules[$name][] = 'max:'.$maxImages;
                    $rules[$name][] = static function ($attribute, $value, $fail) use ($item, $maxImages, $name, $request) {
                        $existing = collect($item?->{$name} ?? []);
                        $remove = $request->input('remove_'.$name, []);
                        $remove = is_array($remove) ? $remove : [];
                        $remaining = $existing->count() - count(array_intersect($existing->all(), $remove));

                        if ($remaining + count($value ?? []) > $maxImages) {
                            $fail('You can keep up to '.$maxImages.' images in this gallery.');
                        }
                    };
                }
                continue;
            }
            $rules[$f['name']] = $rule;
        }
        $messages = [
            'hotel_options.*.*.nights.required_with' => 'Enter the number of nights for this hotel.',
            'hotel_options.*.*.description.required_with' => 'Enter the hotel and location for this stay.',
        ];
        $validated = $request->validate($rules, $messages);

        $data = [];
        foreach ($cfg['fields'] as $f) {
            $name = $f['name'];
            switch ($f['type']) {
                case 'checkbox':
                    $data[$name] = $request->boolean($name);
                    break;
                case 'image':
                    if ($request->hasFile($name)) {
                        if ($item && $item->$name && ! str_starts_with($item->$name, 'http')) {
                            Storage::disk('public')->delete($item->$name);
                        }
                        $data[$name] = $request->file($name)->store($cfg['model'] ? Str::snake(Str::plural($cfg['model'])) : 'uploads', 'public');
                    }
                    break;
                case 'images':
                    $keep = collect($item?->$name ?? []);
                    $remove = $request->input('remove_'.$name, []);
                    foreach ($keep->filter(fn ($g) => in_array($g, $remove)) as $gone) {
                        if (! str_starts_with($gone, 'http')) {
                            Storage::disk('public')->delete($gone);
                        }
                    }
                    $keep = $keep->reject(fn ($g) => in_array($g, $remove))->values();
                    foreach ($request->file($name, []) as $file) {
                        $keep->push($file->store('gallery', 'public'));
                    }
                    $data[$name] = $keep->all();
                    break;
                case 'itinerary':
                    $days = collect($request->input('itinerary_days', []))
                        ->map(fn ($day) => [
                            'title' => trim((string) ($day['title'] ?? '')),
                            'content' => RichText::sanitize(trim((string) ($day['content'] ?? ''))),
                        ])
                        ->filter(fn ($day) => $day['title'] !== '' || $day['content'] !== '')
                        ->values()
                        ->all();
                    $data[$name] = $days ? json_encode($days, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null;
                    break;
                case 'hotel_options':
                    $hotelOptions = [];
                    foreach ($f['tiers'] as $tier => $label) {
                        $rows = collect($request->input($name.'.'.$tier, []))
                            ->filter(fn ($row) => is_array($row))
                            ->map(fn ($row) => [
                                'nights' => ($row['nights'] ?? '') !== '' ? (int) $row['nights'] : null,
                                'description' => trim((string) ($row['description'] ?? '')),
                            ])
                            ->filter(fn ($row) => $row['nights'] !== null && $row['description'] !== '')
                            ->values()
                            ->all();
                        if ($rows) {
                            $hotelOptions[$tier] = $rows;
                        }
                    }
                    $data[$name] = $hotelOptions ?: null;
                    break;
                case 'faq_list':
                    $faqs = collect($request->input('faqs', []))
                        ->map(fn ($faq) => [
                            'question' => trim((string) ($faq['question'] ?? '')),
                            'answer' => RichText::sanitize(trim((string) ($faq['answer'] ?? ''))),
                        ])
                        ->filter(fn ($faq) => $faq['question'] !== '' && $faq['answer'] !== '')
                        ->values()
                        ->all();
                    $data[$name] = $cfg['model'] === 'Page'
                        ? ($faqs ?: null)
                        : ($faqs ? json_encode($faqs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : null);
                    break;
                case 'multi_select':
                    break;
                default:
                    $val = $validated[$name] ?? ($f['default'] ?? null);
                    if ($f['type'] === 'richtext' && $val !== null) {
                        $val = RichText::sanitize($val);
                    }
                    $data[$name] = ($val === '' || $val === null) ? (($f['type'] === 'number' && $name === 'sort_order') ? 0 : null) : $val;
            }
        }
        if ($cfg['model'] === 'User') {
            if (empty($data['password']) && $item) {
                unset($data['password']);
            }
            if (($data['role'] ?? null) === 'superadmin') {
                $data['is_admin'] = true;
            } elseif (($data['role'] ?? null) === 'editor') {
                $data['is_admin'] = false;
            }
        }

        // Auto slug
        if (array_key_exists('slug', $data) && empty($data['slug'])) {
            $base = Str::slug($data['title'] ?? $data['name'] ?? Str::random(6));
            $slug = $base; $i = 2;
            $model = $this->modelClass($cfg);
            while ($model::where('slug', $slug)->when($item, fn ($q) => $q->where('id', '!=', $item->id))->exists()) {
                $slug = $base.'-'.$i++;
            }
            $data['slug'] = $slug;
        }
        if (array_key_exists('published_at', $data) && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        if (array_key_exists('duration_nights', $data) && $data['duration_nights'] === null) {
            $data['duration_nights'] = 0;
        }

        return $data;
    }

    protected function options(array $cfg, $item = null): array
    {
        $out = [];
        foreach ($cfg['fields'] as $f) {
            if (in_array(($f['type'] ?? ''), ['select', 'multi_select'], true) && isset($f['relation'])) {
                [$m, $label] = $f['relation'];
                if ($m === 'User' && request()->user()?->isEditor()) {
                    $out[$f['name']] = $m === 'User'
                        ? ('App\\Models\\'.$m)::whereKey(request()->user()->id)->pluck($label, 'id')->all()
                        : [];
                    continue;
                }
                if ($cfg['model'] === 'MenuItem' && $f['name'] === 'parent_id') {
                    $query = MenuItem::whereNull('parent_id')
                        ->where('location', 'header')
                        ->whereIn('menu_type', ['dropdown', 'mega'])
                        ->orderBy($label);
                    if ($item) {
                        $query->where('id', '!=', $item->id);
                    }
                    $out[$f['name']] = $query->pluck($label, 'id')->all();
                    continue;
                }
                $out[$f['name']] = ('App\\Models\\'.$m)::orderBy($label)->pluck($label, 'id')->all();
            }
        }
        return $out;
    }

    protected function syncConfiguredRelations(Request $request, array $cfg, $item): void
    {
        foreach ($cfg['fields'] as $field) {
            if (($field['type'] ?? null) !== 'multi_select') {
                continue;
            }

            $ids = $request->input($field['name'], []);
            $ids = is_array($ids) ? array_values($ids) : [];
            $item->categories()->sync($ids);

            if ($cfg['model'] === 'Yatra' && $field['name'] === 'category_ids') {
                $item->category_id = $ids[0] ?? null;
                $item->save();
            }
        }
    }
}
