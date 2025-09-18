{{-- تصميم صفحة طلبات المدربين --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Create Level</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.contact-setting.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.contact-setting.store') }}" method="POST"
                            enctype="multipart/form-data"> {{-- اضافة لغة جديدة --}}
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">Image</label>
                                @if (isset($contact_setting?->image))
                                    <x-image-preview src="{{ asset($contact_setting?->image) }}" />
                                @endif
                                <input type="file" class="form-control" name="image" id="image">
                                <input type="hidden" name="old_image" value="{{ $contact_setting?->image }}">
                                <x-input-error :messages="$errors->get('image')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Map Url</label>
                                <input type="text" class="form-control" name="map_url" id="map_url"
                                    value="{{ $contact_setting?->map_url }}">
                                <x-input-error :messages="$errors->get('map_url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>

                            <div class="mb-3">
                                <button class="btn btn-primary" type="submit">
                                    <i class="ti ti-device-floppy"></i>
                                    Create
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
        </div>
    @endsection
