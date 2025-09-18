{{-- تصميم صفحة اضافة السكشن بيكم انستكرتور --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Video</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.video-section.store') }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Background Image</label>
                                        @if (isset($video->background))
                                            <x-image-preview style="background-color: black;"
                                                src="{{ asset($video->background) }}" />
                                        @endif
                                        <input type="file" class="form-control" name="background" id="background">
                                        {{-- في حال تغيير الصورة يحذف القديمة --}}
                                        <input type="hidden" name="old_background"
                                            value="{{ $video->background ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('background')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Video Url</label>
                                        <input type="text" class="form-control" name="video_url" id="video_url"
                                            value="{{ $video->video_url ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('video_url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Description</label>
                                       <textarea name="description" id="description">{{ $video->description ?? '' }}</textarea>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('description')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Button Text</label>
                                        <input type="text" class="form-control" name="button_text" id="button_text"
                                            value="{{ $video->button_text ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('button_text')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Button Url</label>
                                        <input type="text" class="form-control" name="button_url" id="button_url"
                                            value="{{ $video->button_url ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('button_url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="ti ti-device-floppy"></i>
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endsection
