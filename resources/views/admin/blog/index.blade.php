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
                        <h3 class="card-title">Blogs</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.blogs.create') }}" class="btn btn-primary">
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
                                        <th>image</th>
                                        <th>title</th>
                                        <th>Category</th>
                                        <th>Slug</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($blogs as $blog)
                                        <tr>
                                            <td>
                                                <img src="{{ asset($blog->image) }}" width="50" alt="">
                                            </td>
                                            <td>
                                                {{ $blog->title }}
                                            </td>
                                            <td>
                                                {{ $blog->category->name }}
                                            </td>
                                            <td>
                                                {{ $blog->slug }}
                                            </td>
                                            <td>
                                                @if ($blog->status == 1)
                                                    <span class="badge bg-lime text-lime-fg">Active</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">InActive</span>
                                                @endif
                                            </td>
                                            <td>


                                                <a href="{{ route('admin.blogs.edit', $blog->id) }}"
                                                    class="btn-sm btn-primary text-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a>

                                                <a href="{{ route('admin.blogs.destroy', $blog->id) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a>
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="6">No Data Available</td>

                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $blogs->links() }}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
