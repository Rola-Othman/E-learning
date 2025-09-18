{{-- تصميم صفحة طلبات المدربين --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Update Contact Card</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.contact.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.contact.update', $contact) }}" method="POST" enctype="multipart/form-data">
                            {{-- اضافة لغة جديدة --}}
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Icon</label>
                                @if (isset($contact?->icon))
                                    <x-image-preview src="{{ asset($contact?->icon) }}" />
                                @endif
                                <input type="file" class="form-control" name="icon" id="icon">
                                <x-input-error :messages="$errors->get('icon')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" class="form-control" name="title" id="title"
                                    value="{{ $contact?->title }}">
                                <x-input-error :messages="$errors->get('title')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Line One</label>
                                <input type="text" class="form-control" name="line_one" id="line_one"
                                    value="{{ $contact?->line_one }}">
                                <x-input-error :messages="$errors->get('line_one')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Line Two</label>
                                <input type="text" class="form-control" name="line_two" id="line_two"
                                    value="{{ $contact?->line_two }}">
                                <x-input-error :messages="$errors->get('line_two')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" id="status">
                                    <option value="-1">Select Status</option>
                                    <option @selected($contact?->status == 1) value="1">Active</option>
                                    <option @selected($contact?->status == 0) value="0">Inactive</option>
                                </select>
                                {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                <x-input-error :messages="$errors->get('status')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>

                            <div class="mb-3">
                                <button class="btn btn-primary" type="submit">
                                    <i class="ti ti-device-floppy"></i>
                                    Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
        </div>
    @endsection
