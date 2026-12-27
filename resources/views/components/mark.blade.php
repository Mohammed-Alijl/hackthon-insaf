@props(['white' => false])
<span class="mark {{ $white ? 'mark-white' : '' }}" aria-hidden="true">
    @foreach (['HumanHead','LeftEmbracingArm','RightEmbracingArm'] as $piece)
        <img alt="" src="/images/{{ $piece }}{{ $white ? '1' : '' }}.svg">
    @endforeach
</span>
