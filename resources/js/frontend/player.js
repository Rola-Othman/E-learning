/** Variables */
const base_url = $(`meta[name="base_url"]`).attr('content'); // استرجاع الرابط الرئيسي | get base url for site
const csrf_token = $(`meta[name="csrf_token"]`).attr('content'); // الحصول على توكن CSRF من الميتا تاج
const notyf = new Notyf({
    duration: 8000,
    dismissible: true
}); // notfy init

/** Reuseable Functions */

function playerHtml(id, source_type, source, file_type) {
    if (source_type == 'youtube') {
        let player = `<video id="vid1" class="video-js vjs-default-skin" controls autoplay width="640" height="264"
                    data-setup='{ "techOrder": ["youtube"], "sources": [{ "type": "video/youtube", "src": "${source}"}] }'>
                </video>`;
        return player;

    }
    else if (source_type == 'vimeo') {
        let vimeo = ` <video id="vid1" class="video-js" width="640" height="264"
                    data-setup='{ "techOrder": ["vimeo"], "sources": [{ "type": "video/vimeo", "src": "${source}"}], "vimeo": { "color": "#fbc51b"} }'>
                </video>`;
        return vimeo;
    }
    else if (source_type == 'upload' || source_type == 'external_link') {
        if (file_type == 'doc') {
            renderDocPreview(source);
            return;
        }
        else if (file_type == 'file') {
            let player = `<div class="file_type">
                            <div class='file_type_inner'>
                                <div>
                                  <img src="${base_url}/default-files/folder.png" alt="">
                                </div>
                            <h6 class='mt-2'>Type:File</h6>
                            ${source_type == 'external_link' ? ` <a href="${source}" target='_blank' class="common_btn mt-3">Download</a>`:` <a href="${base_url}/student/file-download/${id}" class="common_btn mt-3">Download</a>`}
                           
                            </div>
                        </div>`;
            return player;
        }
        let vimeo = `<iframe src="${source}" width="640" height="264" frameborder="0" allowfullscreen webkitallowfullscreen mozallowfullscreen></iframe>`;
        return vimeo;
    }
}

async function renderDocPreview(url) {
    const response = await fetch(url);
    if (!response.ok) {
        throw new Error(`Error: ${response.status}`);
    }
    else {
        const blob = await response.blob();
        docx.renderAsync(blob, document.getElementsByClassName("video_holder")[0])
            .then(x => console.log("docx: finished"));
    }
}

function updateWatchHistory(courseId, chapterId, lessonId) {
    $.ajax({
        method: 'POST',
        url: `${base_url}/student/update-watch-history`,
        data: {
            'course_id': courseId,
            'chapter_id': chapterId,
            'lesson_id': lessonId,
            '_token': csrf_token
        },
        beforeSend: function () { },
        success: function (data) {

        },
        error: function (xhr, status, error) {
        }
    });
}

/** on dom load */
$('.lesson').on('click', function (e) {

    $('.lesson').removeClass('active'); //  اذا الطالب كان موقف عند شابتر معين ودرس معين راح يشيل من عنده كلاس اكتيف ويضيف ع الدرس الجديد كلاس اكتيف
    $(this).addClass('active');
    let courseId = $(this).data('course-id');
    let chapterId = $(this).data('chapter-id');
    let lessonId = $(this).data('lesson-id');
    $.ajax({
        method: 'GET',
        url: `${base_url}/student/get-lesson-content`,
        data: {
            'course_id': courseId,
            'chapter_id': chapterId,
            'lesson_id': lessonId
        },
        beforeSend: function () { },
        success: function (data) {
            console.log(data);
            // تشغيل فديوهات الدروس بناءا ع النوع
            $('.video_holder').html(playerHtml(data.id,data.storage, data.file_path, data.file_type));
            /** load about lecture decsription */
            $('.about_lecture').text(data.description);
            // resetting any existing player
            if (videojs.getPlayers()["vid1"]) {
                videojs.getPlayers()["vid1"].dispose();
            }

            // initializing the player
            if ($("#vid1").length > 0) {
                videojs("vid1").ready(function () {
                    this.play();
                });
            }

            /** Update watch histoty */
            updateWatchHistory(courseId, chapterId, lessonId);
        },
        error: function (xhr, status, error) {
        }
    });
});

/*************************************************************************** */
// هذا الكود يتم تنفيذه اذا ضغط الطالب التشيك بوكس عشان يحدث اذا كمل الدرس او لا
$('.make_completed').on('click', function (e) {
    let courseId = $(this).data('course-id');
    let chapterId = $(this).data('chapter-id');
    let lessonId = $(this).data('lesson-id');
    $.ajax({
        method: 'POST',
        url: `${base_url}/student/update-lesson-completion`,
        data: {
            'course_id': courseId,
            'chapter_id': chapterId,
            'lesson_id': lessonId,
            '_token': csrf_token
        },
        beforeSend: function () { },
        success: function (data) {
            notyf.success(data.message);
        },
        error: function (xhr, status, error) {
        }
    });
}); 