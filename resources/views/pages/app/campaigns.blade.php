<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($causes = \App\Support\NgData::CAUSES)
    <div x-data="campaignsPage()">
        <x-app.page-header title="campaignsAdmin.title" subtitle="campaignsAdmin.subtitle">
            <x-slot:action>
                <button type="button" @click="openCreate()"
                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /><span x-text="$t('campaignsAdmin.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-themed text-muted">
                            <th class="px-5 py-3 font-medium" x-text="$t('campaignsAdmin.columns.title')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('campaignsAdmin.columns.progress')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('campaignsAdmin.columns.donors')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('campaignsAdmin.columns.status')"></th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="c in paged" :key="c.id">
                            <tr class="border-b border-themed last:border-0">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <img :src="c.image" alt="" class="h-10 w-14 rounded-md object-cover" />
                                        <div>
                                            <p class="font-medium text-heading" x-text="c.title"></p>
                                            <p class="text-xs text-muted" x-text="$t('causes.' + c.cause)"></p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="w-40">
                                        <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                            <div class="h-full rounded-full transition-all" :class="c.status === 'concluida' ? 'bg-success-500' : 'bg-brand-500'" :style="`width: ${window.ngHelpers.goalProgress(c)}%`"></div>
                                        </div>
                                        <p class="mt-1 text-xs text-muted" x-text="$currency(c.raised) + ' / ' + $currency(c.goal) + ' (' + window.ngHelpers.goalProgress(c) + '%)'"></p>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-body" x-text="c.donors"></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="statusClass(c.status)">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="statusDot(c.status)"></span>
                                        <span x-text="$t('campaignStatus.' + c.status)"></span>
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <button type="button" @click="openEdit(c)" :aria-label="$t('common.edit')"
                                        class="flex h-8 w-8 items-center justify-center rounded-lg border border-themed text-muted hover:text-brand-500">
                                        <x-icon name="edit" :size="15" />
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
            {{-- Pagination --}}
            <div class="flex items-center justify-between border-t border-themed px-5 py-3 text-sm" x-show="totalPages > 1">
                <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page === 1"
                    class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.previous')"></button>
                <span class="text-muted" x-text="page + ' / ' + totalPages"></span>
                <button type="button" @click="page = Math.min(totalPages, page + 1)" :disabled="page === totalPages"
                    class="rounded-lg border border-themed px-3 py-1.5 text-body disabled:opacity-40" x-text="$t('common.next')"></button>
            </div>
        </div>

        {{-- Modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative z-10 w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="editing ? $t('campaignsAdmin.editTitle') : $t('campaignsAdmin.new')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="save()" class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaignsAdmin.form.title')"></label>
                        <input x-model="form.title" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                        <p x-show="errors.title" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.title"></p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaignsAdmin.form.cause')"></label>
                            <select x-model="form.cause" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body">
                                @foreach ($causes as $c)
                                    <option value="{{ $c }}" x-text="$t('causes.{{ $c }}')"></option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaignsAdmin.form.status')"></label>
                            <select x-model="form.status" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body">
                                @foreach (['rascunho', 'ativa', 'concluida'] as $s)
                                    <option value="{{ $s }}" x-text="$t('campaignStatus.{{ $s }}')"></option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaignsAdmin.form.goal')"></label>
                            <input type="number" x-model.number="form.goal" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                            <p x-show="errors.goal" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.goal"></p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaignsAdmin.form.deadline')"></label>
                            <input type="date" x-model="form.deadline" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                            <p x-show="errors.deadline" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.deadline"></p>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('campaignsAdmin.form.description')"></label>
                        <textarea x-model="form.description" rows="4" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                        <p x-show="errors.description" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.description"></p>
                    </div>
                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="modalOpen = false" class="h-10 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                        <button type="submit" class="h-10 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function campaignsPage() {
                return {
                    page: 1,
                    perPage: 8,
                    modalOpen: false,
                    editing: null,
                    errors: {},
                    form: { title: '', cause: 'educacao', goal: 50000, deadline: '', status: 'rascunho', description: '' },
                    get list() { return Alpine.store('ngo').campaigns; },
                    get totalPages() { return window.ngHelpers.totalPages(this.list.length, this.perPage); },
                    get paged() { return window.ngHelpers.paginate(this.list, this.page, this.perPage); },
                    statusClass(s) {
                        return { ativa: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400', concluida: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500', rascunho: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }[s];
                    },
                    statusDot(s) { return { ativa: 'bg-brand-500', concluida: 'bg-success-500', rascunho: 'bg-gray-400' }[s]; },
                    openCreate() {
                        this.editing = null; this.errors = {};
                        this.form = { title: '', cause: 'educacao', goal: 50000, deadline: '', status: 'rascunho', description: '' };
                        this.modalOpen = true;
                    },
                    openEdit(c) {
                        this.editing = c; this.errors = {};
                        this.form = { title: c.title, cause: c.cause, goal: c.goal, deadline: c.deadline, status: c.status, description: c.description };
                        this.modalOpen = true;
                    },
                    validate() {
                        this.errors = {};
                        if (!this.form.title || this.form.title.length < 3) this.errors.title = $t('common.minChars', { n: 3 });
                        if (!this.form.goal || this.form.goal <= 0) this.errors.goal = $t('common.positive');
                        if (!this.form.deadline) this.errors.deadline = $t('common.required');
                        if (!this.form.description) this.errors.description = $t('common.required');
                        return Object.keys(this.errors).length === 0;
                    },
                    save() {
                        if (!this.validate()) return;
                        if (this.editing) {
                            Alpine.store('ngo').updateCampaign(this.editing.id, { ...this.form, goal: Number(this.form.goal) });
                            Alpine.store('ui').notifySuccess($t('campaignsAdmin.updated'));
                        } else {
                            Alpine.store('ngo').createCampaign({ ...this.form, goal: Number(this.form.goal), image: `https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=800&h=500&fit=crop&q=70&auto=format` });
                            Alpine.store('ui').notifySuccess($t('campaignsAdmin.created'));
                        }
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
