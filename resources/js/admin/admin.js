import $ from 'jquery';
window.$ = window.jQuery = $;
const notyf = new Notyf({
    duration: 8000,
    dismissible: true
}); // notfy init

const csrf_token = $(`meta[name="csrf_token"]`).attr('content'); // الحصول على توكن CSRF من الميتا تاج
const base_url = $(`meta[name="base_url"]`).attr('content'); // استرجاع الرابط الرئيسي | get base url for site

var delete_url = null;

// $(function(){
//         $('.select2').select2();
// });
//delete-item
$('.delete-item').on('click', function (e) {
    e.preventDefault(); // منع التحديث عند الضغط ع الزر
    delete_url = $(this).attr('href'); // الحصول على رابط الحذف
    $('#modal-danger').modal('show'); // إظهار المودال
});

//delete-confirm
$('.delete-confirm').on('click', function (e) {
    e.preventDefault(); // منع التحديث عند الضغط ع الزر
    $.ajax({
        method: 'DELETE',
        url: delete_url,
        data: {
            _token: csrf_token
        },
        beforeSend: function () {
            $('.delete-confirm').text("Deleting..."); // تغيير الكلمة عند الضغط ع حذف
        },
        success: function (data) {
            window.location.reload(); // إعادة تحميل الصفحة بعد الحذف بنجاح
        },
        error: function (xhr, status, error) {
            let errorMessage = xhr.responseJSON;
            // Display an error notification 
            notyf.error(errorMessage.message); // عرض رسالة الخطأ
        },
        complete: function () {
            $('.delete-confirm').text("Delete");
        }
    });
});

/** Featured Instructor */
$(function(){
    $('.select_instructor').on('change', function(){
        let id = $(this).val();
        $.ajax({
            method:'GET',
            url: `${base_url}/admin/get-instructors-courses/${id}`,
            beforeSend: function(){
                $('.instructor_courses').empty(); // مسح الخيارات السابقة
            },
            success: function(data){
                $.each(data.courses, function(key, value){
                    let option = `<option value="${value.id}">${value.title}</option>`;
                    $('.instructor_courses').append(option);
                });
            },
            error: function(xhr, status, error){
                let errorMessage = xhr.responseJSON;
                // Display an error notification 
                notyf.error(errorMessage.message); // عرض رسالة الخطأ
            }
        });
    });
});

/** Database Clear with confirmation */

$('.db-clear').on('click', function(e) {
    e.preventDefault();

    let url = $(this).attr('href');
    delete_url = url;

    $('#modal-database-clear').modal("show");
});

$('.db-clear-submit').on('submit', function(e) {
    e.preventDefault();

    $.ajax({
        method: 'DELETE',
        url: base_url + '/admin/database-clear',
        data: {
            _token: csrf_token
        },
        beforeSend: function() {
            $('.db-clear-btn').text("Wiping...");
        },
        success: function(data) {
            window.location.reload();
        },
        error: function(xhr, status, error) {
            let errorMessage = xhr.responseJSON;
            notyf.error(errorMessage.message);
        },
        complete: function() {

            $('.db-clear-btn').text("Delete");
        }
    })
});