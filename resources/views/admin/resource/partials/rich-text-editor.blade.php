<div data-rich-text-editor class="rounded-lg border border-gray-300">
    <div role="toolbar" aria-label="Text formatting" class="flex gap-2 border-b border-gray-200 bg-gray-50 p-2">
        <button type="button" data-rich-text-command="bold" aria-label="Bold" title="Bold" class="min-w-9 rounded border border-gray-300 bg-white px-2 py-1 font-bold">B</button>
        <button type="button" data-rich-text-command="italic" aria-label="Italic" title="Italic" class="min-w-9 rounded border border-gray-300 bg-white px-2 py-1 italic">I</button>
        <button type="button" data-rich-text-command="insertUnorderedList" aria-label="Bulleted list" title="Bulleted list" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">• List</button>
        <button type="button" data-rich-text-command="insertOrderedList" aria-label="Numbered list" title="Numbered list" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">1. List</button>
    </div>
    <div data-rich-text-content contenteditable="true" role="textbox" aria-multiline="true" aria-label="{{ $label }}"
         class="min-h-32 px-3 py-2 focus:outline-none">{!! \App\Support\RichText::sanitize((string) $value) !!}</div>
    <textarea name="{{ $name }}" data-rich-text-input hidden>{{ $value }}</textarea>
</div>
