{{-- تعديل اول تاب | Edit First tab --}}
@extends('frontend.instructor-dashboard.course.course-app') {{-- تضمين قالب الدورات | Import Courses Teamplate --}}
@section('course_content')
    {{-- محتوى الصفحة  | Contents Of Page --}}
    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
        <div class="add_course_basic_info">
            <form action="" class='more_info_form course-form' enctype="multipart/form-data">
                {{-- تعديل البيانات الاساسية | update Basic Info --}}
                @csrf
                <input type="hidden" name="current_step" value="1"> {{-- تخزين التاب الحالي | Store Current Step --}}
                <input type="hidden" name="next_step" value="2"> {{-- تخزين التاب التالي | Store next Step --}}
                <input type="hidden" name="id" value="{{ request()?->id }}"> {{-- تخزين رقم الكورس | Store Course id --}}
                <div class="row">
                    <div class="col-xl-12">
                        <div class="add_course_basic_info_imput">
                            <label for="#">Title *</label>
                            <input type="text" placeholder="Title" name='title' value="{{ $course->title }}">
                            {{-- حقل لاسم الدورة | Course name field --}}
                        </div>
                    </div>

                    <div class="col-xl-12">
                        <div class="add_course_basic_info_imput">
                            <label for="#">Seo description</label>
                            <input type="text" placeholder="Seo description" name='seo_description'
                                value="{{ $course->seo_description }}"> {{-- حقل  لمحركات البحث| seo_description field --}}
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <div class="add_course_basic_info_imput">
                            <label for="#">Thumbnail *</label>
                            <input type="file" name='thumbnail'> {{-- حقل لرفع صورة الكورس| upload course image field --}}
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="add_course_basic_info_imput">
                            <label for="#">Demo Video Storage <b>(optional)</b></label>
                            <select class="source_storage" name='demo_video_storage'>
                                <option value=""> Please Select </option>
                                <option @selected($course?->demo_video_storage === 'upload') value="upload"> Upload </option>
                                <option @selected($course?->demo_video_storage === 'youtube') value="youtube"> Youtube </option>
                                <option @selected($course?->demo_video_storage === 'vimeo') value="vimeo"> Vimeo </option>
                                <option @selected($course?->demo_video_storage === 'external_link') value="external_link"> External Link </option>
                            </select> {{-- حقل لاختيار نوع نموذج الفديو| Demo Video Storage field --}}
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="add_course_basic_info_imput upload_source {{ $course->demo_video_source == 'upload' ? '' : 'd-none' }}">
                            <label for="#">Path</label>
                            <div class="input-group">
                                <span class="input-group-btn">
                                    <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-primary">
                                        <i class="fa fa-picture-o"></i> Choose
                                    </a>
                                </span>
                                <input id="thumbnail" class="form-control source_input" type="text" name="file"
                                    value="{{ $course->demo_video_source }}">
                            </div>
                        </div>
                        <div
                            class="add_course_basic_info_imput external_source {{ $course->demo_video_source != 'upload' ? '' : 'd-none' }}">
                            <label for="#">Patha</label>
                            <input type="text" class="source_input" name='url'
                                value="{{ $course->demo_video_source }}"> {{-- حقل المسار| Path field --}}
                        </div>
                    </div>

                    <div class="col-xl-6">
                        <div class="add_course_basic_info_imput">
                            <label for="#">Price *</label>
                            <input type="text" placeholder="Price" name='price' value="{{ $course->price }}">
                            {{-- حقل السعر| price field --}}
                            <p>Put 0 for free</p>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="add_course_basic_info_imput">
                            <label for="#">Discount Price</label>
                            <input type="text" placeholder="Price" name='discount' value="{{ $course->discount }}">
                            {{-- حقل لمبلغ الخصم| discount field --}}
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <div class="add_course_basic_info_imput mb-0">
                            <label for="#">Description</label>
                            <textarea rows="8" placeholder="Description" name='description' class="editor">{!! $course->description !!}</textarea> {{-- حقل للوصف| description field --}}
                            <button type="submit" class="common_btn mt_20">Save</button> {{-- تنفيذ الطلب | Execute Order --}}
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('admin/assets/js/text-editor.js') }}"></script>
@endpush
@push('scripts')
    <script>
        $('#lfm').filemanager('file');
    </script>
@endpush
