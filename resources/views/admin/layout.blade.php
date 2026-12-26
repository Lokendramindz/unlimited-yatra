<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Unlimited Yatra</title>
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 text-gray-800" x-data="{ nav:false }">
<div class="flex min-h-screen">
    <aside class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-slate-900 text-slate-200 overflow-y-auto transform -translate-x-full lg:translate-x-0 transition"
           :class="{ 'translate-x-0': nav }">
        <div class="flex items-center gap-3 border-b border-slate-700 px-5 py-5 text-white">
            @if (! empty($adminHeaderLogo))
                <img src="{{ \Illuminate\Support\Facades\Storage::url($adminHeaderLogo) }}" alt="Unlimited Yatra" class="max-h-12 max-w-48 object-contain">
            @else
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded bg-orange-600 text-sm font-bold">UY</span>
                <span class="font-bold">Unlimited Yatra</span>
            @endif
        </div>
        <nav class="p-3 space-y-1 text-sm" x-data="{ navigationMenusOpen: {{ in_array(request()->route('resource'), ['header-menus', 'footer-menus'], true) ? 'true' : 'false' }}, websiteSettingsOpen: {{ request()->routeIs('admin.settings*', 'admin.website-settings*') ? 'true' : 'false' }} }">
            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800' : '' }}">📊 Dashboard</a>
            @foreach (config('admin.resources') as $key => $r)
                @continue(auth()->user()->isEditor() && $key !== 'posts')
                @continue($key === 'users' && auth()->user()->isEditor())
                @continue(in_array($key, ['header-menus', 'footer-menus'], true))
                <a href="{{ route('admin.resource.index', $key) }}"
                   class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->route('resource') === $key ? 'bg-orange-600 text-white' : '' }}">{{ $r['icon'] }} {{ $r['label'] }}</a>
            @endforeach
            @if (auth()->user()->isSuperAdmin())
            <button type="button" @click="navigationMenusOpen = !navigationMenusOpen" :aria-expanded="navigationMenusOpen" class="flex w-full items-center justify-between px-3 py-2 rounded hover:bg-slate-800 {{ in_array(request()->route('resource'), ['header-menus', 'footer-menus'], true) ? 'text-white' : '' }}">
                <span>🔗 Navigation Menus</span><span aria-hidden="true" x-text="navigationMenusOpen ? '−' : '+'"></span>
            </button>
            <div x-show="navigationMenusOpen" x-cloak class="ml-4 space-y-1 border-l border-slate-700 pl-2">
                <a href="{{ route('admin.resource.index', 'header-menus') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->route('resource') === 'header-menus' ? 'bg-orange-600 text-white' : '' }}">Header Menu</a>
                <a href="{{ route('admin.resource.index', 'footer-menus') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->route('resource') === 'footer-menus' ? 'bg-orange-600 text-white' : '' }}">Footer Menu</a>
            </div>
            <button type="button" @click="websiteSettingsOpen = !websiteSettingsOpen" :aria-expanded="websiteSettingsOpen" class="flex w-full items-center justify-between px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.settings*', 'admin.website-settings*') ? 'text-white' : '' }}">
                <span>⚙️ Website Settings</span><span aria-hidden="true" x-text="websiteSettingsOpen ? '−' : '+'"></span>
            </button>
            <div x-show="websiteSettingsOpen" x-cloak class="ml-4 space-y-1 border-l border-slate-700 pl-2">
                <a href="{{ route('admin.settings') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.settings') ? 'bg-orange-600 text-white' : '' }}">General</a>
                <a href="{{ route('admin.website-settings') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.website-settings*') ? 'bg-orange-600 text-white' : '' }}">Website Settings</a>
            </div>
            @endif
            <a href="{{ route('admin.account.password') }}" class="block px-3 py-2 rounded hover:bg-slate-800 {{ request()->routeIs('admin.account.password*') ? 'bg-orange-600 text-white' : '' }}">🔐 Reset Admin Password</a>
            <a href="{{ route('home') }}" target="_blank" class="block px-3 py-2 rounded hover:bg-slate-800">🌐 View website</a>
        </nav>
    </aside>

    <div class="flex-1 min-w-0">
        <header class="bg-white shadow-sm h-14 flex items-center justify-between px-4">
            <button class="lg:hidden text-2xl" @click="nav = !nav">☰</button>
            <span class="font-semibold">@yield('heading')</span>
            <form action="{{ route('admin.logout') }}" method="POST" class="flex items-center gap-3 text-sm">
                @csrf <span class="text-gray-500 hidden sm:inline">{{ auth()->user()->name }}</span>
                <button class="text-red-600 hover:underline">Logout</button>
            </form>
        </header>
        <main class="p-4 md:p-6">
            @if (session('success'))<div class="mb-4 bg-green-100 text-green-800 px-4 py-3 rounded">{{ session('success') }}</div>@endif
            @if ($errors->any())
                <div class="mb-4 bg-red-100 text-red-800 px-4 py-3 rounded text-sm"><ul class="list-disc pl-5">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </main>
    </div>
