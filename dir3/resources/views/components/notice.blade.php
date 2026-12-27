@props(['icon'=>'Info'])
<div {{ $attributes->merge(['class'=>'notice']) }}><i class="size-5" x-icon="'{{ $icon }}'"></i><span>{{ $slot }}</span></div>
