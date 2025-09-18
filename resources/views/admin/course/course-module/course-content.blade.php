{{-- بناء ثاني تاب | Build Seconed tab --}}
@extends('admin.course.course-module.course-app') {{-- تضمين قالب الدورات | Import Courses Teamplate --}}
@section('tab_content')
    {{-- محتوى الصفحة  | Contents Of Page --}}
    <div class="tab-pane fade show active" id="pills-contact" role="tabpanel" aria-labelledby="pills-contact-tab" tabindex="0">
        <form action="" class="more_info_form course-form">
            @csrf
            <input type="hidden" name="current_step" value="3"> {{-- تخزين التاب الحالي | Store Current Step --}}
            <input type="hidden" name="next_step" value="4"> {{-- تخزين التاب التالي | Store next Step --}}
            <input type="hidden" name="id" value="{{ request()?->id }}"> {{-- تخزين رقم الشابتر | Store Chapter id --}}
        </form>
        <div class="add_course_content">
            <div class="add_course_content_btn_area d-flex flex-wrap justify-content-between mt-3">
                <a class="common_btn dynamic-modal-btn btn btn-primary" data-id="{{ $courseId }}">Add New Chapter</a>
                {{-- زر إضافة شابتر جديد | Button Add New Chapter --}}
                <a class="common_btn sort_chapter_btn btn btn-primary" data-id="{{ $courseId }}"
                    href="javascript:;">Short Chapter</a>
            </div>
            <div class="accordion" id="accordionExample">
                @foreach ($chapters as $chapter)
                    {{-- طباعة الفصول | Print Chapters --}}
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                data-bs-target="#collapse-{{ $chapter->id }}" aria-expanded="true"
                                aria-controls="collapse-{{ $chapter->id }}">
                                <span>{{ $chapter->title }}</span>
                            </button>
                            <div class="add_course_content_action_btn">
                                <div class="dropdown">
                                    <div class="btn btn-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="ti ti-plus"></i>
                                    </div>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li class="add_lesson" data-chapter-id="{{ $chapter->id }}"
                                            data-course-id="{{ $chapter->course_id }}"><a class="dropdown-item"
                                                href="javascript:;">Add
                                                Lesson</a>
                                        </li>
                                    </ul>
                                </div>
                                <a class="edit edit_chapter" data-chapter-id="{{ $chapter->id }}"
                                    data-course-id="{{ $chapter->course_id }}" href="#"><i class="ti ti-edit"></i></a>
                                <a class="del delete-item text-red"
                                    href="{{ route('admin.course-content.destroy-chapter', $chapter->id) }}"><i
                                        class="ti ti-trash"></i></a>
                            </div>
                        </h2>
                        <div id="collapse-{{ $chapter->id }}" class="accordion-collapse collapse"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                                <ul class="item_list sortable_list">
                                    @foreach ($chapter->lessons ?? [] as $lesson)
                                        <li data-lesson-id="{{ $lesson->id }}" data-chapter-id="{{ $chapter->id }}">
                                            <span>{{ $lesson->title }}</span>
                                            <div class="add_course_content_action_btn">
                                                <a class="edit_lesson" data-lesson-id="{{ $lesson->id }}"
                                                    data-chapter-id="{{ $chapter->id }}"
                                                    data-course-id="{{ $chapter->course_id }}" href="javascript:;"><i
                                                        class="ti ti-edit"></i></a>
                                                <a class="del delete-item"
                                                    href="{{ route('admin.course-content.destroy-lesson', $lesson->id) }}"><i
                                                        class="ti ti-trash"></i></a>
                                                <a class="arrow dragger" href="javascript:;">
                                                    <i class="ti ti-arrows-move"></i>
                                                </a>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- @push('uiscripts')
        <script src="{{ asset('frontend/assets/js/jquery-3.7.1.min.js') }}"></script>
        <!-- jQuery UI -->

        <script src="{{ asset('frontend/assets/js/jquery-ui.min.js') }}"></script>
        <script>
            $('.sortable_list').sortable({
                items: "> li",
                containment: "parent",
                cursor: "move",
                handle: ".dragger"
            });
        </script>
    @endpush --}}
@endsection
