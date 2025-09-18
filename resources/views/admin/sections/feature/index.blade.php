{{-- تصميم صفحة اضافة الفيتشرز --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Feature</h3>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.feature.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Image One</label>
                                        @if (isset($feature?->image_one))
                                            <x-image-preview style="background-color: black;" src="{{ asset($feature?->image_one) }}" />
                                        @endif
                                        <input type="file" class="form-control" name="image_one" value="{{ $feature?->image_one }}" id="image_one">
                                        {{-- في حال تغيير الصورة يحذف القديمة --}}
                                        <input type="hidden" name="old_image_one" value="{{ $feature?->image_one ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('image_one')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title One</label>
                                        <input type="text" class="form-control" name="title_one" id="title_one"
                                            value="{{ $feature?->title_one ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('title_one')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SubTitle One</label>
                                        <input type="text" class="form-control" name="subtitle_one" id="subtitle_one"
                                            value="{{ $feature?->subtitle_one ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('subtitle_one')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <hr>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Image Tow</label>
                                        @if (isset($feature?->image_two))
                                            <x-image-preview style="background-color: black;" src="{{ $feature?->image_two }}" />
                                        @endif
                                        <input type="file" class="form-control" name="image_two" id="image_two">
                                        {{-- في حال تغيير الصورة يحذف القديمة --}}
                                        <input type="hidden" name="image_two" value="{{ $feature?->image_two ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('image_two')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title Tow</label>
                                        <input type="text" value="{{ $feature?->title_two ?? '' }}" class="form-control"
                                            name="title_tow" id="title_tow">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('title_tow')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SubTitle Tow</label>
                                        <input type="text" class="form-control" name="subtitle_two" id="subtitle_two"
                                            value="{{ $feature?->subtitle_two ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('subtitle_two')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <hr>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Image Three</label>
                                        @if (isset($feature?->image_three))
                                            <x-image-preview style="background-color: black;" src="{{ $feature?->image_three ?? '' }}" />
                                        @endif
                                        <input type="file" class="form-control" name="image_three" id="image_three">
                                        {{-- في حال تغيير الصورة يحذف القديمة --}}
                                        <input type="hidden" name="old_image_three" value="{{ $feature?->image_three ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('image_three')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title Three</label>
                                        <input type="text" class="form-control" name="title_three" id="title_three"
                                            value="{{ $feature?->title_three ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('title_three')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">SubTitle Three</label>
                                        <input type="text" class="form-control" name="subtitle_three" id="subtitle_three"
                                            value="{{ $feature?->subtitle_three ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('subtitle_three')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="ti ti-device-floppy"></i>
                                        Update Feature
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
        </div>
    @endsection
