/** Variables */
const base_url = $(`meta[name="base_url"]`).attr('content'); // استرجاع الرابط الرئيسي | get base url for site
const csrf_token = $(`meta[name="csrf_token"]`).attr('content'); // الحصول على توكن CSRF من الميتا تاج

/** reuseable functions */
function addToCart(courseId) {
    $.ajax({
        method: 'POST',
        'url': base_url + '/add-to-cart/' + courseId,
        data: {
            _token: csrf_token
        },
        beforeSend: function () {
            $('.add_to_cart').text('Adding...'); // تغيير نص الزر أثناء الإضافة | Change button text while adding
        },
        success: function (data) {
            $('.cart_count').html(data.cart_count); // تحديث عدد العناصر في السلة | Update cart count
            notyf.success(data.message); // عرض رسالة النجاح | Show success message
                $('.add_to_cart').text('Add To Cart'); // تغيير نص الزر بعد الإضافة | Change button text after adding
        },
        error: function (xhr, status, error) {
            let errorMsg = xhr.responseJSON.message;
            notyf.error(errorMsg); // عرض رسالة الخطأ | Show error message
            $('.add_to_cart').text('Add To Cart'); // تغيير نص الزر في حال حصول خطأ | Change button text if something went wrong
        },
    });
}

/** On Dom Load (After loading page)*/
$(function () {
    $('.add_to_cart').on('click', function (e) {
        e.preventDefault();
        let courseId = $(this).data('course-id');
        addToCart(courseId);
    })
});