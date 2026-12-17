
<!-- Place the first <script> tag in your HTML's <head> -->
<script src="https://cdn.tiny.cloud/1/fdsmlygmz34efrketi27xur8ua9ezjbbhrwd039hqjathsnc/tinymce/8/tinymce.min.js" referrerpolicy="origin" crossorigin="anonymous"></script>

<!-- Place the following <script> and <textarea> tags your HTML's <body> -->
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
        setup: function (editor) {
            editor.on('keyup', function () {
                const text = editor.getContent({ format: 'text' });
                const time = calculateReadTime(text);
                document.getElementById('readTime').innerText = time;
            });
        }
    });
</script>