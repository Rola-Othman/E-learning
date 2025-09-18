{{-- تصميم صفحة  الفئات | Design sub category --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  | Import main Teamplate --}}

@section('content')
    {{-- محتوى الصفحة  | Contents Of Page --}}
    <div class="page-header">
        <h1 class="page-title
<div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Course Sub Categories of ({{ $course_category->name }})</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-categories.index') }}" class="btn btn-dark">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a> {{-- الرجوع الى صفحة الفئات | Back to sub cateory page --}}

                            <a href="{{ route('admin.course-sub-categories.create', $course_category->id) }}"
                                class="btn btn-primary">
                                <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                <i class="ti ti-plus"></i>
                                Add new
                            </a> {{-- لاضافة فئة جديدة | Add new Sub category --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>image</th>
                                        <th>Name</th>
                                        {{-- <th>Is it trending?</th> --}}
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($subCategories as $category)
                                        <tr>
                                            <td>
                                                <img src="{{ asset($category->image) }}" alt="">
                                            </td>
                                            <td>
                                                {{ $category->name }}
                                            </td>
                                            {{-- <td>
                                                @if ($category->show_at_trending == 1)
                                                    <span class="badge bg-lime text-lime-fg">Yes</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">No</span>
                                                @endif
                                            </td> --}}
                                            <td>
                                                @if ($category->status == 1)
                                                    <span class="badge bg-lime text-lime-fg">Yes</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.course-sub-categories.edit', [
                                                    'course_category' => $course_category->id,
                                                    'course_sub_category' => $category->id,
                                                ]) }}"
                                                    class="btn-sm btn-primary text-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a> {{--  زر تعديل | Update btn --}}

                                                <a href="{{ route('admin.course-sub-categories.destroy', [
                                                    'course_category' => $course_category->id,
                                                    'course_sub_category' => $category->id,
                                                ]) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a> {{-- زر الحذف | Delete btn --}}
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="5">No Data Available</td>
                                            {{-- في حال عدم وجود بيانات | if there no data --}}
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
