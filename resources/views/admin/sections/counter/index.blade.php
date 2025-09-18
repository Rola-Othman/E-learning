{{-- تصميم صفحة طلبات المدربين --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Update Counter</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.counter-section.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a> {{-- الرجوع الى صفحة المستويات --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.counter-section.store') }}" method="POST"> {{-- اضافة لغة جديدة --}}
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Counter One</label>
                                        <input type="text" class="form-control" name="counter_one" id="counter_one"
                                            placeholder="" value="{{ $counter->counter_one ?? '' }}">
                                        <x-input-error :messages="$errors->get('counter_one')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title One</label>
                                        <input type="text" class="form-control" name="title_one" id="title_one"
                                            placeholder="" value="{{ $counter->title_one ?? '' }}">
                                        <x-input-error :messages="$errors->get('title_one')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Counter Two</label>
                                        <input type="text" class="form-control" name="counter_two" id="counter_two"
                                            placeholder="" value="{{ $counter->counter_two ?? '' }}">
                                        <x-input-error :messages="$errors->get('counter_two')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title Two</label>
                                        <input type="text" class="form-control" name="title_two" id="title_two"
                                            placeholder="" value="{{ $counter->title_two ?? '' }}">
                                        <x-input-error :messages="$errors->get('title_two')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>


                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Counter Three</label>
                                        <input type="text" class="form-control" name="counter_three" id="counter_three"
                                            placeholder="" value="{{ $counter->counter_three ?? '' }}">
                                        <x-input-error :messages="$errors->get('counter_three')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title Three</label>
                                        <input type="text" class="form-control" name="title_three" id="title_three"
                                            placeholder="" value="{{ $counter->title_three ?? '' }}">
                                        <x-input-error :messages="$errors->get('title_three')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Counter Four</label>
                                        <input type="text" class="form-control" name="counter_four" id="counter_four"
                                            placeholder="" value="{{ $counter->counter_four ?? '' }}">
                                        <x-input-error :messages="$errors->get('counter_four')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Title Four</label>
                                        <input type="text" class="form-control" name="title_four" id="title_four"
                                            placeholder="" value="{{ $counter->title_four ?? '' }}">
                                        <x-input-error :messages="$errors->get('title_four')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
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
