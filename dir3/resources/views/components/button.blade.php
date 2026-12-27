@props(['kind'=>'primary'])
<button {{ $attributes->merge(['type'=>'button','class'=>'action action-'.$kind]) }}>{{ $slot }}</button>
