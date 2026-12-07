@props(['name' => 'content', 'value' => '', 'placeholder' => 'Rédigez ici...', 'height' => 320])

{{-- Éditeur Quill : le HTML est synchronisé dans un champ caché soumis avec le formulaire. --}}
@php($editorId = 'quill-' . $name)
<div class="rich-editor-wrapper">
    <div id="{{ $editorId }}" style="min-height: {{ $height }}px; background: #fff;">{!! \App\Support\RichText::sanitize($value) !!}</div>
    <input type="hidden" name="{{ $name }}" id="{{ $editorId }}-input" value="{{ $value }}">
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var quill = new Quill('#{{ $editorId }}', {
            theme: 'snow',
            placeholder: @json($placeholder),
            modules: {
                toolbar: {
                    handlers: { image: pickImage },
                    container: [
                    [{ header: [2, 3, 4, false] }],
                    ['bold', 'italic', 'underline', 'blockquote'],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    [{ align: [] }],
                    ['link', 'image'],
                    ['clean']
                    ]
                }
            }
        });

        window.quillEditors = window.quillEditors || {};
        window.quillEditors[@json($name)] = quill;

        // Envoi d'une image dans la médiathèque puis insertion dans le texte.
        function pickImage() {
            var picker = document.createElement('input');
            picker.type = 'file';
            picker.accept = 'image/jpeg,image/png,image/gif,image/webp';
            picker.onchange = function () {
                if (!picker.files.length) { return; }
                var body = new FormData();
                body.append('file', picker.files[0]);

                fetch(@json(route('admin.media.store')), {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': @json(csrf_token()), 'Accept': 'application/json' },
                    body: body
                }).then(function (response) {
                    if (!response.ok) { throw new Error('upload'); }
                    return response.json();
                }).then(function (items) {
                    var index = (quill.getSelection(true) || { index: quill.getLength() }).index;
                    quill.insertEmbed(index, 'image', items[0].url, 'user');
                    quill.formatText(index, 1, { alt: items[0].alt || '' }, 'user');
                    quill.setSelection(index + 1, 0);
                }).catch(function () {
                    alert("L'image n'a pas pu être envoyée (formats JPEG, PNG, GIF, WebP).");
                });
            };
            picker.click();
        }

        var input = document.getElementById('{{ $editorId }}-input');
        var form = input.closest('form');

        form.addEventListener('submit', function () {
            input.value = quill.getSemanticHTML ? quill.getSemanticHTML() : quill.root.innerHTML;
            if (quill.getText().trim().length === 0) { input.value = ''; }
        });
    });
</script>
@endpush
