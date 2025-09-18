{{-- بناء الهوم بيج --}}
@extends('frontend.layouts.master') {{-- استدعاء قالب الصفحة --}}
@section('content') {{-- بناء قسم المحتوى --}}
 <!--===========================
        BANNER 3 START
    ============================-->
    @include('frontend.pages.home.sections.hero-section')
    <!--===========================
        BANNER 3 END
    ============================-->


    <!--===========================
        CATEGORY 4 START
    ============================-->
    @include('frontend.pages.home.sections.category-section')
    <!--===========================
        CATEGORY 4 END
    ============================-->


    <!--===========================
        ABOUT 3 START
    ============================-->
    @include('frontend.pages.home.sections.about-section')
    <!--===========================
        ABOUT 3 END
    ============================-->


    <!--===========================
        Courses 3 START
    ============================-->
    @include('frontend.pages.home.sections.courses-section')
    <!--===========================
        Courses 3 END
    ============================-->


    <!--===========================
        OFFER START
    ============================-->
    @include('frontend.pages.home.sections.offer-section')
    <!--===========================
        OFFER END
    ============================-->


    <!--===========================
        BECOME INSTRUCTOR START
    ============================-->
    @include('frontend.pages.home.sections.become-instructor-section')
    <!--===========================
        BECOME INSTRUCTOR END
    ============================-->


    <!--===========================
        VIDEO START
    ============================-->
    @include('frontend.pages.home.sections.video-section')
    <!--===========================
        VIDEO END
    ============================-->


    <!--===========================
        BRAND START
    ============================-->
    @include('frontend.pages.home.sections.brand-section')
    <!--===========================
        BRAND END
    ============================-->


    <!--===========================
        QUALITY COURSES START
    ============================-->
    @include('frontend.pages.home.sections.quality-section')
    <!--===========================
        QUALITY COURSES END
    ============================-->


    <!--===========================
        TESTIMONIAL START
    ============================-->
    @include('frontend.pages.home.sections.testimonial-section')
    <!--===========================
        TESTIMONIAL END
    ============================-->


    <!--===========================
        BLOG 4 START
    ============================-->
    @include('frontend.pages.home.sections.blog-4-section')
    <!--===========================
        BLOG 4 END
    ============================-->
@endsection