{{-- تصميم صفحة طلبات المدربين --}}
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
                        <h3 class="card-title">Withdraw Requests</h3>

                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Instructor</th>
                                        <th>Payout Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($withdraws as $withdraw)
                                        <tr>
                                            <td>
                                                {{ $withdraw->instructor->name }}
                                            </td>
                                            <td>
                                                {{ config('settings.currency_icon') }} {{ $withdraw->amount }}
                                            </td>
                                            <td>
                                                @if ($withdraw->status === 'pending')
                                                    <span class="badge bg-yellow text-yellow-fg">Pending</span>
                                                @elseif ($withdraw->status === 'rejected')
                                                    <span class="badge bg-red text-red-fg">Rejecte</span>
                                                @elseif ($withdraw->status === 'approved')
                                                    <span class="badge bg-green text-green-fg">Approved</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.withdraw-request.show', $withdraw->id) }}"
                                                    class="btn-sm btn-primary">
                                                    <i class="ti ti-eye"></i>
                                                </a> {{-- زر تعديل --}}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="4">No Data Available</td>
                                            {{-- في حال عدم وجود بيانات --}}
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $withdraws->links() }}
                                {{-- روابط الصفحات --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
