{{-- تصميم صفحة اضافة الهيرو --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Hero</h3>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.hero.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Label</label>
                                        <input type="text" class="form-control" name="label" id="label"
                                            value="{{ $hero->label ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('label')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title" id="title"
                                            value="{{ $hero->title ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('title')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">SubTitle</label>
                                        <input type="text" class="form-control" name="subtitle" id="subtitle"
                                            value="{{ $hero->subtitle ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('subtitle')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Button Text</label>
                                        <input type="text" class="form-control" name="button_text" id="button_text"
                                            value="{{ $hero->button_text ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('button_text')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Button Url</label>
                                        <input type="text" class="form-control" name="button_url" id="button_url"
                                            value="{{ $hero->button_url ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('button_url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Video Button Text</label>
                                        <input type="text" class="form-control" name="video_button_text"
                                            id="video_button_text" value="{{ $hero->video_button_text ?? '' }}">
                                        <x-input-error :messages="$errors->get('video_button_text')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Video Button Url</label>
                                        <input type="text" class="form-control" name="video_button_url"
                                            id="video_button_url" value="{{ $hero->video_button_url ?? '' }}">
                                        <x-input-error :messages="$errors->get('video_button_url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Banner Item Title</label>
                                        <input type="text" class="form-control" name="banner_item_title"
                                            id="banner_item_title" value="{{ $hero->banner_item_title ?? '' }}">
                                        <x-input-error :messages="$errors->get('banner_item_title')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Banner Item SubTitle</label>
                                        <input type="text" class="form-control" name="banner_item_subtitle"
                                            id="banner_item_subtitle" value="{{ $hero->banner_item_subtitle ?? '' }}">
                                        <x-input-error :messages="$errors->get('banner_item_subtitle')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Hero Image</label>
                                        @if (isset($hero->image))
                                            <x-image-preview src="{{ asset($hero->image) }}" />
                                        @endif
                                        <input type="file" class="form-control" name="image" id="image">
                                        {{-- في حال تغيير الصورة يحذف القديمة --}}
                                        <input type="hidden" name="old_image" value="{{ $hero->image ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('image')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Round Text</label>
                                        <input type="text" class="form-control" name="round_text" id="round_text"
                                            value="{{ $hero->round_text ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('round_text')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="ti ti-device-floppy"></i>
                                        Update Hero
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
