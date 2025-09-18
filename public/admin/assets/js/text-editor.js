// document.addEventListener("DOMContentLoaded", function () {
//     let options = {
//         selector: '.editor',
//         height: 300,
//         menubar: false,
//         statusbar: false,
//         plugins: [
//             'advlist autolink lists link image charmap print preview anchor',
//             'searchreplace visualblocks code fullscreen',
//             'insertdatetime media table paste code help wordcount'
//         ],
//         toolbar: 'undo redo | formatselect | ' +
//             'bold italic backcolor | alignleft aligncenter ' +
//             'alignright alignjustify | outdent indent | bullist numlist ' +
//             'removeformat',
//         content_style: 'body { font-family: -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif; font-size: 14px; -webkit-font-smoothing: antialiased; }'
//     }
//     if (localStorage.getItem("tablerTheme") === 'dark') {
//         options.skin = 'oxide-dark';
//         options.content_css = 'dark';
//     }
//     tinyMCE.init(options);
// });


document.addEventListener("DOMContentLoaded", function () {
tinymce.init({
  selector: '.editor',
  height: 500,
  menubar: false,
  plugins: [
    'advlist', 'autolink', 'lists', 'link', 'image', 'charmap', 'preview',
    'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
    'insertdatetime', 'media', 'table', 'help', 'wordcount'
  ],
  toolbar: 'undo redo | blocks | ' +
  'bold italic backcolor | alignleft aligncenter ' +
  'alignright alignjustify | bullist numlist outdent indent | ' +
  'removeformat | help',
  content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
});
});