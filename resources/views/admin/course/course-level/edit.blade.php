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
                        <h3 class="card-title">Update Level</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-level.index') }}" class="btn btn-primary">
                                   <i class="ti ti-arrow-back-up"></i>
                               Back 
                            </a> {{-- الرجوع الى صفحة المستويات --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.course-level.update', $course_level->id) }}" method="POST"> {{-- اضافة لغة جديدة --}}
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name"
                                    placeholder="Enter Level Name" value="{{ $course_level->name }}">
                                    <x-input-error :messages="$errors->get('name')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div> {{-- حقل لاسم المستوى --}}

                            <div class="mb-3">
                                <button class="btn btn-primary" type="submit">
                                    <i class="ti ti-device-floppy"></i>
                                    Update Level ({{ $course_level->name }})
                                </button>
                            </div> {{-- حقل لاسم المستوى --}}
                        </form>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
