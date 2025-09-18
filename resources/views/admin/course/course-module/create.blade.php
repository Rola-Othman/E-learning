@extends('admin.course.course-module.course-app') {{-- تضمين قالب الدورات | Import Courses Teamplate --}}
@section('tab_content')
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab" tabindex="0">
            <div class="add_course_basic_info">
                <form action="{{ route('instructor.courses.store-basic-info') }}" method="POST"
                    class='basic_info_form course-form' enctype="multipart/form-data">
                    {{-- اضافة البيانات الاساسية | Add Basic Info --}}
                    @csrf
                    <input type="hidden" name="current_step" value="1"> {{-- تخزين التاب الحالي | Store Current Step --}}
                    <input type="hidden" name="next_step" value="2"> {{-- تخزين التاب التالي | Store next Step --}}
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="add_course_basic_info_imput">
                                <label for="#">Instructor *</b></label>
                          
                                <select class="select2" name='instructor'>
                                    <option value=""> Please Select </option>
                                    @foreach ($instructors as $instructor)
                                        <option value="{{ $instructor->id }}"> {{ $instructor->name }} - {{ $instructor->email }} </option>
                                    @endforeach
                                </select> {{-- حقل لاختيار نوع نموذج الفديو| Demo Video Storage field --}}
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="add_course_basic_info_imput">
                                <label for="#">Title *</label>
                                <input type="text" placeholder="Title" name='title'>
                                {{-- حقل لاسم الدورة | Course name field --}}
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="add_course_basic_info_imput">
                                <label for="#">Seo description</label>
                                <input type="text" placeholder="Seo description" name='seo_description'>
                                {{-- حقل  لمحركات البحث| seo_description field --}}
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="add_course_basic_info_imput">
                                <label for="#">Thumbnail *</label>
                                <input type="file" name='thumbnail'> {{-- حقل لرفع صورة الكورس| upload course image field --}}
                            </div>
                        </div>

                        <div class="col-xl-6">
                            <div class="add_course_basic_info_imput upload_source">
                                <label for="#">Path</label>
                                <div class="input-group">
                                    <span class="input-group-btn">
                                        <a id="lfm" data-input="thumbnail" data-preview="holder"
                                            class="btn btn-primary">
                                            <i class="fa fa-picture-o"></i> Choose
                                        </a>
                                    </span>
                                    <input id="thumbnail" class="form-control source_input" type="text" name="file">
                                </div>
                            </div>
                            <div class="add_course_basic_info_imput external_source d-none">
                                <label for="#">Path</label>
                                <input type="text" class="source_input" name='url'>
                                {{-- حقل المسار| Path field --}}
                            </div>
                        </div>



                        <div class="col-xl-6">
                            <div class="add_course_basic_info_imput">
                                <label for="#">Price *</label>
                                <input type="text" placeholder="Price" name='price'>
                                {{-- حقل السعر| price field --}}
                                <p>Put 0 for free</p>
                            </div>
                        </div>
                        <div class="col-xl-6">
                            <div class="add_course_basic_info_imput">
                                <label for="#">Discount Price</label>
                                <input type="text" placeholder="Price" name='discount'>
                                {{-- حقل لمبلغ الخصم| discount field --}}
                            </div>
                        </div>
                        <div class="col-xl-12">
                            <div class="add_course_basic_info_imput mb-0">
                                <label for="#">Description</label>
                                <textarea rows="8" placeholder="Description" name='description'></textarea> {{-- حقل للوصف| description field --}}
                                <button type="submit" class="btn btn-primary mt_3">Save</button>
                                {{-- تنفيذ الطلب | Execute Order --}}
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
