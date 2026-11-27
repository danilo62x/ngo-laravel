<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($causes = \App\Support\NgData::CAUSES)
    @php($causeMeta = \App\Support\NgData::causeMeta())
    <div x-data="projectsPage()">
        <x-app.page-header title="projectsAdmin.title" subtitle="projectsAdmin.subtitle">
            <x-slot:action>
                <button type="button" @click="openModal()" class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="16" /><span x-text="$t('projectsAdmin.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
            <template x-for="p in $store.ngo.projects" :key="p.id">
                <article class="surface-card flex flex-col rounded-2xl border p-5 shadow-theme-sm">
                    <div class="flex items-start justify-between gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl" :style="`background-color: ${meta(p.cause).color}1a; color: ${meta(p.cause).color}`">
                            <span x-html="causeIcon(p.cause)"></span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="statusClass(p.status)">
                            <span class="h-1.5 w-1.5 rounded-full" :class="statusDot(p.status)"></span><span x-text="$t('projectStatus.' + p.status)"></span>
                        </span>
                    </div>
                    <h3 class="mt-4 font-semibold text-heading" x-text="p.name"></h3>
                    <p class="mt-1.5 line-clamp-2 flex-1 text-sm text-muted" x-text="p.description"></p>
                    <div class="mt-4 space-y-3">
                        <div>
                            <div class="mb-1.5 flex items-center justify-between text-xs">
                                <span class="text-muted" x-text="$t('projects.progress')"></span>
                                <span class="font-medium text-heading" x-text="p.progress + '%'"></span>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                <div class="h-full rounded-full transition-all" :class="p.status === 'concluido' ? 'bg-success-500' : 'bg-brand-500'" :style="`width: ${p.progress}%`"></div>
                            </div>
                        </div>
                        <div class="flex items-center justify-between text-sm">
                            <div>
                                <p class="text-xs text-muted" x-text="$t('projects.budget')"></p>
                                <p class="font-semibold text-heading" x-text="$currency(p.budget)"></p>
                            </div>
                            <div class="text-right">
                                <p class="text-xs text-muted" x-text="$t('projects.spent')"></p>
                                <p class="font-semibold text-heading"><span x-text="$currency(p.spent)"></span> <span class="text-xs font-normal text-muted" x-text="'(' + window.ngHelpers.percent(p.spent, p.budget) + '%)'"></span></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 border-t border-themed pt-3 text-xs text-muted">
                            <x-icon name="users" :size="14" /><span x-text="$t('projects.volunteersCount', { count: p.volunteers })"></span>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        {{-- Volunteers --}}
        <div class="mt-8">
            <h2 class="text-lg font-semibold text-heading" x-text="$t('projectsAdmin.volunteersTitle')"></h2>
            <p class="mt-1 text-sm text-muted" x-text="$t('projectsAdmin.volunteersSubtitle')"></p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <template x-for="v in $store.ngo.volunteers" :key="v.id">
                    <div class="surface-card flex items-center gap-3 rounded-2xl border p-4">
                        <img :src="v.avatar" alt="" class="h-11 w-11 rounded-full object-cover" />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-heading" x-text="v.name"></p>
                            <p class="text-xs text-muted" x-text="v.area"></p>
                            <div class="mt-1.5 flex items-center gap-2">
                                <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium" :class="availClass(v.availability)" x-text="$t('volunteers.availability.' + v.availability)"></span>
                                <span class="text-xs text-muted" x-text="$t('volunteers.hours', { count: v.hours })"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- Modal --}}
        <div x-show="modalOpen" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" @keydown.escape.window="modalOpen = false">
            <div class="absolute inset-0 bg-gray-900/50" @click="modalOpen = false"></div>
            <div class="surface-card relative z-10 w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl">
                <div class="mb-4 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('projectsAdmin.new')"></h3>
                    <button type="button" @click="modalOpen = false" class="text-muted hover:text-heading"><x-icon name="x" :size="20" /></button>
                </div>
                <form @submit.prevent="save()" class="space-y-4">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('projectsAdmin.form.name')"></label>
                        <input x-model="form.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                        <p x-show="errors.name" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.name"></p>
                    </div>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('projectsAdmin.form.cause')"></label>
                            <select x-model="form.cause" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body">
                                @foreach ($causes as $c)<option value="{{ $c }}" x-text="$t('causes.{{ $c }}')"></option>@endforeach
                            </select>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('projectsAdmin.form.status')"></label>
                            <select x-model="form.status" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body">
                                @foreach (['planejado', 'andamento', 'concluido'] as $s)<option value="{{ $s }}" x-text="$t('projectStatus.{{ $s }}')"></option>@endforeach
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('projectsAdmin.form.budget')"></label>
                        <input type="number" x-model.number="form.budget" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                        <p x-show="errors.budget" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.budget"></p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('projectsAdmin.form.description')"></label>
                        <textarea x-model="form.description" rows="3" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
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
            const NG_CAUSEMETA_P = @json($causeMeta);
            const NG_CAUSE_ICONS = {
                'book-open': `<x-icon name="book-open" :size="22" />`,
                'heart': `<x-icon name="heart" :size="22" />`,
                'leaf': `<x-icon name="leaf" :size="22" />`,
                'paw': `<x-icon name="paw" :size="22" />`,
                'users': `<x-icon name="users" :size="22" />`,
            };
            function projectsPage() {
                return {
                    modalOpen: false, errors: {},
                    form: { name: '', cause: 'educacao', budget: 50000, description: '', status: 'planejado' },
                    meta(cause) { return NG_CAUSEMETA_P[cause] || { icon: 'target', color: '#465fff' }; },
                    causeIcon(cause) { return NG_CAUSE_ICONS[this.meta(cause).icon] || ''; },
                    statusClass(s) { return { andamento: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400', planejado: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500', concluido: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' }[s]; },
                    statusDot(s) { return { andamento: 'bg-brand-500', planejado: 'bg-warning-500', concluido: 'bg-success-500' }[s]; },
                    availClass(a) { return { integral: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500', parcial: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500', eventual: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300' }[a]; },
                    openModal() {
                        this.errors = {};
                        this.form = { name: '', cause: 'educacao', budget: 50000, description: '', status: 'planejado' };
                        this.modalOpen = true;
                    },
                    validate() {
                        this.errors = {};
                        if (!this.form.name || this.form.name.length < 3) this.errors.name = $t('common.minChars', { n: 3 });
                        if (!this.form.budget || this.form.budget <= 0) this.errors.budget = $t('common.positive');
                        if (!this.form.description) this.errors.description = $t('common.required');
                        return Object.keys(this.errors).length === 0;
                    },
                    save() {
                        if (!this.validate()) return;
                        Alpine.store('ngo').addProject({ ...this.form, budget: Number(this.form.budget), spent: 0, progress: 0, volunteers: 0, startDate: new Date().toISOString().slice(0, 10) });
                        Alpine.store('ui').notifySuccess($t('projectsAdmin.created'));
                        this.modalOpen = false;
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
