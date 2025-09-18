 @extends('admin.settings.layout') {{-- استدعاء قالب الصفحة --}}

 @section('settings-content')
     <div class="col-12 col-md-9 d-flex flex-column">
         <div class="card-body">
             <h2 class="mb-4">My Account</h2>

             <h3 class="card-title mt-4">Business Profile</h3>
             <form action="{{ route('admin.general-setting.update') }}" method="POST">
                 @csrf
                 <div class="row g-3">
                     <div class="col-md-12">
                         <div class="form-label">Site Name</div>
                         <input type="text" class="form-control" name="site_name" value="{{ config('settings.site_name') }}">
                         <x-input-error :messages="$errors->get('site_name')" class='mt-2' />
                     </div>
                     <div class="col-md-6">
                         <div class="form-label">Phone No</div>
                         <input type="text" class="form-control" name="phone" value="{{ config('settings.phone') }}">
                         <x-input-error :messages="$errors->get('phone')" class='mt-2' />

                     </div>
                     {{-- <div class="col-md-6">
                         <div class="form-label">Email</div>
                         <input type="text" class="form-control" name="email" value="">
                         <x-input-error :messages="$errors->get('email')" class='mt-2' />

                     </div> --}}
                     <div class="col-md-6">
                         <div class="form-label">Location</div>
                         <input type="text" class="form-control" name="location" value="{{ config('settings.location') }}">
                         <x-input-error :messages="$errors->get('location')" class='mt-2' />

                     </div>
                     <div class="col-md-6">
                         <div class="form-label">Site Default Currency</div>
                         <select name="default_currency" class="form-control select2">
                             <option value="">Select Default Currency</option>
                             @foreach (config('gateway_currencies.all_currencies') as $key => $value)
                                 <option @selected(config('settings.default_currency') === $value) value="{{ $value }}">
                                     {{ $value }}
                                 </option>
                             @endforeach
                             <x-input-error :messages="$errors->get('default_currency')" class='mt-2' />
                         </select>
                     </div>
                     <div class="col-md-6">
                         <div class="form-label">Currency Icon</div>
                         <input type="text" class="form-control" name="currency_icon" value="{{ config('settings.currency_icon') }}">
                         <x-input-error :messages="$errors->get('currency_icon')" class='mt-2' />
                     </div>
                 </div>
                 <div class="card-footer bg-transparent mt-auto">
                     <div class="btn-list justify-content-end">
                         <button type="submit" class="btn btn-primary">
                             Submit
                         </button>
                     </div>
                 </div>
             </form>
         </div>
     </div>
 @endsection
