const csrf_token = $(`meta[name="csrf_token"]`).attr('content'); // الحصول على توكن CSRF من الميتا تاج
const base_url = $(`meta[name="base_url"]`).attr('content'); // استرجاع الرابط الرئيسي | get base url for site

/** Certificate Js */
$(function () {
    $('.draggable-element').draggable({
        containment: '.certificate-body', // عشان لما تسحب المحتوى م يطلع لبرا الكلاس يظل محصور بداخله
        stop: function (event, ui) {
            var elementId = $(this).attr('id');
            var xPosition = ui.position.left;
            var yPosition = ui.position.top;

            $.ajax({
                method: 'POST',
                url: `${base_url}/admin/certificate-item`,
                data: {
                    '_token':csrf_token,
                    'element_id':elementId,
                    'x_position':xPosition,
                    'y_position':yPosition
                },
                beforeSend: function () { },
                success: function (data) { },
                error: function (xhr, status, error) { }
            });

        }
    });
});