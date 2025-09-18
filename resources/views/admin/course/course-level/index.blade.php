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
                        <h3 class="card-title">Course Levels</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-level.create') }}" class="btn btn-primary">
                                <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                <i class="ti ti-plus"></i>
                                Add new
                            </a> {{-- لاضافة مستوى جديدة --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($levels as $level)
                                        <tr>
                                            <td>
                                                {{ $level->name }}
                                            </td>
                                            <td>
                                                {{ $level->slug }}
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.course-level.edit', $level->id) }}"
                                                    class="btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a> {{-- زر تعديل --}}

                                                <a href="{{ route('admin.course-level.destroy', $level->id) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a> {{-- زر الحذف --}}
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="3">No Data Available</td>
                                            {{-- في حال عدم وجود بيانات --}}
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $levels->links() }} {{-- روابط الصفحات --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
