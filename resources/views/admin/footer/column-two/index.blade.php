{{-- تصميم صفحة طلبات المدربين --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Footer Column Two</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.footer-column-two.create') }}" class="btn btn-primary">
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
                                        <th>Name</th>
                                        <th>Url</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($columnTwo as $column)
                                        <tr>
                                            <td>
                                                {{ $column->title }}
                                            </td>
                                            <td>
                                                {{ $column->url }}
                                            </td>
                                            <td>
                                                @if ($column->status == 1)
                                                    <span class="badge bg-lime text-lime-fg">Yes</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.footer-column-two.edit', $column->id) }}"
                                                    class="btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a> {{-- زر تعديل --}}

                                                <a href="{{ route('admin.footer-column-two.destroy', $column->id) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a> {{-- زر الحذف --}}
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="4">No Data Available</td>
                                            {{-- في حال عدم وجود بيانات --}}
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $columnTwo->links() }} {{-- روابط الصفحات --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
