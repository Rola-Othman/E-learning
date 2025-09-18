{{-- تصميم صفحة  اللغات --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <h1 class="page-title
<div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Update Languages</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-language.index') }}" class="btn btn-primary">
                              <i class="ti ti-arrow-back-up"></i>
                               Back 
                            </a> {{-- الرجوع الى صفحة اللغات --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.course-language.update', $course_language->id) }}" method="POST"> {{-- اضافة لغة جديدة --}}
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name"
                                    placeholder="Enter Language Name" value="{{ $course_language->name }}">
                                    <x-input-error :messages="$errors->get('name')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div> {{-- حقل لاسم اللغة --}}

                            <div class="mb-3">
                                <button class="btn btn-primary" type="submit">
                                    <i class="ti ti-device-floppy"></i>
                                    Update language ({{ $course_language->name }})
                                </button>
                            </div> {{-- حقل لاسم اللغة --}}
                        </form>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
