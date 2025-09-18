{{-- تصميم صفحة طلبات المدربين --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <h1 class="page-title
<div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Create Course</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.courses.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a> {{-- الرجوع الى صفحة الدورات --}}
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="dashboard_add_courses">
                            {{-- بناء التابات | Build Tabs --}}
                            <ul class="nav nav-pills" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link course-tab {{ request('step') == 1 ? 'active' : '' }}"
                                        data-step='1'>Basic Infos</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link course-tab {{ request('step') == 2 ? 'active' : '' }}""
                                        data-step='2'>More Infos</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link course-tab {{ request('step') == 3 ? 'active' : '' }}""
                                        data-step='3'>Course Contents</a>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link course-tab {{ request('step') == 4 ? 'active' : '' }}""
                                        data-step='4'>Finish</a>
                                </li>
                            </ul>
                            @yield('tab_content')
                        </div>

                    </div>
                </div>
            </div>
    </div>
    @push('header_scripts')
        @vite(['resources/js/admin/course.js'])
        @vite(['resources/js/admin/ui-drag.js'])
        @vite(['resources/js/admin/ui-drag-course-chapter.js'])
    @endpush

    @push('scripts')
        <script type="module">
            $('#lfm').filemanager('file', {
                prefix: '/admin/laravel-filemanager'
            });
        </script>
        <script type="module">
            $(function() {
                $('.select2').select2();
            });
        </script>
    @endpush

    {{-- @push('filemanager_laravel')
    <script src="/vendor/laravel-filemanager/js/stand-alone-button.js" defer></script> 
@endpush --}}
@endsection
