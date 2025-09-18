@extends('frontend.layouts.master')
@section('content')
    <section class="wsus__breadcrumb" style="background: url({{ asset(config('settings.site_breadcrumb')) }});">
        <div class="wsus__breadcrumb_overlay">
            <div class="container">
                <div class="row">
                    <div class="col-12 wow fadeInUp">
                        <div class="wsus__breadcrumb_text">
                            <h1>Instructor Profile</h1>
                            <ul>
                                <li><a href="url('/')">Home</a></li>
                                <li>Instructor Profile</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="wsus__dashboard mt_90 xs_mt_70 pb_120 xs_pb_100">
        <div class="container">
            <div class="row">
                @include('frontend.instructor-dashboard.sidebar') {{-- تضمين السايد بار --}}
                <div class="col-xl-9 col-md-8 wow fadeInRight" style="visibility: visible; animation-name: fadeInRight;">
                    <div class="wsus__dashboard_contant">
                        <table class="table">
                            <thead>
                                <th>Course Name</th>
                                <th>Purchase By</th>
                                <th>Price</th>
                                <th>Commission</th>
                                <th>Earning</th>
                            </thead>
                            <tbody>
                                @forelse ($orderItems as $item)
                                    <tr>
                                        <td>
                                            {{ $item->course->title }}
                                        </td>
                                        <td>
                                            {{ $item->order->customer->name }}
                                        </td>
                                        <td>
                                            {{ $item->price}}
                                            {{-- @if ($item->course->discount > 0)
                                                {{ $item->course->calacPriceDiscount() }}
                                            @else
                                                {{ $item->course->price }}
                                            @endif --}}
                                        </td>

                                        <td>
                                            {{ $item->commission_rate ?? 0 }}%
                                        </td>
                                        <td>
                                            {{ calculateCommission($item->price, $item->commission_rate??0) }} {{ $item->order->currency }}
                                        </td>
                                    </tr>
                                @empty
                                    <p>No Data Found</p>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
