import $ from 'jquery';
window.$ = window.jQuery = $;
import 'jquery-ui-dist/jquery-ui';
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

$(function () {
    if ($('.sortable_list li').length) { // التحقق من ان القائمة فيها بيانات | Verify if the list has items
        $('.sortable_list').sortable({
            items: "li",
            containment: "parent",
            cursor: "move",
            handle: ".dragger",
            update: function (event, ui) {
                let orderIds = $(this).sortable('toArray', {
                    attribute: "data-lesson-id"
                });

                let chapterId = ui.item.data("chapter-id");

                $.ajax({
                    method: "POST",
                    url: base_url + `/instructor/course-chapter/${chapterId}/sort-lesson`,
                    data: {
                        _token: csrf_token,
                        order_ids: orderIds
                    },
                    success: function (data) {
                        notyf.success(data.message); // عرض رسالة النجاح | Show success message
                    },
                    error: function (xhr, status, error) {
                        notyf.error(error); // عرض رسالة الخطأ | Show error message
                    }
                })
            }
        }); // سحب وافلات الايتميز | darg and drop items
    }
});

// Sort chapterr list
$('.sort_chapter_btn').on('click', function (e) {
    e.preventDefault();
    $('#dynamic-modal').modal('show'); // عرض النموذج | Show modal
    let courseId = $(this).data('id');
    $.ajax(
        {
            method: "GET", // نوع العملية  | Method type 
            url: base_url + `/instructor/course-content/${courseId}/sort-chapter`, // الذهاب الى الرابط | Go to url
            data: {
            },
            beforeSend: function () {
                $('.dynamic-modal-content').html(loader); // عرض اللودر داخل النموذج | Show loader inside modal
            },
            success: function (data) {
                $('.dynamic-modal-content').html(data); // عرض المحتوى داخل النموذج | Show content inside modal
            },
            error: function (xhr, status, error) {
                notyf.error(error); // عرض رسالة الخطأ | Show error message
            },
            complete: function () {

            }
        }
    ); // Ajax Execute
});

