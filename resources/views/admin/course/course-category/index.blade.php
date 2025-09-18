{{-- تصميم صفحة  الفئات --}}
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
                        <h3 class="card-title">Course Categories</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-categories.create') }}" class="btn btn-primary">
                                <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                <i class="ti ti-plus"></i>
                                Add new
                            </a> {{-- لاضافة فئة جديدة --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>image</th>
                                        <th>Name</th>
                                        <th>Is it trending?</th>
                                        <th>Status</th>
                                        <th>Count of subs</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($categories as $category)
                                        <tr>
                                            <td>
                                                <img src="{{ asset($category->image) }}" alt="">
                                            </td>
                                            <td>
                                                {{ $category->name }}
                                            </td>
                                            <td>
                                                @if ($category->show_at_trending == 1)
                                                    <span class="badge bg-lime text-lime-fg">Yes</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($category->status == 1)
                                                    <span class="badge bg-lime text-lime-fg">Yes</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                {{ $category->countOfSubsByParentId($category->id) }}
                                            </td>
                                            <td>

                                                <a href="{{ route('admin.course-sub-categories.index', $category->id) }}"
                                                    class="btn-sm btn-primary text-warning">
                                                    <i class="ti ti-list"></i>
                                                </a> {{--  زر اضافة الفئة الفرعية  --}}

                                                <a href="{{ route('admin.course-categories.edit', $category->id) }}"
                                                    class="btn-sm btn-primary text-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a> {{--  زر تعديل  --}}

                                                <a href="{{ route('admin.course-categories.destroy', $category->id) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a> {{-- زر الحذف --}}
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="6">No Data Available</td>
                                            {{-- في حال عدم وجود بيانات  --}}
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $categories->links() }} {{-- روابط الصفحات --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
