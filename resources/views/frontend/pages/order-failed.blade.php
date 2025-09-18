{{--  بناء صفحة نجاح عملية الدفع| Build Successfully pay Page --}}
@extends('frontend.layouts.master') {{-- استدعاء قالب الصفحة | Import page teamplate --}}
@section('content')
    {{-- بناء قسم المحتوى | Build page content --}}
    <!--===========================
                BREADCRUMB START
            ============================-->
    <section class="wsus__breadcrumb" style="background: url({{ asset(config('settings.site_breadcrumb')) }});">
        <div class="wsus__breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInUp">
                        <div class="wsus__breadcrumb_text">
                            <h1>Order Failed</h1>
                            <ul>
                                <li><a href="{{ url('/') }}">Home</a></li>
                                <li>Order Failed</li>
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


    <!--=============================
                PAYMENT START
            ==============================-->
    <section class="payment pt_95 xs_pt_75 pb_120 xs_pb_100">
        <div class="container">

            <h1>
                Your order failed to process, please try again later.
            </h1>

        </div>
    </section>
    <!--=============================
                PAYMENT END
            ==============================-->
@endsection
