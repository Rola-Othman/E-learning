{{-- تصميم صفحة Testimonials --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Create Testimonial</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.testimonial-section.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.testimonial-section.store') }}" method="POST" enctype="multipart/form-data"> {{-- اضافة لغة جديدة --}}
                            @csrf
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <label class="form-label">Image</label>
                                    <input type="file" class="form-control" name="user_image" id="user_image">
                                    {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    <x-input-error :messages="$errors->get('user_image')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Rating</label>
                                <select name="rating" id="rating">
                                    <option value="-1">Select Rating</option>
                                    <option value="5">5</option>
                                    <option value="4">4</option>
                                    <option value="3">3</option>
                                    <option value="2">2</option>
                                    <option value="1">1</option>
                                </select>
                                <x-input-error :messages="$errors->get('rating')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Review</label>
                                <textarea class="form-control" name="review" id="review" placeholder="Enter review"></textarea>
                                <x-input-error :messages="$errors->get('review')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="user_name" id="user_name"
                                    placeholder="Enter Username">
                                <x-input-error :messages="$errors->get('user_name')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>

                            <div class="mb-3">
                                <label class="form-label">User Title</label>
                                <input type="text" class="form-control" name="user_title" id="user_title"
                                    placeholder="Enter Username">
                                <x-input-error :messages="$errors->get('user_title')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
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
            </div>
        </div>
    @endsection
