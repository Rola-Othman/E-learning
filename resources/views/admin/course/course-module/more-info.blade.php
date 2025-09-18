{{-- بناء ثاني تاب | Build Seconed tab --}}
@extends('admin.course.course-module.course-app') {{-- تضمين قالب الدورات | Import Courses Teamplate --}}
@section('tab_content')
    {{-- محتوى الصفحة  | Contents Of Page --}}
    <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
        <div class="add_course_basic_info">
            <form action="" class="more_info_form course-form">
                @csrf
                <input type="hidden" name="id" value="{{ request()?->id }}"> {{-- تخزين رقم الكورس | Store Course id --}}
                <input type="hidden" name="current_step" value="2"> {{-- تخزين التاب الحالي | Store current Step --}}
                <input type="hidden" name="next_step" value="3"> {{-- تخزين التاب التالي | Store next Step --}}
                <div class="row">
                    <div class="col-xl-6">
                        <div class="add_course_more_info_input">
                            <label for="#">Capacity</label>
                            <input type="text" name='capacity' value="{{ $course?->capacity }}" placeholder="Capacity">
                            {{-- حقل لعدد المنضمين للدورة | capacity field --}}
                            <p>leave blank for unlimited</p>
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="add_course_more_info_input">
                            <label for="#">Course Duration (Minutes)*</label>
                            <input type="text" name='duration' value="{{ $course?->duration }}" placeholder="300">
                            {{-- حقل مدة الدورة | duration field --}}
                        </div>
                    </div>
                    <div class="col-xl-6">
                        <div class="add_course_more_info_checkbox">
                            <div class="form-check">
                                <input class="form-check-input" name='qna' type="checkbox" value="1"
                                    @checked($course?->qna === 1) id="flexCheckDefault"> {{-- حقل هل الدورة يوجد لها اسئلة واجوبة | QandA field --}}
                                <label class="form-check-label" for="flexCheckDefault">Q&A</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" name='certificate' type="checkbox" value="1"
                                    @checked($course?->certificate === 1) id="flexCheckDefault2"> {{-- حقل هل له شهادة عند اكمال الدورة | Completion Certificate? field --}}
                                <label class="form-check-label" for="flexCheckDefault2">Completion Certificate</label>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="add_course_more_info_input">
                            <label for="#">Category *</label>
                            <select name='category' class="select2">
                                <option value=""> Please Select </option>
                                @foreach ($categories as $category)
                                    @if ($category->subCategories->isNotEmpty())
                                        <optgroup label="{{ $category->name }}">
                                            @foreach ($category->subCategories as $subCategory)
                                                <option @selected($course?->category_id === $subCategory->id) value="{{ $subCategory->id }}">
                                                    {{ $subCategory->name }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endif
                                @endforeach
                            </select> {{-- حقل لتصنيفات الدورة| category field --}}
                        </div>
                    </div>

                    <div class="col-xl-4">
                        <div class="add_course_more_info_radio_box card p-4">
                            <h3>Level</h3>
                            <div class="bordered"></div>
                            @foreach ($levels as $level)
                                <div class="form-check">
                                    <input value="{{ $level->id }}" class="form-check-input" type="radio"
                                        name="level" id="id-{{ $level->id }}" @checked($course?->course_level_id === $level->id)>
                                    {{-- حقل لمستويات الدورة| level field --}}
                                    <label class="form-check-label" for="id-{{ $level->id }}">
                                        {{ $level->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-xl-4">
                        <div class="add_course_more_info_radio_box card p-4">
                            <h3>Language</h3>
                            <div class="bordered"></div>
                            @foreach ($languages as $lang)
                                <div class="form-check">
                                    <input value="{{ $lang->id }}" class="form-check-input" type="radio"
                                        name="language" id="langid-{{ $lang->id }}" @checked($course?->course_language_id === $lang->id)>
                                    {{-- حقل للغات الدورة| language field --}}
                                    <label class="form-check-label" for="langid-{{ $lang->id }}">
                                        {{ $lang->name }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-xl-12">
                        <button type="submit" class="btn btn-primary">Save</button> {{-- تنفيذ الطلب | Execute Order --}}
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
