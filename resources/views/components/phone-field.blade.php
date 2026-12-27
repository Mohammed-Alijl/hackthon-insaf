@props(['id', 'label', 'country' => null])
<fieldset class="min-w-0">
    <legend class="mb-2 text-small font-bold">{{ $label }}</legend>
    <div dir="ltr" class="flex items-center gap-2">
        <select aria-label="مقدمة الدولة" name="country" class="min-h-13 rounded-md border border-border bg-background px-2 font-bold text-ink">
            <option value="970" @selected(($country ?? old('country', '970')) === '970')>+970</option>
            <option value="972" @selected(($country ?? old('country')) === '972')>+972</option>
        </select>
        <input id="{{ $id }}-phone" name="phone" aria-label="{{ $label }}" type="tel" inputmode="tel" autocomplete="off"
               required maxlength="32" placeholder="05X XXX XXXX"
               class="min-h-13 min-w-0 grow rounded-md border border-border bg-background px-3 text-left text-large font-bold text-ink placeholder:text-muted">
    </div>
</fieldset>
