    {{-- زر سويتش ديناميك  --}}
    <div class="mb-3">
        <div class="form-label">{{ $label }}</div>
        <label class="form-check form-switch">
            <input name="{{ $name }}" class="form-check-input" type="checkbox" value="1" @checked($checked)>
            <span class="form-check-label"></span>
        </label>
        <x-input-error :messages="$errors->get($name)" class='mt-2' /> {{-- عرض رسالة الخطأ في حال وجود خطأ --}}
    </div>
