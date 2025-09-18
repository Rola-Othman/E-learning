@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  | Import main Teamplate --}}

@section('content')
    {{-- محتوى الصفحة  | Contents Of Page --}}

    <div class="page-header">
        <h1 class="page-title
<div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Update Sub Category</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-sub-categories.index', $course_category) }}"
                                class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a> {{-- الرجوع الى صفحة الفئات | Back to sub cateory page --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <form
                            action="{{ route('admin.course-sub-categories.update', [
                                'course_category' => $course_category->id,
                                'course_sub_category' => $course_sub_category->id,
                            ]) }}"
                            method="POST" enctype="multipart/form-data"> {{-- اضافة فئة جديدة | Add new category --}}
                            @csrf
                            @method('PUT')
                            <div class="row">
                                {{-- استدعاء كومبونت ، الصورة القديمة | Call Component, old image --}}
                                @if ($course_sub_category->image)
                                    {{-- التحقق من وجود صورة | check if is there an image? --}}
                                    <x-image-preview src="{{ asset($course_sub_category->image) }}" />
                                @endif

                                <div class="col-md-12">
                                    <x-input-file-block name="image" placeholder="Enter Category Name" />
                                    {{-- استدعاء كومبونت ، الصورة | Call Component, image--}}
                                </div>
                                {{-- <div class="col-md-6">
                                    <x-input-block name="icon" :value="$course_sub_category->icon" placeholder="Enter icon class name">
                                        <x-slot name="hint">
                                            <small class="hint">
                                                you can get icon classes from here: <a target="_blank"
                                                    href="https://tabler.io/icons">https://tabler.io/icons</a>
                                            </small>
                                        </x-slot>
                                    </x-input-block>
                                </div> --}}


                                <div class="col-md-12">
                                    <x-input-block name="name" :value="$course_sub_category->name" placeholder="Enter category name" />
                                    {{-- استدعاء كومبونت ، اسم الفئة | Call Component, category name--}}
                                </div>
                                {{-- <div class="col-md-3">
                                    <x-input-toggle-block name="show_at_trending" :checked="$course_sub_category->show_at_trending == 1"
                                        label="Show at trending" />
                                </div> --}}                                     {{-- استدعاء كومبونت ، show_at_trending | Call Component, show at trending --}}

                                <div class="col-md-3">
                                    <x-input-toggle-block name="status" :checked="$course_sub_category->status == 1" label="Status" />
                                    {{-- استدعاء كومبونت ، status | Call Component,status --}}
                                </div>
                            </div>
                    </div>

                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">
                            <i class="ti ti-device-floppy"></i>
                            Update Sub Category
                        </button> {{-- زر تنفيذ الطلب | Execute order--}}
                    </div>
                    </form>
                </div>
            </div>
    </div>
    </div>
@endsection
