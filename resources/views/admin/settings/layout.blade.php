{{-- صفحة اعدادت الموقع | Design setting page --}}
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
                        <h3 class="card-title">Create Settings</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.course-level.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a> {{-- الرجوع الى صفحة المستويات --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="card">
                            <div class="row g-0">
                               @include('admin.settings.sidebar')
                               @yield('settings-content')
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
@push('scripts')
    <script type="module">
        $(function() {
            $('.select2').select2();
        });
    </script>
@endpush
