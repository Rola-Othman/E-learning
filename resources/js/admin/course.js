import $ from 'jquery';
window.$ = window.jQuery = $;
/** Const Variables */
const csrf_token = $(`meta[name="csrf_token"]`).attr('content'); // الحصول على توكن CSRF من الميتا تاج

// التعامل مع الفورم ويزرد عن طريق الاجاكس | Handle form wizerd by AJAX
const base_url = $(`meta[name="base_url"]`).attr('content'); // استرجاع الرابط الرئيسي | get base url for site
const basic_info_url = base_url + "/admin/courses/create"; //  عرض فورم الاضافة للدورات ، اول تاب | Show add course , first tab
const update_url = base_url + "/admin/courses/update"; // حفظ التعديلات بناءا ع الستيب | Save changes by step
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
/** reusable functions */
function updateApproveStatus(id, status) {
    $.ajax({
        method: "PUT",
        url: base_url + `/admin/courses/${id}/update-approval`,
        data: {
            _token: csrf_token,
            status: status
        },
        success: function (data) {
            window.location.reload();
        },
        error: function (xhr, status, error) {
            notyf.error(error); // عرض رسالة الخطأ | Show error message
        }
    })
}
/** on dom load */
$(function () {
    //change course approval status
    $('.update-approval-status').on('change', function () {
        let id = $(this).data('id');
        let status = $(this).val();
        updateApproveStatus(id, status);
    });
    // Course Tab Navigation
    $('.course-tab').on('click', function (e) {
        e.preventDefault();
        let step = $(this).data('step');
        $('.course-form').find('input[name=next_step]').val(step);
        $('.course-form').trigger('submit');
    }); // التنقل بين التابات وتغيير الفورم بناءا ع التاب |Navigation between tabs and change the form depend on tab/step 

    $('.basic_info_form').on('submit', function (e) { // تخزين البيانات الأساسية ، اول تاب | Save basic info , first tab
        e.preventDefault(); // منع السلوك الافتراضي للعنصر | Prevent default behavior for element

        // let formData = $(this).serialize(); // استرجاع البيانات ع شكل نص ، هذه اذا في ملفات م ينفع استخدمها
        let formData = new FormData(this); // استرجاع البيانات الي دخلتها ب الفورم | get data i entered in the form

        $.ajax(
            {
                method: "POST", // نوع العملية  | Method type
                url: basic_info_url, // الذهاب الى الرابط | Go to url
                data: formData, // البيانات الي ارسلها | Data gte
                contentType: false, // الافضل نحطها اذا استخدمنا فورم داتا وهي نوقف تعيين نوع البيانات تلقائيا من جي كويري
                processData: false, // بحال عندي الملفات لازم احطها وايضا اقوله لا تسوي حاجة ب البيانات خليها مثل ماهي
                beforeSend: function () {

                },
                success: function (data) {
                    if (data.status == 'success') {
                        window.location.href = data.redirect;
                    } // التحقق من نجاح العملية | Check the success of the operation
                },
                error: function (xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        notyf.error(value[0]); // عرض رسالة الخطأ | Show error message
                    })
                },
                complete: function () {

                }
            }
        ); // Ajax Execute
    });

    $('.basic_info_update_form').on('submit', function (e) { // تعديل البيانات الأساسية ، اول تاب
        e.preventDefault(); // منع السلوك الافتراضي للعنصر | Prevent default behavior for element

        // let formData = $(this).serialize(); // استرجاع البيانات ع شكل نص ، هذه اذا في ملفات م ينفع استخدمها
        let formData = new FormData(this); // استرجاع البيانات الي دخلتها ب الفورم | get data i entered in the form

        $.ajax(
            {
                method: "POST", // نوع العملية  | Method type
                url: update_url, // الذهاب الى الرابط | Go to url
                data: formData, // البيانات الي ارسلها | Data gte
                contentType: false, // الافضل نحطها اذا استخدمنا فورم داتا وهي نوقف تعيين نوع البيانات تلقائيا من جي كويري
                processData: false, // بحال عندي الملفات لازم احطها وايضا اقوله لا تسوي حاجة ب البيانات خليها مثل ماهي
                beforeSend: function () {

                },
                success: function (data) {
                    if (data.status == 'success') {
                        window.location.href = data.redirect;
                    } // التحقق من نجاح العملية | Check the success of the operation
                },
                error: function (xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        notyf.error(value[0]); // عرض رسالة الخطأ | Show error message
                    })
                },
                complete: function () {

                }
            }
        ); // Ajax Execute
    });

    $('.more_info_form').on('submit', function (e) { // تخزين معلومات زيادة ، ثاني تاب
        e.preventDefault(); // منع السلوك الافتراضي للعنصر | Prevent default behavior for element

        // let formData = $(this).serialize(); // استرجاع البيانات ع شكل نص ، هذه اذا في ملفات م ينفع استخدمها
        let formData = new FormData(this); // استرجاع البيانات الي دخلتها ب الفورم | get data i entered in the form

        $.ajax(
            {
                method: "POST", // نوع العملية  | Method type
                url: update_url, // الذهاب الى الرابط | Go to url
                data: formData, // البيانات الي ارسلها | Data gte
                contentType: false, // الافضل نحطها اذا استخدمنا فورم داتا وهي نوقف تعيين نوع البيانات تلقائيا من جي كويري
                processData: false, // بحال عندي الملفات لازم احطها وايضا اقوله لا تسوي حاجة ب البيانات خليها مثل ماهي
                beforeSend: function () {

                },
                success: function (data) {
                    if (data.status == 'success') {
                        window.location.href = data.redirect;
                    } // التحقق من نجاح العملية | Check the success of the operation
                },
                error: function (xhr, status, error) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function (key, value) {
                        notyf.error(value[0]); // عرض رسالة الخطأ | Show error message
                    })
                },
                complete: function () {

                }
            }
        ); // Ajax Execute
    });

    // لأاخفاء واظهارالحقول
    $(document).on('change', '.source_storage', function () {
        let value = $(this).val(); // استرجاع القيمة | get value
        $('.source_input').val(''); //تفريغ الحقل | Clear the field
        if (value == 'upload') { // التحقق من قيمة المصدر واظهار الحقول بناءا عليها | check of the source field and show or hide by it
            $('.upload_source').removeClass('d-none');
            $('.external_source').addClass('d-none');
        } else {
            $('.upload_source').addClass('d-none');
            $('.external_source').removeClass('d-none');
        }
    });

    /** Course Content */
    $('.dynamic-modal-btn').on('click', function (e) {
        e.preventDefault();
        $('#dynamic-modal').modal('show'); // عرض النموذج | Show modal
        let courseId = $(this).data('id'); // استرجاع رقم الدورة | Get course id
        $.ajax(
            {
                method: "GET", // نوع العملية  | Method type 
                url: base_url + "/admin/course-content/" + courseId + "/create-chapter", // الذهاب الى الرابط | Go to url
                data: {}, // البيانات الي ارسلها | Data gte
                beforeSend: function () {
                    $('.dynamic-modal-content').html(loader); // عرض اللودر داخل النموذج | Show loader inside modal
                },
                success: function (data) {
                    $('.dynamic-modal-content').html(data); // عرض المحتوى داخل النموذج | Show content inside modal
                },
                error: function (xhr, status, error) {

                },
                complete: function () {

                }
            }
        ); // Ajax Execute
    });
    // عرض مودال التعديل للشابتر
    $('.edit_chapter').on('click', function (e) {
        e.preventDefault();
        $('#dynamic-modal').modal('show'); // عرض النموذج | Show modal
        let chapterId = $(this).data('chapter-id'); // استرجاع رقم الشابتر | Get chapter id
        $.ajax(
            {
                method: "GET", // نوع العملية  | Method type 
                url: base_url + "/admin/course-content/" + chapterId + "/edit-chapter", // الذهاب الى الرابط | Go to url
                data: {}, // البيانات الي ارسلها | Data gte
                beforeSend: function () {
                    $('.dynamic-modal-content').html(loader); // عرض اللودر داخل النموذج | Show loader inside modal
                },
                success: function (data) {
                    $('.dynamic-modal-content').html(data); // عرض المحتوى داخل النموذج | Show content inside modal
                },
                error: function (xhr, status, error) {

                },
                complete: function () {

                }
            }
        ); // Ajax Execute
    });
    // عرض مودال التعديل للدرس
    $('.add_lesson').on('click', function (e) {
        e.preventDefault();
        $('#dynamic-modal').modal('show'); // عرض النموذج | Show modal
        let chapterId = $(this).data('chapter-id'); // استرجاع رقم الشابتر | Get course id
        let courseId = $(this).data('course-id'); // استرجاع رقم الدورة | Get course id
        $.ajax(
            {
                method: "GET", // نوع العملية  | Method type 
                url: base_url + "/admin/course-content/create-lesson", // الذهاب الى الرابط | Go to url
                data: {
                    'course_id': courseId,
                    'chapter_id': chapterId
                }, // لمعرفة الدرس الي راح اضيفه تابع لاي دورة و شابتر
                beforeSend: function () {
                    $('.dynamic-modal-content').html(loader); // عرض اللودر داخل النموذج | Show loader inside modal
                },
                success: function (data) {
                    $('.dynamic-modal-content').html(data); // عرض المحتوى داخل النموذج | Show content inside modal
                },
                error: function (xhr, status, error) {

                },
                complete: function () {

                }
            }
        ); // Ajax Execute
    });

    // حفظ الدرس
    $('.edit_lesson').on('click', function (e) {
        e.preventDefault();
        $('#dynamic-modal').modal('show'); // عرض النموذج | Show modal
        let chapterId = $(this).data('chapter-id'); // استرجاع رقم الشابتر | Get course id
        let courseId = $(this).data('course-id'); // استرجاع رقم الدورة | Get course id
        let lessonId = $(this).data('lesson-id'); // استرجاع رقم الدرس | Get lesson id
        $.ajax(
            {
                method: "GET", // نوع العملية  | Method type 
                url: base_url + "/admin/course-content/edit-lesson", // الذهاب الى الرابط | Go to url
                data: {
                    'course_id': courseId,
                    'chapter_id': chapterId,
                    'lesson_id': lessonId
                }, // لمعرفة الدرس الي راح اضيفه تابع لاي دورة و شابتر
                beforeSend: function () {
                    $('.dynamic-modal-content').html(loader); // عرض اللودر داخل النموذج | Show loader inside modal
                },
                success: function (data) {
                    $('.dynamic-modal-content').html(data); // عرض المحتوى داخل النموذج | Show content inside modal
                },
                error: function (xhr, status, error) {

                },
                complete: function () {

                }
            }
        ); // Ajax Execute
    });
});