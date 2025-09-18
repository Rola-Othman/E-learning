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
                        <h3 class="card-title">Create Custom Page</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.custom-page.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.custom-page.store') }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-12">
                                    <x-input-block name="title" placeholder="" />
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="description">Description</label>
                                        <textarea name="description" id="description" class="editor"></textarea>
                                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                                    </div>
                                </div>

                                <div class="col-md-12 mt-3">
                                    <x-input-block name="seo_title" />
                                </div>

                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label class="mb-2" for="seo_description">Seo Description</label>
                                        <textarea name="seo_description" id="seo_description" class="form-control"></textarea>
                                        <x-input-error :messages="$errors->get('seo_description')" class="mt-2" />

                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <x-input-toggle-block name="show_at_nav" label="Show At Nav" />
                                </div>

                                <div class="col-md-3">
                                    <x-input-toggle-block name="status" label="Status" />
                                </div>
                            </div>
                    </div>

                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit">
                            <i class="ti ti-device-floppy"></i>
                            Create
                        </button> {{-- زر تنفيذ الطلب --}}
                    </div>
                    </form>
                </div>
            </div>
    </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ asset('admin/assets/js/text-editor.js') }}"></script>
@endpush
