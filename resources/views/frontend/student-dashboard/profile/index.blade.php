@extends('frontend.layouts.master')
@section('content')
    <!--===========================
                            BREADCRUMB START
                        ============================-->
    <section class="wsus__breadcrumb" style="background: url({{ asset(config('settings.site_breadcrumb')) }});">

        <div class="wsus__breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInUp">
                        {{-- <div class="wsus__breadcrumb_text">
                            <h1>Student Dashboard</h1>
                            <ul>
                                <li><a href="url('/')">Home</a></li>
                                <li>Student Dashboard</li>
                            </ul>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--===========================
                            BREADCRUMB END
        ============================-->

    <!--===========================
                            DASHBOARD OVERVIEW START
                        ============================-->
    <section class="wsus__dashboard mt_90 xs_mt_70 pb_120 xs_pb_100">
        <div class="container">
            <div class="row">
                @include('frontend.student-dashboard.sidebar') {{-- تضمين السايد بار --}}
                <div class="col-xl-9 col-md-8 wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
                    <div class="wsus__dashboard_contant">
                        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
                            <div class="wsus__dashboard_heading">
                                <h5>Update Your Information</h5>
                                <p>Manage your courses and its update like live, draft and insight.</p>
                            </div>
                        </div>

{{-- --- --}}

                        <form action="{{ route('student.profile.update') }}" method="POST"
                            class="wsus__dashboard_profile_update" enctype="multipart/form-data"> {{-- فورم تعديل البيانات الاساسية --}}
                            @csrf
                            <div class="wsus__dashboard_profile wsus__dashboard_profile_avatar">
                                <div class="img">
                                    <img src="{{ asset(auth()->user()->image) }}" alt="profile" class="img-fluid w-100">
                                    <label for="profile_photo">
                                        <img src="{{ asset('frontend/assets/images/dash_camera.png') }}" alt="camera"
                                            class="img-fluid w-100">
                                    </label>
                                    <input name='avatar' type="file" id="profile_photo" hidden="">
                                    <x-input-error :messages="$errors->get('avatar')" class="mt-2" />
                                </div>
                                <div class="text">
                                    <h6>Your avatar</h6>
                                    <p>PNG or JPG no bigger than 400px wide and tall.</p>
                                </div>
                            </div> {{-- تعديل الصورة للمستخدم --}}
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Full name</label>
                                        <input type="text" name='name' value='{{ auth()->user()->name }}'
                                            placeholder="Enter your full name">
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>
                                </div> {{-- تعديل الاسم للمستخدم --}}
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Headline</label>
                                        <input type="text" name='heading' value='{{ auth()->user()->headline }}'
                                            placeholder="Enter your Headline">
                                        <x-input-error :messages="$errors->get('heading')" class="mt-2" />
                                    </div>
                                </div> {{-- تعديل Headline للمستخدم --}}
                                <div class="col-xl-6">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Email</label>
                                        <input type="text" name='email' value='{{ auth()->user()->email }}'
                                            placeholder="Enter your email">
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>
                                </div> {{-- تعديل البريد  للمستخدم --}}
                                <div class="col-xl-6">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Gender</label>
                                        <select class="form-control" name="gender" id="">
                                            <option value="">Select</option>
                                            <option @selected(auth()->user()->gender === 'female') value="female">Female</option>
                                            <option @selected(auth()->user()->gender === 'male') value="male">Male</option>
                                        </select>
                                        <x-input-error :messages="$errors->get('gender')" class="mt-2" />
                                    </div>
                                </div> {{-- تعديل الجنس للمستخدم --}}
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>About Me</label>
                                        <textarea name='about' rows="7" placeholder="Your text here">{{ auth()->user()->bio }}</textarea>
                                        <x-input-error :messages="$errors->get('about')" class="mt-2" />
                                    </div>
                                </div> {{-- تعديل نبذة عني للمستخدم --}}
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_btn">
                                        <button type="submit" class="common_btn">Update Profile</button>
                                    </div>
                                </div> {{-- زر لحفظ التعديلات --}}
                            </div>
                        </form>
                    </div>

                    {{-- -UPDATE PASSWORD- --}}
                    <div class="wsus__dashboard_contant">
                        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
                            <div class="wsus__dashboard_heading">
                                <h5>Update Your Password</h5>
                                <p>Add your new Password here to update</p>
                            </div>
                        </div>

                        <form action="{{ route('student.profile.update-password') }}" method="POST"
                            class="wsus__dashboard_profile_update"> {{-- فورم تعديل كلمة المرور --}}
                            @csrf
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Current Password</label>
                                        <input type="password" name='current_password'
                                            placeholder="Enter your current password">
                                        <x-input-error :messages="$errors->get('current_password')" class="mt-2" />
                                    </div>
                                </div> {{-- كتابة كلمة المرور الحالية للمستخدم --}}
                                <div class="col-md-6">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Password</label>
                                        <input type="password" name='password' placeholder="Enter your new password">
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>
                                </div> {{-- كتابة كلمة المرور الجديدة للمستخدم --}}
                                <div class="col-md-6">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Confirm Password</label>
                                        <input type="password" name='password_confirmation'
                                            placeholder="Enter your Confirm password">
                                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                    </div>
                                </div> {{-- تأكيد كلمة المرور الجديدة للمستخدم --}}

                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_btn">
                                        <button type="submit" class="common_btn">Update Password</button>
                                    </div>
                                </div> {{-- زر لحفظ التعديلات --}}
                            </div>
                        </form>
                    </div>
                    {{-- -SOCIAL MEDIA- --}}
                    <div class="wsus__dashboard_contant">
                        <div class="wsus__dashboard_contant_top d-flex flex-wrap justify-content-between">
                            <div class="wsus__dashboard_heading">
                                <h5>Update Your Social Information</h5>
                                <p>Put your social media here.</p>
                            </div>
                        </div>

                        <form action="{{ route('student.profile.update-social') }}" method="POST"
                            class="wsus__dashboard_profile_update"> {{-- تعديل معلومات السوشيال ميديا --}}
                            @csrf
                            <div class="row">
                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>FaceBook</label>
                                        <input type="text" name='facebook' value='{{ auth()->user()->facebook }}' placeholder="Enter your Facebook account">
                                        <x-input-error :messages="$errors->get('facebook')" class="mt-2" />
                                    </div>
                                </div> {{-- تعديل حساب الفيسبوك للمستخدم --}}

                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>X</label>
                                        <input type="text" name='x' value='{{ auth()->user()->x }}' placeholder="Enter your X account">
                                        <x-input-error :messages="$errors->get('x')" class="mt-2" />
                                    </div>
                                </div> {{-- تعديل حساب X للمستخدم --}}

                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Linkedin</label>
                                        <input type="text" name='linkedin' value='{{ auth()->user()->linkedin }}' placeholder="Enter your Linkedin account">
                                        <x-input-error :messages="$errors->get('linkedin')" class="mt-2" />
                                    </div>
                                </div> {{-- تعديل حساب لينكد ان للمستخدم --}}

                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_info">
                                        <label>Website</label>
                                        <input type="text" name='website' value='{{ auth()->user()->website }}' placeholder="Enter your Website link">
                                        <x-input-error :messages="$errors->get('website')" class="mt-2" />
                                    </div>
                                </div> {{-- تعديل حساب الموقع للمستخدم --}}

                                <div class="col-xl-12">
                                    <div class="wsus__dashboard_profile_update_btn">
                                        <button type="submit" class="common_btn">Update Socials</button>
                                    </div>
                                </div> {{-- زر لحفظ التعديلات --}}
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--===========================
                            DASHBOARD OVERVIEW END
         ============================-->
@endsection
