{{--  تصميم صفحة لتسجيل الطالب والمدرب --}}
@extends('frontend.layouts.master'); {{-- استدعاء قالب الصفحة --}}
@section('content') {{-- بناء  محتوى الصفحة --}}
<!--===========================
                SIGN UP START
            ============================-->
<section class="wsus__sign_in sign_up">
    <div class="row align-items-center">
        <div class="col-xxl-5 col-xl-6 col-lg-6 wow fadeInLeft">
            <div class="wsus__sign_img">
                <img src="{{ asset('frontend/assets/images/login_img_1.jpg') }}" alt="login" class="img-fluid">
                <a href="{{ route('home') }}">
                    <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="EduCore" class="img-fluid">
                </a>
            </div>
        </div>
        <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-9 m-auto wow fadeInRight">
            <div class="wsus__sign_form_area">
                <ul class="nav nav-pills" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home"
                            aria-selected="true">Student</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill"
                            data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile"
                            aria-selected="false">Instructor</button>
                    </li>
                </ul>
                <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                        aria-labelledby="pills-home-tab" tabindex="0">
                        {{-- , ['type' => 'student'] --}}
                        <form method="POST" action="{{ route('register', ['type' => 'student']) }}"> {{-- فورم لتسجيل الطالب  --}}
                            @csrf
                            <h2>Sign Up<span>!</span></h2>
                            <p class="new_user">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <label>Name</label>
                                        <input type="text" id="name" name='name' value="{{ old('name') }}"
                                            required placeholder="Name"> {{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                    </div>
                                </div>

                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <label>Your email</label>
                                        <input type="email" id='email' name='email' value="{{ old('email') }}"
                                            required placeholder="Your email">{{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />{{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <label>Password</label>
                                        <input type="password" id='password' name='password'
                                            placeholder="Your password">{{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <label>Confirm Password</label>
                                        <input type="password" id='password_confirmation' name='password_confirmation'
                                            placeholder="Your confirm password"> {{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <button type="submit" class="common_btn">Sign Up</button>
                                        {{-- زر لتأكيد عملية التسجيل --}}
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    {{-- ------------------------------------------ --}}
                    <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab"
                        tabindex="0">
                        {{-- method="POST" action="{{ route('register', ['type' => 'instructor']) }}" --}}
                        <form method="POST" action="{{ route('register', ['type' => 'instructor']) }}" enctype="multipart/form-data"> {{-- فورم لتسجيل المدرب  --}}
                            @csrf
                            <h2>Instructor Sign Up<span>!</span></h2>
                            <p class="new_user">Already have an account? <a href="{{ route('login') }}">Sign In</a></p>
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <label>Name</label>
                                        <input type="text" id="name" name='name'
                                            required placeholder="Name"> {{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                    </div>
                                </div>

                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <label>Your email</label>
                                        <input type="email" id='email' name='email' required
                                            placeholder="Your email">{{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />{{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <label>Document(Education/Certificate)</label>
                                        <input type="file" id='document' name='document' required
                                            placeholder="Your document">{{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('document')" class="mt-2" />{{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <label>Password</label>
                                        <input type="password" id='password' name='password'
                                            placeholder="Your password">{{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <label>Confirm Password</label>
                                        <input type="password" id='password_confirmation'
                                            name='password_confirmation' placeholder="Your confirm password">
                                        {{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                    </div>
                                </div>
                                <div class="col-xl-12">
                                    <div class="wsus__login_form_input">
                                        <button type="submit" class="common_btn">Sign Up</button>
                                        {{-- زر لتأكيد عملية التسجيل --}}
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <a class="back_btn" href="{{ route('home') }}">Back to Home</a>
</section>
<!--===========================
                SIGN UP END
            ============================-->
@endsection
