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
                        <h3 class="card-title">Blog Categories</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.blog-categories.create') }}" class="btn btn-primary">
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
                                        <th>Slug</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($blogCategories as $blogCategory)
                                        <tr>
                                            <td>
                                                {{ $blogCategory->name }}
                                            </td>
                                              <td>
                                                {{ $blogCategory->slug }}
                                            </td>
                                            <td>
                                                @if ($blogCategory->status == 1)
                                                    <span class="badge bg-lime text-lime-fg">Active</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">InActive</span>
                                                @endif
                                            </td>
                                            <td>


                                                <a href="{{ route('admin.blog-categories.edit', $blogCategory->id) }}"
                                                    class="btn-sm btn-primary text-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a>

                                                <a href="{{ route('admin.blog-categories.destroy', $blogCategory->id) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="4">No Data Available</td>

                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $blogCategories->links() }} 
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
