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
                        <h3 class="card-title">Create Category</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-sub-categories.index',$course_category) }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a> {{-- الرجوع الى صفحة الفئات --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.course-sub-categories.store', $course_category->id) }}" method="POST"
                            enctype="multipart/form-data"> {{-- اضافة فئة جديدة --}}
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <x-input-file-block name="image" placeholder="Enter Category Name" />
                                    {{-- استدعاء كومبونت ، الصورة --}}
                                </div>
                                {{-- <div class="col-md-6">
                                    <x-input-block name="icon" placeholder="Enter icon class name">
                                        <x-slot name="hint">
                                            <small class="hint">
                                                you can get icon classes from here: <a target="_blank"
                                                    href="https://tabler.io/icons">https://tabler.io/icons</a>
                                            </small>
                                        </x-slot>
                                    </x-input-block>
                                </div> --}}
                                <div class="col-md-12">
                                    <x-input-block name="name" placeholder="Enter category name" />
                                    {{-- استدعاء كومبونت ، اسم الفئة --}}
                                </div>
                                {{-- <div class="col-md-3">
                                    <x-input-toggle-block name="show_at_trending" label="Show at trending" />
                                    
                                </div> --}}                                    {{-- استدعاء كومبونت ، show_at_trending | Call Component, show at trending --}}

                                <div class="col-md-3">
                                    <x-input-toggle-block name="status" label="Status" />
                                    {{-- استدعاء كومبونت ، status --}}
                                </div>
                            </div>
                    </div>

                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">
                            <i class="ti ti-device-floppy"></i>
                            Create Category
                        </button> {{-- زر تنفيذ الطلب --}}
                    </div>
                    </form>
                </div>
            </div>
    </div>
    </div>
@endsection
