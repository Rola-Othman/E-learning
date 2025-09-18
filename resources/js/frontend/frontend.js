import './cart'; // تضمين ملف cart.js | import cart file
const notyf = new Notyf({
    duration: 8000,
    dismissible: true
}); // notfy init
const base_url = $(`meta[name="base_url"]`).attr('content');
// /** Ez share init */
// document.addEventListener("DOMContentLoaded", function () {
//     ezShare.execute();
// });

document.addEventListener('DOMContentLoaded', function () {
    new VenoBox({
        selector: '.venobox'
    });
});



$(function () {
    const csrf_token = $(`meta[name="csrf_token"]`).attr('content'); // الحصول على توكن CSRF من الميتا تاج

    // dynamic delete popup
    $('.delete-item').on('click', function (e) {
        e.preventDefault();

        let url = $(this).attr('href');
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                // Swal.fire({
                //     title: "Deleted!",
                //     text: "Your file has been deleted.",
                //     icon: "success"
                // });
                $.ajax({
                    method: 'DELETE',
                    url: url,
                    data: {
                        _token: csrf_token
                    },
                    beforeSend: function () {

                    },
                    success: function () {
                        window.location.reload();
                    },
                    error: function (xhr, status, error) {
                        notyf.error(error);
                    },
                    complete: function () {

                    }
                });
            }
        });
    });
    // subscribe to newsletter
    $('.newsletter').on('submit', function (e) {
        e.preventDefault();
        let fromData = $(this).serialize();
        $.ajax({
            'method': 'POST',
            'url': `${base_url}/newsletter-subscribe`,
            'data': fromData,
            beforeSend: function () {
                $('.newsletter-btn').text('Subscribing...');
                // Disable the button to prevent multiple clicks
                $('.newsletter-btn').prop('disabled', true);
            },
            'success': function (data) {
                notyf.success(data.message);
                $('.newsletter-btn').text('Subscribe');
                $('.newsletter').trigger('reset');
                $('.newsletter-btn').prop('disabled', false);
                // $('.newsletter input[name="email"]').val('');

            },
            'error': function (xhr, status, error) {
                notyf.error(xhr.responseJSON.message);
                $('.newsletter-btn').text('Subscribe');
                $('.newsletter').trigger('reset');
                $('.newsletter-btn').prop('disabled', false);
                // if (xhr.status === 422) {
                //     notyf.error('Please enter a valid email address');
                // } else {
                //     notyf.error('An error occurred while subscribing to the newsletter');
                // }
            },

        });
    });
});