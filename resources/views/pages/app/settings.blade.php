<x-layout.app :pageTitle="$pageTitle ?? null">
    @php($tabs = [['key' => 'profile', 'icon' => 'user'], ['key' => 'org', 'icon' => 'briefcase'], ['key' => 'receipts', 'icon' => 'file-text'], ['key' => 'notifications', 'icon' => 'bell']])
    <div x-data="settingsPage()">
        <x-app.page-header title="settings.title" subtitle="settings.subtitle" />

        <div class="surface-card rounded-2xl border p-6">
            {{-- Tabs --}}
            <div class="mb-6 flex flex-wrap gap-1 border-b border-themed">
                @foreach ($tabs as $i => $tab)
                    <button type="button" @click="tab = {{ $i }}"
                        class="flex items-center gap-2 border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === {{ $i }} ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-heading'">
                        <x-icon :name="$tab['icon']" :size="16" /><span x-text="$t('settings.tabs.{{ $tab['key'] }}')"></span>
                    </button>
                @endforeach
            </div>

            {{-- Profile --}}
            <div x-show="tab === 0" class="max-w-xl space-y-5">
                <div class="flex items-center gap-4">
                    <span class="flex h-16 w-16 items-center justify-center rounded-full bg-brand-500 text-lg font-bold text-white" x-text="initials"></span>
                    <button type="button" class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('settings.changePhoto')"></button>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.name')"></label>
                    <input x-model="name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.email')"></label>
                    <input type="email" x-model="email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <div class="flex items-center justify-between rounded-lg border border-themed p-4">
                    <div>
                        <p class="text-sm font-medium text-heading" x-text="$t('settings.darkMode')"></p>
                        <p class="text-xs text-muted" x-text="$t('settings.darkModeDesc')"></p>
                    </div>
                    <button type="button" @click="$store.ui.toggleDarkMode()" class="relative h-6 w-11 rounded-full transition" :class="$store.ui.darkMode ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                        <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white transition" :class="$store.ui.darkMode ? 'translate-x-5' : ''"></span>
                    </button>
                </div>
                <button type="button" @click="saveProfile()" class="h-10 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>

            {{-- Org --}}
            <div x-show="tab === 1" x-cloak class="max-w-xl space-y-5">
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.orgName')"></label>
                    <input x-model="org" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.cnpj')"></label>
                    <input x-model="cnpj" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))" class="h-10 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
            </div>

            {{-- Receipts --}}
            <div x-show="tab === 2" x-cloak class="max-w-xl space-y-4">
                <div class="flex items-center justify-between rounded-lg border border-themed p-4">
                    <div>
                        <p class="text-sm font-medium text-heading" x-text="$t('settings.autoReceipt')"></p>
                        <p class="text-xs text-muted" x-text="$t('settings.autoReceiptDesc')"></p>
                    </div>
                    <button type="button" @click="autoReceipt = !autoReceipt" class="relative h-6 w-11 rounded-full transition" :class="autoReceipt ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                        <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white transition" :class="autoReceipt ? 'translate-x-5' : ''"></span>
                    </button>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.receiptFooter')"></label>
                    <input x-model="receiptFooter" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
            </div>

            {{-- Notifications --}}
            <div x-show="tab === 3" x-cloak class="max-w-xl space-y-3">
                <template x-for="n in notifitems" :key="n.key">
                    <div class="flex items-center justify-between rounded-lg border border-themed p-4">
                        <p class="text-sm font-medium text-heading" x-text="$t('settings.notif.' + n.key)"></p>
                        <button type="button" @click="n.on = !n.on" class="relative h-6 w-11 rounded-full transition" :class="n.on ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-700'">
                            <span class="absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white transition" :class="n.on ? 'translate-x-5' : ''"></span>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 0,
                    name: $store.auth.user?.name || '',
                    email: $store.auth.user?.email || '',
                    org: $store.auth.user?.org || 'Instituto Semear',
                    cnpj: '12.345.678/0001-90',
                    autoReceipt: true,
                    receiptFooter: 'Doação dedutível conforme Lei 9.249/95.',
                    notifitems: [{ key: 'donation', on: true }, { key: 'goal', on: true }, { key: 'report', on: false }],
                    get initials() { const n = this.name || '?'; return n.split(' ').slice(0, 2).map(w => (w[0] || '').toUpperCase()).join('') || '?'; },
                    saveProfile() {
                        $store.auth.updateProfile({ name: this.name, email: this.email });
                        $store.ui.notifySuccess($t('settings.saved'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
