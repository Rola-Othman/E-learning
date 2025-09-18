{{-- تصميم صفحة طلبات المدربين --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Certificate Content</h3>
                            </div>

                            <div class="card-body">
                                <div class="alert alert-primary">
                                    <div class="alert-heading">
                                        Default Variables
                                        <p>[student_name],[course_name][date][platform_name][instructor_name]</p>
                                    </div>

                                </div>
                                <form action="{{ route('admin.certificate-builder.update') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group mt-3">
                                        <label class="form-label" for="title">Certificate Title</label>
                                        <input type="text" name="title" id="title"
                                            value="{{ $certificate?->title }}" class="form-control"
                                            placeholder="Enter Certificate Title">
                                        <x-input-error :messages="$errors->get('title')" class='mt-2' />
                                    </div>
                                    <div class="form-group mt-3">
                                        <label class="form-label" for="subtitle">Certificate Subtitle</label>
                                        <input type="text" name="subtitle" id="subtitle"
                                            value="{{ $certificate?->sub_title }}" class="form-control"
                                            placeholder="Enter Certificate Subtitle">
                                        <x-input-error :messages="$errors->get('subtitle')" class='mt-2' />
                                    </div>
                                    <div class="form-group mt-3">
                                        <label class="form-label" for="description">Certificate Description</label>
                                        <textarea name="description" id="description" class="form-control" placeholder="Enter Certificate Description">{{ $certificate?->description }}</textarea>
                                        <x-input-error :messages="$errors->get('description')" class='mt-2' />
                                    </div>

                                    <div class="form-group mt-3">
                                        @if ($certificate?->background)
                                            <x-image-preview src="{{ asset($certificate?->background) }}" />
                                        @endif
                                        <label class="form-label" for="background">Certificate Background</label>
                                        <input type="file" name="background" id="background" class="form-control">
                                        <x-input-error :messages="$errors->get('background')" class='mt-2' />
                                    </div>

                                    <div class="form-group mt-3">
                                        @if ($certificate?->signature)
                                            <x-image-preview src="{{ asset($certificate?->signature) }}" />
                                        @endif
                                        <label class="form-label" for="signature">Certificate Signature</label>
                                        <input type="file" name="signature" id="signature" class="form-control">
                                        <x-input-error :messages="$errors->get('signature')" class='mt-2' />
                                    </div>

                                    <div class="form-group mt-3">
                                        <button type="submit" class="btn btn-primary">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h3 class="card-title">Certificate Builder</h3>
                            </div>

                            <div class="card-body">
                                <div class="certificate-body"
                                    style="background-image: url({{ asset($certificate?->background) }}); ">
                                    <div id="title" class="title draggable-element">{{ $certificate?->title }}</div>
                                    <div id="subtitle" class="subtitle draggable-element">{{ $certificate?->sub_title }}
                                    </div>
                                    <div id="description" class="description draggable-element">
                                        {{ $certificate?->description }}</div>
                                    <div id="signature" class="signature draggable-element">
                                        <img src="{{ asset($certificate?->signature) }}" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @push('scripts')
        <script src="{{ asset('admin/assets/js/draggable-element.js') }}"></script>
    @endpush
    @push('styles')
        <style>
            @foreach ($certificateItem as $item)
                #{{ $item->element_id }} {
                    left: {{ $item->x_position }}px;
                    top: {{ $item->y_position }}px;
                }
            @endforeach
        </style>
    @endpush
