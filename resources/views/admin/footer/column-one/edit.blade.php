{{-- تصميم صفحة الفئات --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Update Footer Column One</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.footer-column-one.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.footer-column-one.update', $footer_column_one->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-12">
                                    <x-input-block value="{{ $footer_column_one->title }}" name="title" placeholder="" />
                                </div>
                                <div class="col-md-12">
                                    <x-input-block value="{{ $footer_column_one->url }}" name="url" />
                                </div>
                                <div class="col-md-3">
                                    <x-input-toggle-block :checked='$footer_column_one->status == 1' name="status" label="Status" />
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
