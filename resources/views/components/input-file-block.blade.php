     {{-- انشاء كومبونت لرفع الملفات ويتم استدعائه عند الحاجة --}}
     <div class="mb-3">
         <label class="form-label text-capitalize">{{ $label ? $label : str_replace('_', ' ', $name) }}</label>
         <input type="file" class="form-control" name="{{ $name }}" id="{{ $name }}">
         {{-- انشاء حقل للملفات ديناميكي  --}}
         <x-input-error :messages="$errors->get($name)" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
     </div>
