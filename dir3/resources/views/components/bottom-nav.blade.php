<nav class="flex bg-surface px-2 shadow-soft" aria-label="التنقل الرئيسي">
    @foreach (['home'=>['House','الرئيسية'],'scan'=>['ScanText','الفحص'],'rights'=>['BookOpen','حقوقك'],'directory'=>['HandHeart','المساعدة']] as $id => [$icon,$label])
        <button class="tab" :aria-current="tab === '{{ $id }}' ? 'page' : null" @click="go('{{ $id }}')">
            <span><i x-icon="'{{ $icon }}'" class="size-[22px]"></i></span>{{ $label }}
        </button>
    @endforeach
</nav>
