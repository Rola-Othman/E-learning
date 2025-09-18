{{-- تصميم صفحة تعديل بوابة الدفع --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة  --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Update Payout Gateway</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.payout-gateway.index') }}" class="btn btn-primary">
                                <i class="ti ti-arrow-back-up"></i>
                                Back
                            </a> {{-- الرجوع الى صفحة بوابات الدفع --}}
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.payout-gateway.update', $payout_gateway->id) }}" method="POST">
                            {{-- تعديل بوابة دفع --}}
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">Name</label>
                                <input type="text" class="form-control" name="name" id="name"
                                    placeholder="Enter Payout Gateway Name" value="{{ $payout_gateway->name }}">
                                <x-input-error :messages="$errors->get('name')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div> {{-- حقل لاسم البوابة --}}
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" style="height: 300px" class="form-control">{!! $payout_gateway->description !!}</textarea>
                                <x-input-error :messages="$errors->get('description')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div>{{-- حقل لوصف البوابة --}}
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <select name="status">
                                    <option value="-1">Select Status</option>
                                    <option @selected($payout_gateway->status == 1) value="1">Active</option>
                                    <option @selected($payout_gateway->status == 0) value="0">Inactive</option>
                                </select>
                                <x-input-error :messages="$errors->get('status')" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
                            </div> {{-- حقل لحالة البوابة --}}

                            <div class="mb-3">
                                <button class="btn btn-primary" type="submit">
                                    <i class="ti ti-device-floppy"></i>
                                    Update Payout Gateway
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
        </div>
    @endsection
