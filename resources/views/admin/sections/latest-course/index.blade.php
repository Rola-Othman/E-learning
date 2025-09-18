{{-- تصميم صفحة اضافة الدورات الاخيرة --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                {{-- <div class="col-12"> --}}
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Latest Courses Categories</h3>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.latest-courses-section.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">


                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category One</label>
                                        <select name='category_one' class="select2">
                                            <option value=""> Please Select </option>
                                            @foreach ($categories as $category)
                                                @if ($category->subCategories->isNotEmpty())
                                                    <optgroup label="{{ $category->name }}">
                                                        @foreach ($category->subCategories as $subCategory)
                                                            <option @selected($latestCourseSection?->category_one ==$subCategory->id) value="{{ $subCategory->id }}">
                                                                {{ $subCategory->name }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            @endforeach
                                        </select>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('category_one')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category Two</label>
                                        <select name='category_two' class="select2">
                                            <option value=""> Please Select </option>
                                            @foreach ($categories as $category)
                                                @if ($category->subCategories->isNotEmpty())
                                                    <optgroup label="{{ $category->name }}">
                                                        @foreach ($category->subCategories as $subCategory)
                                                            <option @selected($latestCourseSection?->category_two ==$subCategory->id) value="{{ $subCategory->id }}">
                                                                {{ $subCategory->name }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            @endforeach
                                        </select>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('category_two')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category Three</label>
                                        <select name='category_three' class="select2">
                                            <option value=""> Please Select </option>
                                            @foreach ($categories as $category)
                                                @if ($category->subCategories->isNotEmpty())
                                                    <optgroup label="{{ $category->name }}">
                                                        @foreach ($category->subCategories as $subCategory)
                                                            <option @selected($latestCourseSection?->category_three ==$subCategory->id) value="{{ $subCategory->id }}">
                                                                {{ $subCategory->name }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            @endforeach
                                        </select>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('category_three')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category Four</label>
                                        <select name='category_four' class="select2">
                                            <option value=""> Please Select </option>
                                            @foreach ($categories as $category)
                                                @if ($category->subCategories->isNotEmpty())
                                                    <optgroup label="{{ $category->name }}">
                                                        @foreach ($category->subCategories as $subCategory)
                                                            <option @selected($latestCourseSection?->category_four ==$subCategory->id) value="{{ $subCategory->id }}">
                                                                {{ $subCategory->name }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            @endforeach
                                        </select>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('category_four')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Category Five</label>
                                        <select name='category_five' class="select2">
                                            <option value=""> Please Select </option>
                                            @foreach ($categories as $category)
                                                @if ($category->subCategories->isNotEmpty())
                                                    <optgroup label="{{ $category->name }}">
                                                        @foreach ($category->subCategories as $subCategory)
                                                            <option @selected($latestCourseSection?->category_five ==$subCategory->id) value="{{ $subCategory->id }}">
                                                                {{ $subCategory->name }}</option>
                                                        @endforeach
                                                    </optgroup>
                                                @endif
                                            @endforeach
                                        </select>
                                        {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                        <x-input-error :messages="$errors->get('category_five')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                                    </div>
                                </div>


                                <div class="mb-3">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="ti ti-device-floppy"></i>
                                        Update
                                    </button>
                                </div>
                            </div>
                        </form>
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
