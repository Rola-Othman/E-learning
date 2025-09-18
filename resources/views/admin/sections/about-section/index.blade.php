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
                        <h3 class="card-title">About</h3>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.about-section.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Image</label>
                                        @if (isset($about?->image))
                                            <x-image-preview style="background-color: black;"
                                                src="{{ asset($about?->image) }}" />
                                        @endif
                                        <input type="file" class="form-control" name="image" id="image">
                                        {{-- في حال تغيير الصورة يحذف القديمة --}}
                                        <input type="hidden" name="old_image" value="{{ $about?->image ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('image')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Rounded Text</label>
                                        <input type="text" class="form-control" name="rounded_text" id="rounded_text"
                                            value="{{ $about?->rounded_text ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('rounded_text')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Learner Count</label>
                                        <input type="text" class="form-control" name="lerner_count" id="lerner_count"
                                            value="{{ $about?->lerner_count ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('lerner_count')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Learner Count Text</label>
                                        <input type="text" class="form-control" name="lerner_count_text"
                                            id="lerner_count_text" value="{{ $about?->lerner_count_text ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('lerner_count_text')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Learner Image</label>
                                        @if (isset($about?->lerner_image))
                                            <x-image-preview style="background-color: black;"
                                                src="{{ asset($about?->lerner_image) }}" />
                                        @endif

                                        <input type="file" class="form-control" name="lerner_image" id="lerner_image">
                                        {{-- في حال تغيير الصورة يحذف القديمة --}}
                                        <input type="hidden" name="old_lerner_image"
                                            value="{{ $about?->lerner_image ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('lerner_image')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">About Title</label>
                                        <input type="text" class="form-control" name="about_title" id="about_title"
                                            value="{{ $about?->title ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('about_title')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">About Description</label>
                                        <textarea class="editor" name="about_description" id="about_description">{!! $about?->description !!}</textarea>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('about_description')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Button Text</label>
                                        <input type="text" class="form-control" name="button_text" id="button_text"
                                            value="{{ $about?->button_text ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('button_text')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Button Url</label>
                                        <input type="text" class="form-control" name="button_url" id="button_url"
                                            value="{{ $about?->button_url ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('button_url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Video Url</label>
                                        <input type="text" class="form-control" name="video_url" id="video_url"
                                            value="{{ $about?->video_url ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('video_url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Video Image</label>
                                        @if (isset($about?->video_image))
                                            <x-image-preview style="background-color: black;"
                                                src="{{ asset($about?->video_image) }}" />
                                        @endif
                                        <input type="file" class="form-control" name="video_image" id="video_image">
                                        {{-- في حال تغيير الصورة يحذف القديمة --}}
                                        <input type="hidden" name="old_video_image"
                                            value="{{ $about?->video_image ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('video_image')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>



                                <div class="mb-3">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="ti ti-device-floppy"></i>
                                        Update about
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
    @push('scripts')
        <script src="{{ asset('admin/assets/js/text-editor.js') }}"></script>
    @endpush
