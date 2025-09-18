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
                        <h3 class="card-title">Contact Cards</h3>
                        <div class="card-actions">
                            <a href="{{ route('admin.contact.create') }}" class="btn btn-primary">
                                <!-- Download SVG icon from http://tabler-icons.io/i/plus -->
                                <i class="ti ti-plus"></i>
                                Add new
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead>
                                    <tr>
                                        <th>Icon</th>
                                        <th>Title</th>
                                        <th>line one</th>
                                        <th>line two</th>
                                        <th>status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($contactCards as $card)
                                        <tr>
                                            <td>
                                               <img src="{{ $card->icon }}" width="50" alt="">
                                            </td>
                                            <td>
                                                {{ $card->title }}
                                            </td>
                                             <td>
                                                {{ $card->line_one }}
                                            </td>
                                             <td>
                                                {{ $card->line_two }}
                                            </td>
                                          <td>
                                                @if($card->status == 1)
                                                    <span class="badge bg-lime text-lime-fg">Active</span>
                                                @else
                                                    <span class="badge bg-red text-red-fg">Inactive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.contact.edit', $card->id) }}"
                                                    class="btn-sm btn-primary">
                                                    <i class="ti ti-edit"></i>
                                                </a>

                                                <a href="{{ route('admin.contact.destroy', $card->id) }}"
                                                    class="text-red delete-item">
                                                    <i class="ti ti-trash"></i>
                                                </a> 
                                            </td>
                                        </tr>

                                    @empty
                                        <tr>
                                            <td class="text-center" colspan="6">No Data Available</td>
                                           
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                            <div class="mt-4">
                                {{-- {{ $levels->links() }}  --}}
                                {{-- روابط الصفحات --}}
                            </div>
                        </div>
                    </div>
                </div>
                {{-- </div> --}}
            </div>
    </div>
@endsection
