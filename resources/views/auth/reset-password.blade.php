{{-- تصميم صفحة للطالب والمدرب عشان اذا نسى الباسورد --}}

@extends('frontend.layouts.master'); {{-- استدعاء قالب الصفحة --}}
@section('content') {{-- بناء  محتوى الصفحة --}}
    <!--===========================
          Reset Password START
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
                        <x-auth-session-status class="mb-4" :status="session('status')" /> {{-- عرض رسالة تم ارسال الرابط ع البريد --}}
                        <div class="tab-pane fade show active" id="pills-home" role="tabpanel"
                            aria-labelledby="pills-home-tab" tabindex="0">
                            <form method="POST" action="{{ route('password.store') }}"> {{-- فورم تغيير كلمة المرور --}}
                                @csrf
                                <!-- Password Reset Token -->
                                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                                <h2>Reset Password<span>!</span></h2>
                                {{-- <p class="new_user">New User ? <a href="{{ route('register') }}">Create an Account</a></p> --}}
                                <div class="row">
                                    
                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Email</label>
                                            <input type="email" id="email" name="email" value="{{ old('email', $request->email) }}"
                                                required placeholder="Your Email"> {{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                            <x-input-error :messages="$errors->get('email')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Password </label>
                                            <input type="password" id="password" name="password" required
                                                placeholder="Password"> {{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                            <x-input-error :messages="$errors->get('password')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ  --}}
                                        </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <label>Confirm Password </label>
                                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                                placeholder="Confirm Password"> {{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" /> {{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ    --}}
                                                     
                                                                                  </div>
                                    </div>

                                    <div class="col-xl-12">
                                        <div class="wsus__login_form_input">
                                            <button type="submit" class="common_btn">Reset Password</button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--===========================
                Reset Password END
            ============================-->
@endsection
