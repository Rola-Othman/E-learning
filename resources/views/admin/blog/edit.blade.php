{{-- تصميم صفحة الفئات --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <h1 class="page-title
<div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Update Blog</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.blogs.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.blogs.update', $blog->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">

                                <div class="col-md-12">
                                    @isset($blog->image)
                                        <x-image-preview src="{{ asset($blog->image) }}" />
                                    @endisset
                                    <x-input-file-block name='image' label="Image" />
                                    <input type="hidden" name="old_image" value="{{ $blog?->image }}">
                                </div>
                                <div class="col-md-12">
                                    <x-input-block name="title" placeholder="Enter Blog title"
                                        value="{{ $blog?->title }}" />
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="category">Category</label>
                                        <select class="mt-2 form-control" name="category" id="category">
                                            <option value="-1">Select Bolg Category</option>
                                            @foreach ($categories as $category)
                                                <option @selected($blog?->blog_category_id === $category->id) value="{{ $category->id }}">
                                                    {{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                        <x-input-error :messages="$errors->get('category')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <div class="form-group">
                                        <label class="mb-2" for="description">Description</label>
                                        <textarea name="description" id="description" class="editor">{!! $blog?->description !!}</textarea>
                                        <x-input-error :messages="$errors->get('description')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-3 mt-3">
                                    <x-input-toggle-block name="status" label="Status" :checked="$blog?->status == 1" />
                                </div>
                            </div>
                    </div>

                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">
                            <i class="ti ti-device-floppy"></i>
                            Update
                        </button> {{-- زر تنفيذ الطلب --}}
                    </div>
                    </form>
                </div>
            </div>
    </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('admin/assets/js/text-editor.js') }}"></script>
@endpush
