{{-- تصميم صفحة اضافة المدربين المميزين --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Featured Instructors</h3>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.featured-instructor-section.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <x-image-preview src="{{ asset($featuredInstructor?->instructor_image) }}"
                                            style="background-color: rgb(197, 197, 197)" />
                                        <label class="form-label">Instructor Image</label>
                                        <input type="file" class="form-control" name="instructor_image" placeholder="">
                                        <input type="hidden" name="old_instructor_image" value="">
                                        <x-input-error :messages="$errors->get('instructor_image')" class="mt-2" />
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title" id="title"
                                            value="{{ $featuredInstructor?->title }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('title')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Sub Title</label>
                                        <textarea class="form-control" name="subtitle" id="subtitle">{{ $featuredInstructor?->subtitle }}</textarea>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('subtitle')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Button Text</label>
                                        <input type="text" class="form-control" name="button_text" id="button_text"
                                            value="{{ $featuredInstructor?->button_text }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('button_text')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Button Url</label>
                                        <input type="text" class="form-control" name="button_url" id="button_url"
                                            value="{{ $featuredInstructor?->button_url }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('button_url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Instructor</label>
                                        <select class="select2 select_instructor" name='instructor_id'>
                                            <option value=""> Please Select </option>
                                            @foreach ($instructors as $instructor)
                                                <option @selected($featuredInstructor?->instructor_id  == $instructor->id) value="{{ $instructor->id }}">
                                                    {{ $instructor->name }} -
                                                    {{ $instructor->email }} </option>
                                            @endforeach
                                        </select>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('subtitle_one')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Courses</label>
                                        <select multiple class="select2 instructor_courses" name='featured_courses[]'>
                                            @foreach ($selectedInstructorCourses as $course)
                                                <option @selected(in_array($course->id, $selectedCourses)) value="{{ $course?->id }}">
                                                    {{ $course?->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('subtitle_one')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="ti ti-device-floppy"></i>
                                        Update Feature
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
        </div>
    @endsection
    @push('scripts')
        <script type="module">
            $(function() {
                $('.select2').select2();
            });
        </script>
    @endpush
