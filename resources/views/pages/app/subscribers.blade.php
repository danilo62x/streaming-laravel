<x-layout.app :pageTitle="$pageTitle">
    @php($plans = \App\Support\StData::plans())
    @php($statuses = ['active', 'paused', 'cancelled'])
    <div class="space-y-6" x-data="subscribersPage()">
        <header>
            <h1 class="text-2xl font-bold text-heading" x-text="$t('subscribers.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('subscribers.subtitle')"></p>
        </header>

        <div class="flex flex-wrap items-center gap-3">
            <div class="relative">
                <select x-model="planFilter" @change="page = 1" class="focus-ring h-10 appearance-none rounded-lg border border-themed bg-transparent pl-3 pr-9 text-sm text-body">
                    <option value="" x-text="$t('subscribers.filterPlan') + ': ' + $t('common.all')"></option>
                    @foreach ($plans as $p)
                        <option value="{{ $p['slug'] }}" x-text="$t('subscribers.filterPlan') + ': ' + $t('plans.names.{{ $p['key'] }}')"></option>
                    @endforeach
                </select>
                <span class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-muted"><x-icon name="chevron-down" :size="16" /></span>
            </div>
            <div class="relative">
                <select x-model="statusFilter" @change="page = 1" class="focus-ring h-10 appearance-none rounded-lg border border-themed bg-transparent pl-3 pr-9 text-sm text-body">
                    <option value="" x-text="$t('subscribers.filterStatus') + ': ' + $t('common.all')"></option>
                    @foreach ($statuses as $s)
                        <option value="{{ $s }}" x-text="$t('subscribers.filterStatus') + ': ' + $t('common.{{ $s }}')"></option>
                    @endforeach
                </select>
                <span class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 text-muted"><x-icon name="chevron-down" :size="16" /></span>
            </div>
            <span class="ml-auto text-sm text-muted" x-text="$t('subscribers.total', { count: filtered.length })"></span>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-themed text-left text-xs uppercase tracking-wider text-muted">
                            <th class="px-5 py-3.5 font-medium" x-text="$t('subscribers.colName')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('subscribers.colPlan')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('subscribers.colStatus')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('subscribers.colSince')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('subscribers.colHours')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="s in pageItems" :key="s.id">
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="s.avatar" :alt="s.name" class="h-9 w-9 rounded-full object-cover" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="s.name"></p>
                                            <p class="text-xs text-muted" x-text="s.email"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-700 dark:bg-brand-500/15 dark:text-brand-400"
                                        x-text="$t('plans.names.' + (window.stHelpers.getPlan(s.planSlug)?.key || 'basic'))"></span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="{
                                            'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500': s.status === 'active',
                                            'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500': s.status === 'paused',
                                            'bg-error-50 text-error-700 dark:bg-error-500/15 dark:text-error-500': s.status === 'cancelled',
                                        }">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        <span x-text="$t('common.' + s.status)"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-body" x-text="$date(s.since)"></td>
                                <td class="px-5 py-3 text-body" x-text="$number(s.hoursWatched) + 'h'"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            <div x-show="totalPages > 1" class="flex items-center justify-between border-t border-themed px-5 py-3">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page <= 1" class="flex h-9 items-center gap-1 rounded-lg border border-themed px-3 text-sm text-body disabled:opacity-40">
                    <x-icon name="chevron-left" :size="16" /> <span x-text="$t('common.previous')"></span>
                </button>
                <span class="text-sm text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page >= totalPages" class="flex h-9 items-center gap-1 rounded-lg border border-themed px-3 text-sm text-body disabled:opacity-40">
                    <span x-text="$t('common.next')"></span> <x-icon name="chevron-right" :size="16" />
                </button>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function subscribersPage() {
            const PER_PAGE = 10;
            return {
                planFilter: '',
                statusFilter: '',
                page: 1,
                get filtered() {
                    return window.ST.subscribers.filter(
                        (s) => (!this.planFilter || s.planSlug === this.planFilter) && (!this.statusFilter || s.status === this.statusFilter)
                    );
                },
                get totalPages() { return Math.ceil(this.filtered.length / PER_PAGE); },
                get pageItems() {
                    const p = Math.min(this.page, this.totalPages || 1);
                    return this.filtered.slice((p - 1) * PER_PAGE, (p - 1) * PER_PAGE + PER_PAGE);
                },
            };
        }
    </script>
    @endpush
</x-layout.app>
