{{-- تصميم صفحة الطلبات | Design orders page --}}
@extends('admin.layouts.master') {{-- استدعاء قالب الصفحة | Import page teamplate --}}

@section('content')
    {{-- محتوى الصفحة --}}
    <div class="page-header">
        <h1 class="page-title
<div class="page-body">
            <div class="container-xl">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Orders</h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Buyer Name</th>
                                        <th>Amout</th>
                                        <th>Paid Amout</th>
                                        <th>Currency</th>
                                        <th>status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($orders as $order)
                                        <tr>
                                            <td>
                                                {{ $loop->iteration }}
                                            </td>
                                            <td>
                                               <div>
                                                 {{ $order->customer->name }}
                                               </div>
                                                <small>
                                                    {{ $order->customer->email }}
                                                </small>
                                            </td>
                                            <td>
                                                {{ $order->total_amount }}
                                            </td>
                                            <td>
                                                {{ $order->paid_amount }}
                                            </td>
                                            <td>
                                                {{ $order->currency }}
                                            </td>
                                             <td>
                                                @if($order->status == 'pending')
                                                <span class="badge bg-yellow text-yellow-fg">{{ $order->status }}</span>
                                                @else
                                                <span class="badge bg-green text-green-fg">{{ $order->status }}</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.orders.show', $order->id) }}"
                                                    class="btn-sm btn-primary">
                                                    <i class="ti ti-eye"></i>
                                                </a> {{-- زر لعرض البيانات | To Show data --}}
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="7">No Data Available</td>
                                            {{-- في حال عدم وجود بيانات --}}
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{ $orders->links() }} {{-- روابط الصفحات --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
