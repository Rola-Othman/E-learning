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
                        <div class="wsus__breadcrumb_text">
                            <h1>Become an Instructor</h1>
                            <ul>
                                <li><a href="url('/')">Home</a></li>
                                <li>Become an Instructor</li>
                            </ul>
                        </div>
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
                @include('frontend.student-dashboard.sidebar') {{-- تضمين السايد بار  --}}
                <div class="col-xl-9 col-md-8">
                
                    <div class="text-end">
                        <a href="{{ route('student.dashboard') }}" class="common_btn">
                            Back to home
                        </a>
                    </div>
                   
                    <div class="card mt-4">
                        <div class="card-header">
                            Become an Instructor
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('student.become-instructor.update', auth()->user()->id) }}" enctype="multipart/form-data">
                                @csrf
                                <div class="form-group">
                                    <label>Document(Education/Certificate)</label>
                                        <input type="file" id='document' name='document' required
                                            placeholder="Your document">{{-- انشاء حقل نصي لاستقبال القيمة من المستخدم --}}
                                        <x-input-error :messages="$errors->get('document')" class="mt-2" />{{-- في حال حدوث خطأ عند الادخال ، عرض رسالة الخطأ --}}
                                </div>
                                <div class="form-group mt-3">
                                    <button class="common_btn" type="submit">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    </div>
                </div>
        </div>
    </section>
    <!--===========================
                    DASHBOARD OVERVIEW END
                ============================-->
@endsection
