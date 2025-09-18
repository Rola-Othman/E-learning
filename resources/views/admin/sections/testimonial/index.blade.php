{{-- تصميم صفحة  testimonial --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <h1 class="page-title
<div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Testimonials</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.testimonial-section.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus"></i>
                                Add new
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Username</th>
                                        <th>User Title</th>
                                        <th>Rating</th>
                                        <th>Review</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($testimonials as $testimonial)
                                        <tr>
                                            <td>
                                                <img src="{{ asset($testimonial->user_image) }}" width="100"
                                                    alt="">
                                            </td>
                                            <td>
                                                {{ $testimonial->user_name }}
                                            </td>
                                            <td>
                                                {{ $testimonial->user_title }}
                                            </td>
                                            <td>
                                                @for ($i = 1; $i <= $testimonial->rating; $i++)
                                                    <i class="ti ti-star text-yellow"></i>
                                                @endfor
                                            </td>
                                            <td>
                                                {{ $testimonial->review }}
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.testimonial-section.edit', $testimonial->id) }}"
                                                    class="btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a>

                                                <a href="{{ route('admin.testimonial-section.destroy', $testimonial->id) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="3">No Data Available</td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $testimonials->links() }}
                                {{-- روابط الصفحات --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
