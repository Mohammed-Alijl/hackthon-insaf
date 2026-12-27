<div class="grid gap-2 rounded-lg bg-surface px-4 py-2 shadow-soft" :class="risk.color">
    <h2 class="flex min-h-11 items-center gap-2 text-h2 font-extrabold"><i x-icon="risk.icon" class="size-8"></i><span x-text="risk.title"></span></h2>
    <div class="flex gap-2" aria-hidden="true">
        <template x-for="i in 3"><span class="h-1.5 grow rounded-sm" :class="risk.bars >= i ? 'bg-current' : 'bg-border'"></span></template>
    </div>
</div>
