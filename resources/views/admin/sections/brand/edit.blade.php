{{-- تصميم صفحة اضافة السكشن بيكم انستكرتور --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Brands</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.brand-section.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a> {{-- زر العودة --}}
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.brand-section.update', $brand_section->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Image</label>
                                        @if (isset($brand_section->image))
                                            <x-image-preview src="{{ asset($brand_section->image) }}" />
                                        @endif
                                        <input type="file" class="form-control" name="image" id="image">
                                        {{-- في حال تغيير الصورة يحذف القديمة --}}
                                        <input type="hidden" name="old_image" value="{{ $brand_section->image ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('image')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Url</label>
                                        <input type="text" class="form-control" name="url" id="url"
                                            value="{{ $brand_section->url ?? '' }}">
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Status</label>
                                        <select name="status" id="status">
                                            <option value="-1">Select Status</option>
                                            <option @selected($brand_section->status == 1) value="1">Active</option>
                                            <option @selected($brand_section->status == 0) value="0">Inactive</option>
                                        </select>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('status')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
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
    {{-- @checked($checked) --}}