</div>
<script>
    const richTextSelections = new WeakMap();

    const rememberRichTextSelection = (editor) => {
        const selection = window.getSelection();
        if (!selection?.rangeCount) return;
        const range = selection.getRangeAt(0);
        if (editor.querySelector('[data-rich-text-content]')?.contains(range.commonAncestorContainer)) {
            richTextSelections.set(editor, range.cloneRange());
        }
    };

    const restoreRichTextSelection = (editor) => {
        const content = editor.querySelector('[data-rich-text-content]');
        const selection = window.getSelection();
        const savedRange = richTextSelections.get(editor);
        content.focus();
        if (savedRange && content.contains(savedRange.commonAncestorContainer)) {
            selection.removeAllRanges();
            selection.addRange(savedRange);
            return true;
        }
        return false;
    };

    const insertRichTextImage = (editor, url) => {
        const content = editor.querySelector('[data-rich-text-content]');
        restoreRichTextSelection(editor);
        const selection = window.getSelection();
        const image = document.createElement('img');
        image.src = url;
        image.alt = '';

        if (selection?.rangeCount) {
            const range = selection.getRangeAt(0);
            if (content.contains(range.commonAncestorContainer)) {
                range.deleteContents();
                range.insertNode(image);
                range.setStartAfter(image);
                range.collapse(true);
                selection.removeAllRanges();
                selection.addRange(range);
                rememberRichTextSelection(editor);
                syncRichTextEditor(editor);
                return;
            }
        }

        content.appendChild(image);
        syncRichTextEditor(editor);
    };

    const syncRichTextEditor = (editor) => {
        const content = editor.querySelector('[data-rich-text-content]');
        const input = editor.querySelector('[data-rich-text-input]');
        if (content && input) input.value = content.innerHTML;
    };
    document.addEventListener('mousedown', (event) => {
        if (event.target.closest('[data-rich-text-command], [data-rich-text-action]')) event.preventDefault();
    });
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-rich-text-command]');
        const editor = button?.closest('[data-rich-text-editor]');
        if (button && editor) {
            editor.querySelector('[data-rich-text-content]').focus();
            document.execCommand(button.dataset.richTextCommand, false);
            syncRichTextEditor(editor);
        }

        const action = event.target.closest('[data-rich-text-action]');
        const actionEditor = action?.closest('[data-rich-text-editor]');
        if (!action || !actionEditor) return;
        const content = actionEditor.querySelector('[data-rich-text-content]');
        content.focus();

        if (action.dataset.richTextAction === 'link') {
            const url = window.prompt('Enter link URL');
            if (url) document.execCommand('createLink', false, url);
        } else if (action.dataset.richTextAction === 'unlink') {
            document.execCommand('unlink', false);
        } else if (action.dataset.richTextAction === 'image') {
            actionEditor.querySelector('[data-rich-text-image-file]').click();
        } else if (action.dataset.richTextAction === 'horizontal-rule') {
            document.execCommand('insertHorizontalRule', false);
        } else if (action.dataset.richTextAction === 'remove-format') {
            document.execCommand('removeFormat', false);
        }
        syncRichTextEditor(actionEditor);
    });
    document.addEventListener('change', (event) => {
        const fileInput = event.target.closest('[data-rich-text-image-file]');
        if (!fileInput || !fileInput.files?.length) return;
        const editor = fileInput.closest('[data-rich-text-editor]');
        const content = editor.querySelector('[data-rich-text-content]');
        const formData = new FormData();
        formData.append('image', fileInput.files[0]);
        const csrfToken = document.querySelector('input[name="_token"]')?.value;

        fetch(@json(route('admin.rich-text.upload-image')), {
            method: 'POST',
            headers: csrfToken ? { 'X-CSRF-TOKEN': csrfToken } : {},
            body: formData,
            credentials: 'same-origin',
        })
            .then(async (response) => {
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Image upload failed.');
                insertRichTextImage(editor, result.url);
            })
            .catch((error) => window.alert(error.message))
            .finally(() => {
                fileInput.value = '';
            });
    });
    document.addEventListener('change', (event) => {
        const format = event.target.closest('[data-rich-text-format]');
        if (!format) return;
        const editor = format.closest('[data-rich-text-editor]');
        editor.querySelector('[data-rich-text-content]').focus();
        document.execCommand('formatBlock', false, '<' + format.value + '>');
        format.value = 'p';
        syncRichTextEditor(editor);
    });
    document.addEventListener('input', (event) => {
        const editor = event.target.closest('[data-rich-text-content]');
        if (!editor) return;
        syncRichTextEditor(editor.closest('[data-rich-text-editor]'));
    });
    document.addEventListener('selectionchange', () => {
        const selection = window.getSelection();
        if (!selection?.rangeCount) return;
        const ancestor = selection.getRangeAt(0).commonAncestorContainer;
        const element = ancestor.nodeType === Node.TEXT_NODE ? ancestor.parentElement : ancestor;
        const richTextContent = element?.closest?.('[data-rich-text-content]')
            || (element?.matches?.('[data-rich-text-content]') ? element : null);
        if (richTextContent) rememberRichTextSelection(richTextContent.closest('[data-rich-text-editor]'));
    });
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            form.querySelectorAll('[data-rich-text-editor]').forEach(syncRichTextEditor);
        });
    });
</script>
</body>
</html>
