// import $ from 'jquery';
// window.$ = window.jQuery = $;
 const { ready } = require("jquery");
// import 'jquery-ui-dist/jquery-ui';
const csrf_token = $(`meta[name="csrf_token"]`).attr('content');
const base_url = $(`meta[name="base_url"]`).attr('content'); // استرجاع الرابط الرئيسي | get base url for site
const notyf = new Notyf({
    duration: 8000,
    dismissible: true
}); // notfy init

var loader = `
<div class="modal-content text-center" style="display:inline;">
    <div class="spinner-border" role="status">
       <span class="visually-hidden">Loading...</span>
    </div>
</div>`; // Create loader for modal
// sort chapter execute
$(function () {
    $(document).on('click', '.sort_chapter_btn', function () {
        console.log('HI');
            $('.chapter-sortable_list').sortable({
                items: "li",
                containment: "parent",
                cursor: "move",
                handle: ".dragger",
                update: function (event, ui) {
                    let orderIds = $(this).sortable('toArray', {
                        attribute: "data-chapter-id"
                    });

                    let courseId = ui.item.data("course-id");

                    $.ajax({
                        method: "POST",
                        url: base_url +
                            `/instructor/course-content/${courseId}/sort-chapter`,
                        data: {
                            _token: csrf_token,
                            order_ids: orderIds
                        },
                        success: function (data) {
                            notyf.success(data
                                .message); // عرض رسالة النجاح | Show success message
                        },
                        error: function (xhr, status, error) {
                            notyf.error(
                                error); // عرض رسالة الخطأ | Show error message
                        }
                    })
                }
            }); // سحب وافلات الايتميز | darg and drop items
    });
});