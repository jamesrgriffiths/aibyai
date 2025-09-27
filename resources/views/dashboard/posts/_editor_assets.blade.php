@section('head')
<link href="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.snow.css" rel="stylesheet" />
<style>
  .ql-container { min-height: 300px; background: #fff; color: #000; border-radius: 8px; }
  .ql-toolbar { border-radius: 8px 8px 0 0; }
</style>
@endsection
<script src="https://cdn.jsdelivr.net/npm/quill@1.3.7/dist/quill.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const editorEl = document.getElementById('editor');
  if (!editorEl) return;
  const quill = new Quill('#editor', {
    theme: 'snow',
    modules: {
      toolbar: {
        container: [
          [{ header: [1, 2, 3, false] }],
          ['bold', 'italic', 'underline', 'strike'],
          [{ 'list': 'ordered'}, { 'list': 'bullet' }],
          ['link', 'image'],
          ['clean']
        ],
        handlers: {
          image: function() {
            const input = document.createElement('input');
            input.type = 'file';
            input.accept = 'image/*';
            input.onchange = async () => {
              const file = input.files[0];
              if (!file) return;
              const form = new FormData();
              form.append('image', file);
              const res = await fetch('{{ route('dashboard.images.upload') }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: form
              });
              const data = await res.json();
              if (data.url) {
                const range = quill.getSelection(true);
                quill.insertEmbed(range.index, 'image', data.url);
              }
            };
            input.click();
          }
        }
      }
    }
  });

  // Initialize content from textarea
  const textarea = document.getElementById('html');
  if (textarea && textarea.value) {
    quill.root.innerHTML = textarea.value;
  }
  // On submit, copy HTML into textarea
  const form = document.getElementById('post-form');
  form?.addEventListener('submit', () => {
    if (textarea) textarea.value = quill.root.innerHTML;
  });
});
</script>


