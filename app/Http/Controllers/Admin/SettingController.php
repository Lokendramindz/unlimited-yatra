<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\RichText;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings', [
            'fields' => config('admin.settings'),
            'values' => Setting::pluck('value', 'key'),
        ]);
    }

    public function update(Request $request)
    {
        $request->validate(['email' => 'required|email|max:255']);

        foreach (array_keys(config('admin.settings')) as $key) {
            $value = $request->input($key);
            if ($key === 'about_text') {
                $value = RichText::sanitize($value);
            }
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Settings saved.');
    }

    public function editWebsite()
    {
        return view('admin.website-settings', [
            'fields' => config('admin.website_settings'),
            'values' => Setting::pluck('value', 'key'),
        ]);
    }

    public function updateWebsite(Request $request)
    {
        $fields = config('admin.website_settings');
        $rules = [];

        foreach ($fields as $key => $field) {
            $rules[$key] = match ($field['type']) {
                'image' => 'nullable|image|max:5120',
                'favicon' => 'nullable|mimes:ico,png,jpg,jpeg,webp|max:1024',
                'boolean' => 'nullable|boolean',
                'number' => 'nullable|integer|between:1,60',
                'select' => 'required|in:'.implode(',', array_keys($field['options'])),
                'url' => [
                    'nullable',
                    'string',
                    'max:1024',
                    static function ($attribute, $value, $fail) {
                        if ($value === null || $value === '') {
                            return;
                        }

                        $isRelativePath = str_starts_with($value, '/') && ! str_starts_with($value, '//');
                        $isAnchor = str_starts_with($value, '#');
                        $scheme = parse_url($value, PHP_URL_SCHEME);
                        $isWebUrl = filter_var($value, FILTER_VALIDATE_URL)
                            && in_array(strtolower((string) $scheme), ['http', 'https'], true);

                        if (! $isRelativePath && ! $isAnchor && ! $isWebUrl) {
                            $fail('The URL must be a site path, anchor, or HTTP(S) link.');
                        }
                    },
                ],
                default => 'nullable|string|max:2000',
            };
        }

        $request->validate($rules);

        foreach ($fields as $key => $field) {
            if (in_array($field['type'], ['image', 'favicon'], true)) {
                if ($request->hasFile($key)) {
                    $current = Setting::where('key', $key)->value('value');
                    if ($current && ! str_starts_with($current, 'http')) {
                        Storage::disk('public')->delete($current);
                    }
                    Setting::updateOrCreate(['key' => $key], [
                        'value' => $request->file($key)->store('site', 'public'),
                    ]);
                }
                continue;
            }

            $value = $field['type'] === 'boolean'
                ? ($request->boolean($key) ? '1' : '0')
                : $request->input($key);
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return back()->with('success', 'Website settings saved.');
    }
}
