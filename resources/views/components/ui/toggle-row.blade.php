@props([
    'titleKey' => '',
    'descKey' => '',
    'checkedExpr' => 'false', // JS expression resolving to boolean
    'toggleExpr' => '',        // JS statement to run on toggle
])
<div class="flex items-start justify-between gap-4 rounded-xl border border-themed p-4">
    <div>
        <p class="text-sm font-medium text-heading" x-text="$t('{{ $titleKey }}')"></p>
        <p class="mt-0.5 text-xs text-muted" x-text="$t('{{ $descKey }}')"></p>
    </div>
    <button type="button" @click="{{ $toggleExpr }}" role="switch" :aria-checked="{{ $checkedExpr }}"
        class="relative inline-flex h-6 w-11 shrink-0 items-center rounded-full transition-colors"
        :class="{{ $checkedExpr }} ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
        <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform"
            :class="{{ $checkedExpr }} ? 'translate-x-6' : 'translate-x-1'"></span>
    </button>
</div>
