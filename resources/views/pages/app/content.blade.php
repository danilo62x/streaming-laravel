<x-layout.app :pageTitle="$pageTitle">
    @php($maturities = ['L', '10', '12', '14', '16', '18'])
    <div class="space-y-6" x-data="contentPage()">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-heading" x-text="$t('content.title')"></h1>
                <p class="mt-1 text-sm text-muted" x-text="$t('content.subtitle')"></p>
            </div>
            <button type="button" @click="openCreate()" class="flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-semibold text-white transition hover:bg-brand-600">
                <x-icon name="plus" :size="18" /> <span x-text="$t('content.newTitle')"></span>
            </button>
        </header>

        {{-- DataTable --}}
        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-themed text-left text-xs uppercase tracking-wider text-muted">
                            <th class="px-5 py-3.5 font-medium" x-text="$t('content.colName')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('content.colType')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('content.colGenre')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('content.colYear')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('content.colRating')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('content.colStatus')"></th>
                            <th class="px-5 py-3.5 font-medium" x-text="$t('content.colActions')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="tt in pageItems" :key="tt.id">
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/40">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="tt.poster" alt="" class="h-12 w-9 rounded object-cover" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="tt.name"></p>
                                            <p class="text-xs text-muted" x-text="tt.director"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                        <template x-if="tt.type === 'series'"><x-icon name="tv" :size="12" /></template>
                                        <template x-if="tt.type !== 'series'"><x-icon name="film" :size="12" /></template>
                                        <span x-text="tt.type === 'series' ? $t('common.series') : $t('common.movie')"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-body" x-text="tt.genres.map(g => $t('genres.' + window.stHelpers.genreKey(g))).slice(0, 2).join(', ')"></td>
                                <td class="px-5 py-3 text-body" x-text="tt.year"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1 font-medium text-warning-600">
                                        <x-icon name="star-filled" :size="13" /> <span x-text="$rating(tt.rating)"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="tt.status === 'published' ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300'">
                                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                        <span x-text="tt.status === 'published' ? $t('common.published') : $t('common.draft')"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-1">
                                        <button type="button" @click="togglePublish(tt)" class="rounded-lg p-1.5 text-muted hover:bg-gray-100 hover:text-success-600 dark:hover:bg-gray-800"
                                            :title="tt.status === 'published' ? $t('content.unpublish') : $t('content.publish')">
                                            <template x-if="tt.status === 'published'"><x-icon name="eye-off" :size="16" /></template>
                                            <template x-if="tt.status !== 'published'"><x-icon name="eye" :size="16" /></template>
                                        </button>
                                        <button type="button" @click="openEdit(tt)" class="rounded-lg p-1.5 text-muted hover:bg-gray-100 hover:text-brand-600 dark:hover:bg-gray-800" :title="$t('common.edit')">
                                            <x-icon name="edit" :size="16" />
                                        </button>
                                        <button type="button" @click="remove(tt)" class="rounded-lg p-1.5 text-muted hover:bg-gray-100 hover:text-error-600 dark:hover:bg-gray-800" :title="$t('common.delete')">
                                            <x-icon name="trash" :size="16" />
                                        </button>
                                    </div>
                                </td>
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

        {{-- create / edit modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" x-transition.opacity>
            <div class="absolute inset-0 bg-gray-900/60" @click="modalOpen = false"></div>
            <div class="surface-card relative z-10 w-full max-w-2xl rounded-2xl border shadow-theme-xl">
                <div class="flex items-center justify-between border-b border-themed px-6 py-4">
                    <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('content.editTitle') : $t('content.createTitle')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-muted hover:text-body"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="submit()" class="max-h-[70vh] space-y-4 overflow-y-auto p-6">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('content.form.name')"></label>
                        <input x-model="form.name" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('content.form.type')"></label>
                            <select x-model="form.type" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                <option value="movie" x-text="$t('common.movie')"></option>
                                <option value="series" x-text="$t('common.series')"></option>
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('content.form.genres')"></label>
                            <input x-model="form.genres" placeholder="acao, drama" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('content.form.year')"></label>
                            <input x-model.number="form.year" type="number" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('content.form.maturity')"></label>
                            <select x-model="form.maturity" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                                @foreach ($maturities as $m)
                                    <option value="{{ $m }}">{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label class="block text-sm font-medium text-heading" x-text="$t('content.form.rating')"></label>
                            <input x-model.number="form.rating" type="number" step="0.1" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                    </div>
                    <div class="space-y-1.5" x-show="form.type === 'movie'">
                        <label class="block text-sm font-medium text-heading" x-text="$t('content.form.runtime')"></label>
                        <input x-model.number="form.runtime" type="number" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('content.form.tagline')"></label>
                        <input x-model="form.tagline" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('content.form.synopsis')"></label>
                        <textarea x-model="form.synopsis" rows="3" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('content.form.status')"></label>
                        <select x-model="form.status" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body">
                            <option value="draft" x-text="$t('common.draft')"></option>
                            <option value="published" x-text="$t('common.published')"></option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 border-t border-themed pt-4">
                        <button type="button" @click="modalOpen = false" class="h-10 rounded-lg border border-themed px-4 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="h-10 rounded-lg bg-brand-500 px-5 text-sm font-semibold text-white hover:bg-brand-600" x-text="editing ? $t('common.save') : $t('common.create')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        function contentPage() {
            const PER_PAGE = 10;
            const blank = () => ({ name: '', type: 'movie', genres: '', year: new Date().getFullYear(), maturity: '14', rating: 7.5, runtime: 100, synopsis: '', tagline: '', status: 'draft' });
            return {
                page: 1,
                modalOpen: false,
                editing: null,
                form: blank(),
                get titles() { return $store.catalog.titles; },
                get totalPages() { return Math.ceil(this.titles.length / PER_PAGE); },
                get pageItems() {
                    const p = Math.min(this.page, this.totalPages || 1);
                    return this.titles.slice((p - 1) * PER_PAGE, (p - 1) * PER_PAGE + PER_PAGE);
                },
                openCreate() { this.editing = null; this.form = blank(); this.modalOpen = true; },
                openEdit(tt) {
                    this.editing = tt;
                    this.form = {
                        name: tt.name, type: tt.type, genres: (tt.genres || []).join(', '), year: tt.year,
                        maturity: tt.maturity, rating: tt.rating, runtime: tt.runtime || 100,
                        synopsis: tt.synopsis, tagline: tt.tagline || '', status: tt.status,
                    };
                    this.modalOpen = true;
                },
                togglePublish(tt) {
                    const pub = tt.status === 'published';
                    $store.catalog.publish(tt.slug, !pub);
                    $store.ui.notifySuccess($t(pub ? 'content.unpublishedToast' : 'content.publishedToast'));
                },
                remove(tt) {
                    if (confirm($t('content.confirmDelete'))) {
                        $store.catalog.removeTitle(tt.slug);
                        $store.ui.notifySuccess($t('content.removed'));
                    }
                },
                submit() {
                    const input = {
                        name: this.form.name,
                        type: this.form.type,
                        genres: this.form.genres.split(',').map((g) => g.trim()).filter(Boolean),
                        year: Number(this.form.year),
                        maturity: this.form.maturity,
                        rating: Number(this.form.rating),
                        runtime: Number(this.form.runtime),
                        synopsis: this.form.synopsis,
                        tagline: this.form.tagline,
                        status: this.form.status,
                    };
                    if (this.editing) {
                        $store.catalog.updateTitle(this.editing.slug, {
                            ...input,
                            runtime: input.type === 'movie' ? input.runtime : null,
                        });
                        $store.ui.notifySuccess($t('content.updated'));
                    } else {
                        $store.catalog.addTitle(input);
                        $store.ui.notifySuccess($t('content.created'));
                    }
                    this.modalOpen = false;
                },
            };
        }
    </script>
    @endpush
</x-layout.app>
