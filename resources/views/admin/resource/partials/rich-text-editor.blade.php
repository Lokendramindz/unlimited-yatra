<div data-rich-text-editor class="overflow-hidden rounded-lg border border-gray-300">
    <div role="toolbar" aria-label="Text formatting" class="flex flex-wrap items-center gap-1 border-b border-gray-200 bg-gray-50 p-2">
        <select data-rich-text-format aria-label="Text format" title="Text format" class="mr-1 rounded border border-gray-300 bg-white px-2 py-1 text-sm">
            <option value="p">Paragraph</option>
            <option value="h2">Heading 2</option>
            <option value="h3">Heading 3</option>
            <option value="h4">Heading 4</option>
            <option value="blockquote">Quote</option>
        </select>
        <button type="button" data-rich-text-command="bold" aria-label="Bold" title="Bold" class="min-w-8 rounded border border-gray-300 bg-white px-2 py-1 font-bold">B</button>
        <button type="button" data-rich-text-command="italic" aria-label="Italic" title="Italic" class="min-w-8 rounded border border-gray-300 bg-white px-2 py-1 italic">I</button>
        <button type="button" data-rich-text-command="underline" aria-label="Underline" title="Underline" class="min-w-8 rounded border border-gray-300 bg-white px-2 py-1 underline">U</button>
        <button type="button" data-rich-text-command="strikeThrough" aria-label="Strike through" title="Strike through" class="min-w-8 rounded border border-gray-300 bg-white px-2 py-1 line-through">S</button>
        <span class="mx-1 h-6 w-px bg-gray-300"></span>
        <button type="button" data-rich-text-command="insertUnorderedList" aria-label="Bulleted list" title="Bulleted list" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">• List</button>
        <button type="button" data-rich-text-command="insertOrderedList" aria-label="Numbered list" title="Numbered list" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">1. List</button>
        <span class="mx-1 h-6 w-px bg-gray-300"></span>
        <button type="button" data-rich-text-command="justifyLeft" aria-label="Align left" title="Align left" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Left</button>
        <button type="button" data-rich-text-command="justifyCenter" aria-label="Align center" title="Align center" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Center</button>
        <button type="button" data-rich-text-command="justifyRight" aria-label="Align right" title="Align right" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Right</button>
        <button type="button" data-rich-text-command="justifyFull" aria-label="Justify" title="Justify" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Justify</button>
        <span class="mx-1 h-6 w-px bg-gray-300"></span>
        <button type="button" data-rich-text-action="link" aria-label="Add link" title="Add link" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Link</button>
        <button type="button" data-rich-text-action="unlink" aria-label="Remove link" title="Remove link" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Unlink</button>
        <button type="button" data-rich-text-action="image" aria-label="Insert image" title="Insert image" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Image</button>
        <button type="button" data-rich-text-action="horizontal-rule" aria-label="Insert divider" title="Insert divider" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Divider</button>
        <span class="mx-1 h-6 w-px bg-gray-300"></span>
        <button type="button" data-rich-text-command="undo" aria-label="Undo" title="Undo" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Undo</button>
        <button type="button" data-rich-text-command="redo" aria-label="Redo" title="Redo" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Redo</button>
        <button type="button" data-rich-text-action="remove-format" aria-label="Clear formatting" title="Clear formatting" class="rounded border border-gray-300 bg-white px-2 py-1 text-sm">Clear</button>
        <input type="file" data-rich-text-image-file accept="image/png,image/jpeg,image/gif,image/webp" hidden>
    </div>
    <div data-rich-text-content contenteditable="true" role="textbox" aria-multiline="true" aria-label="{{ $label }}"
         class="min-h-32 px-3 py-2 focus:outline-none [&_h2]:text-2xl [&_h2]:font-bold [&_h3]:text-xl [&_h3]:font-bold [&_h4]:text-lg [&_h4]:font-bold [&_blockquote]:border-l-4 [&_blockquote]:border-gray-300 [&_blockquote]:pl-4 [&_blockquote]:italic [&_img]:max-w-full [&_ul]:list-disc [&_ul]:pl-6 [&_ol]:list-decimal [&_ol]:pl-6">{!! \App\Support\RichText::sanitize((string) $value) !!}</div>
    <textarea name="{{ $name }}" data-rich-text-input hidden>{{ $value }}</textarea>
</div>
