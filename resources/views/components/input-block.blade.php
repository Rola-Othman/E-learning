     {{-- انشاء كومبونت لحقل تكست ويتم استدعائه عند الحاجة --}}
     <div class="mb-3">
         <label class="form-label text-capitalize">{{ $label ? $label : str_replace('_', ' ', $name) }}</label>
         <input type="text" class="form-control" name="{{ $name }}" id="{{ $name }}"
             placeholder="{{ $placeholder }}" value="{{ $value }}"> {{-- انشاء حقل نصي ديناميكي  --}}
         <x-input-error :messages="$errors->get($name)" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
         @isset($hint)
             {{ $hint }}
             {{-- عرض نص توضيحي --}}
         @endisset
     </div>
