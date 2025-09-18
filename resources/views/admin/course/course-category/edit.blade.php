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
                        <h3 class="card-title">Update Category</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-categories.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a> {{-- الرجوع الى صفحة الفئات --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.course-categories.update', $course_category->id) }}" method="POST"
                            enctype="multipart/form-data"> {{-- اضافة فئة جديدة --}}
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <x-image-preview src="{{ asset($course_category->image) }}" />

                                {{-- استدعاء كومبونت ، الصورة القديمة --}}
                                <div class="col-md-12">
                                    <x-input-file-block name="image" placeholder="Enter Category Name" />
                                    {{-- استدعاء كومبونت ، الصورة --}}
                                </div>
                                {{-- <div class="col-md-6">
                                    <x-input-block name="icon" :value="$course_category->icon" placeholder="Enter icon class name">
                                        <x-slot name="hint">
                                            <small class="hint">
                                                you can get icon classes from here: <a target="_blank"
                                                    href="https://tabler.io/icons">https://tabler.io/icons</a>
                                            </small>
                                        </x-slot>
                                    </x-input-block>
                                </div> --}}


                                <div class="col-md-12">
                                    <x-input-block name="name" :value="$course_category->name" placeholder="Enter category name" />
                                    {{-- استدعاء كومبونت ، اسم الفئة --}}
                                </div>
                                <div class="col-md-3">
                                    <x-input-toggle-block name="show_at_trending" :checked="$course_category->show_at_trending == 1"
                                        label="Show at trending" />
                                    {{-- استدعاء كومبونت ، show_at_trending --}}
                                </div>
                                <div class="col-md-3">
                                    <x-input-toggle-block name="status" :checked="$course_category->status == 1" label="Status" />
                                    {{-- استدعاء كومبونت ، status --}}
                                </div>
                            </div>
                    </div>

                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">
                            <i class="ti ti-device-floppy"></i>
                            Update Category
                        </button> {{-- زر تنفيذ الطلب --}}
                    </div>
                    </form>
                </div>
            </div>
    </div>
    </div>
@endsection
