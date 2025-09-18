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
                        <h3 class="card-title">Update Social Link</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.social-link.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.social-link.update', $socialLink->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <x-image-preview src="{{ asset($socialLink->icon) }}"></x-image-preview>
                                    <x-input-file-block name="icon" />
                                    <input type="hidden" name="old_icon" value="{{ $socialLink->icon }}">
                                </div>
                                <div class="col-md-12">
                                    <x-input-block name="url" placeholder="Enter Social Url"
                                        value="{{ $socialLink->url }}" />
                                </div>
                                <div class="col-md-3">
                                    <x-input-toggle-block :checked='$socialLink->status == 1' name="status" label="Status" />
                                </div>
                            </div>
                    </div>

                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">
                            <i class="ti ti-device-floppy"></i>
                            Update
                        </button> {{-- زر تنفيذ الطلب --}}
                    </div>
                    </form>
                </div>
            </div>
    </div>
    </div>
@endsection
