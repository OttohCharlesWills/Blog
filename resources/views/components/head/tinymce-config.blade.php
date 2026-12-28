
<!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/fdsmlygmz34efrketi27xur8ua9ezjbbhrwd039hqjathsnc/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
{{-- <script>
  tinymce.init({
        selector: '#content',
        height: 500,
        menubar: true,
        plugins: 'lists link image table code preview fullscreen wordcount',
        toolbar:
            'undo redo | blocks | bold italic underline | ' +
            'alignleft aligncenter alignright | ' +
            'bullist numlist | link image table | ' +
            'code preview fullscreen',
        branding: false,
        setup: function (editor) {
            editor.on('keyup', function () {
                const text = editor.getContent({ format: 'text' });
                const time = calculateReadTime(text);
                document.getElementById('readTime').innerText = time;
            });
        }
    });
</script> --}}


<script>
  tinymce.init({
      selector: '#content',
      height: 500,
      menubar: true,
      plugins: 'lists link image table code preview fullscreen wordcount',
      toolbar:
          'undo redo | blocks | bold italic underline | ' +
          'alignleft aligncenter alignright | ' +
          'bullist numlist | link image table | ' +
          'code preview fullscreen',
      branding: false,

      // Upload images from the computer
      automatic_uploads: true,
      convert_urls: false,
      images_upload_handler: async (blobInfo) => {
          const data = new FormData();
          data.append('file', blobInfo.blob(), blobInfo.filename());

          const response = await fetch(@json(route('editor.upload')), {
              method: 'POST',
              headers: {
                  'X-CSRF-TOKEN': @json(csrf_token()),
                  'Accept': 'application/json'
              },
              body: data
          });

          const result = await response.json();
          if (!response.ok) throw new Error(result.message || 'Upload failed');

          return result.location;
      },

      setup: function (editor) {
          editor.on('keyup', function () {
              const text = editor.getContent({ format: 'text' });
              document.getElementById('readTime').innerText = calculateReadTime(text);
          });
      }
  });
</script>