{{-- تصميم صفحة كورسات المدربين | Desgin courses for instructors --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة | Contents Of Page --}}
    <div class="page-header">
        <h1 class="page-title
<div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Courses</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.courses.create') }}" class="btn btn-primary">
                                <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                <i class="ti ti-plus"></i>
                                Add new
                            </a> {{-- لاضافة كورس جديد | Add new course --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Instructor</th>
                                        <th>status</th>
                                        <th>Aprove</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($courses as $course)
                                        <tr>
                                            <td>
                                                {{ $course->title }}
                                            </td>
                                            <td>
                                                {{ $course->price }}
                                            </td>
                                            <td>
                                                {{ $course->instructor->name }}
                                            </td>
                                            <td>
                                                @if ($course->is_approved == 'pending')
                                                    <span class="badge bg-yellow text-yellow-fg">Pending</span>
                                                @elseif($course->is_approved == 'approved')
                                                    <span class="badge bg-green text-green-fg">Approved</span>
                                                @elseif($course->is_approved == 'rejected')
                                                    <span class="badge bg-danger text-danger-fg">Rejected</span>
                                                @endif
                                            </td>
                                            <td>
                                                <select class="form-control update-approval-status" name="is_approved"
                                                    id="is_approved" data-id="{{ $course->id }}">
                                                    <option @selected($course->is_approved === 'pending') value="pending">Pending
                                                    </option>
                                                    <option @selected($course->is_approved === 'approved') value="approved">Approve
                                                    </option>
                                                    <option @selected($course->is_approved === 'rejected') value="rejected">Reject
                                                    </option>
                                                </select> {{-- تغيير حالة الكورس | change status course --}}
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.courses.edit', ['id'=>$course->id,'step'=>1]) }}"
                                                    class="btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a> {{-- زر تعديل |Edit btn --}}

                                                <a href="{{ route('admin.course-level.destroy', $course->id) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a> {{-- زر الحذف | Delete btn --}}
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="3">No Data Available</td>
                                            {{-- في حال عدم وجود بيانات | If there is no info --}}
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $courses->links() }} {{-- روابط الصفحات | Pages Links --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
    @push('header_scripts')
        @vite(['resources/js/admin/course.js'])
    @endpush
@endsection
