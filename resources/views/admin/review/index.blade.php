{{-- تصميم صفحة طلبات المدربين --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Course Reviews</h3>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>User</th>
                                        <th>Rating</th>
                                        <th>Review</th>
                                        <th></th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reviews as $review)
                                        <tr>
                                            <td>
                                                <div>
                                                    {{ $review->course->title }}
                                                </div>
                                                <div class="text-muted">
                                                    {{ $review->course->instructor->name }}
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    {{ $review->user->name }}
                                                </div>
                                                <div class="text-muted">
                                                    {{ $review->user->email }}
                                                </div>
                                            </td>

                                            <td>
                                                {{ $review->rating }}
                                                {{-- @for ($i = 1; $i <= $review->rating; $i++)
                                                    <i class="ti ti-star text-yellow"></i>
                                                @endfor --}}
                                            </td>
                                            <td style="width: 600px;">
                                                {{ $review->review }}
                                            </td>
                                            <td>
                                                @if ($review->status == 1)
                                                    <span class="badge bg-lime text-lime-fg">Approved</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">Pending</span>
                                                @endif
                                            </td>
                                            {{-- <td>
                                                <form action="{{ route('admin.reviwes.update', $review->id) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <select name="status" class='form-control'
                                                        onchange="this.form.submit()">
                                                        <option @selected($review->status==0) value="0">Pending</option>
                                                        <option @selected($review->status==1) value="1">Approved</option>
                                                    </select>
                                                </form>
                                            </td> --}}
                                            <td>
                                                <form class="status-{{ $review->id }}"
                                                    action="{{ route('admin.reviwes.update', $review) }}"
                                                    method="POST">
                                                    @csrf {{-- لغرض الحماية --}}
                                                    @method('PUT') {{-- لتحديد نوع الطلب --}}
                                                    <select class="form-control" name="status" id="status"
                                                        onchange="$('.status-{{ $review->id }}').submit();">
                                                        <option @selected($review->status == 0) value="0">Pending</option>
                                                        <option @selected($review->status == 1) value="1">Approved
                                                        </option>
                                                    </select> {{-- تغيير حالة الطلب --}}
                                                </form>
                                            </td>

                                            <td>
                                                {{-- <a href="{{ route('admin.review.edit', $review->id) }}"
                                                    class="btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a>
--}}
                                                <a href="{{ route('admin.reviwes.destroy', $review->id) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="7">No Data Available</td>
                                            {{-- في حال عدم وجود بيانات --}}
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $reviews->links() }} {{-- روابط الصفحات --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
        </div>
    @endsection
