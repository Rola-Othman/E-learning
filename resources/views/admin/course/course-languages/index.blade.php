{{-- تصميم صفحة طلبات المدربين --}}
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
                        <h3 class="card-title">Course Languages</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-language.create') }}" class="btn btn-primary">
                                <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                <i class="ti ti-plus"></i>
                                Add new
                            </a> {{-- لاضافة لغة جديدة --}}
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
                                    @forelse($languages as $language)
                                        <tr>
                                            <td>
                                                {{ $language->name }}
                                            </td>
                                            <td>
                                                {{ $language->slug }}
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.course-language.edit', $language->id) }}"
                                                    class="btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a> {{-- زر تعديل --}}

                                                <a href="{{ route('admin.course-language.destroy', $language->id) }}" class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a> {{-- زر الحذف --}}
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="3">No Data Available</td> {{-- في حال عدم وجود بيانات --}}
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                             <div class="mt-4">
                                {{ $languages->links() }} {{-- روابط الصفحات --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
    
@endsection
