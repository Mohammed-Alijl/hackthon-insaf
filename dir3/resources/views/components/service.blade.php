@props(['icon'=>null,'tone'=>'plain'])
<button {{ $attributes->merge(['class'=>'service','type'=>'button']) }}>
    <span class="tile {{ $tone === 'sand' ? 'bg-sand' : 'bg-background' }}"><i x-icon="'{{ $icon }}'"></i></span>
    <span class="grow">{{ $slot }}</span>
    <i x-icon="'ChevronLeft'" class="size-[18px] text-support"></i>
</button>
