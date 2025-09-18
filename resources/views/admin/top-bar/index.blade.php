@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top Bar</h3>
                       
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.top-bar.store') }}" method="POST"> {{-- اضافة لغة جديدة --}}
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="text" class="form-control" name="email" id="email" value="{{ $topBar->email ?? '' }}">
                                        <x-input-error :messages="$errors->get('email')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Phone</label>
                                        <input type="text" class="form-control" name="phone" id="phone" value="{{ $topBar->phone ?? '' }}">
                                        <x-input-error :messages="$errors->get('phone')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                 <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Offer Name</label>
                                        <input type="text" class="form-control" name="offer_name" id="offer_name" value="{{ $topBar->offer_name ?? '' }}">
                                        <x-input-error :messages="$errors->get('offer_name')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Offer Short Description</label>
                                       <input type="text" class="form-control" name="offer_short_description" id="offer_short_description" value="{{ $topBar->offer_short_description ?? '' }}">
                                        <x-input-error :messages="$errors->get('offer_short_description')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                 <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Offer Button Text</label>
                                        <input type="text" class="form-control" name="offer_button_text" id="offer_button_text" value="{{ $topBar->offer_button_text ?? '' }}">
                                        <x-input-error :messages="$errors->get('offer_button_text')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                 <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Offer Button Url</label>
                                        <input type="text" class="form-control" name="offer_button_url" id="offer_button_url" value="{{ $topBar->offer_button_url ?? '' }}">
                                        <x-input-error :messages="$errors->get('offer_button_url')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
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
