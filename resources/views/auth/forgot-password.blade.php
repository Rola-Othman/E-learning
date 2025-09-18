{{-- تصميم صفحةاعادة ارسال رابط تغيير كلمة المرور عن طريق الرابط --}}
@extends('frontend.layouts.master'); {{-- استدعاء قالب الصفحة --}}
@section('content') {{-- بناء  محتوى الصفحة --}}
    <!--===========================
                SIGN IN START
            ============================-->
    <section class="wsus__sign_in">
        <div class="row align-items-center">
            <div class="col-xxl-5 col-xl-6 col-lg-6 wow fadeInLeft">
                <div class="wsus__sign_img">
                    <img src="{{ asset('frontend/assets/images/login_img_2.jpg') }}" alt="login" class="img-fluid">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('frontend/assets/images/logo.png') }}" alt="EduCore" class="img-fluid">
                    </a>
                </div>
            </div>
            <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-9 m-auto wow fadeInRight">
                <div class="wsus__sign_form_area">
                    <div class="tab-content" id="pills-tabContent">
                        <!--===========================
                             Forgot Password Start
                            ============================-->
                        <!-- Session Status -->
                        <x-auth-session-status class="mb-4" :status="session('status')" /> {{-- عرض الحالة --}}
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                            aria-labelledby="pills-home-tab" tabindex="0">
                            <form method="POST" action="{{ route('password.email') }}"> {{-- فورم لارسال  الرابط لتغيير كلمة المرور --}}
                                @csrf
                                <div class="mb-4">
                                    <h2>Forgot Password<span>!</span></h2>
                                </div>
                                <p>Forgot your password? No problem. Just let us know your email address and we will email
                                    you a password reset link that will allow you to choose a new one.</p>
                                <div class="row">
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Email</label>
                                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                                required placeholder="Your Email"> {{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                            <x-input-error :messages="$errors->get('email')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                        </div>
                                    </div>
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <button type="submit" class="common_btn">Email Password Reset Link</button> {{-- زر ارسال رابط اعادة تعيين كلمة المرور --}}
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <!--===========================
                             Forgot Password end
                            ============================-->

                    </div>
                </div>
            </div>
        </div>
        <a class="back_btn" href="{{ route('home') }}">Back to Home</a>
    </section>
    <!--===========================
                SIGN IN END
            ============================-->
@endsection
