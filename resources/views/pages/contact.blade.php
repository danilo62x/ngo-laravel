<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($channels = [['icon' => 'mail', 'key' => 'email', 'value' => 'contato@institutosemear.org'], ['icon' => 'phone', 'key' => 'phone', 'value' => '+55 (11) 4000-1234'], ['icon' => 'map-pin', 'key' => 'address', 'value' => 'Av. Paulista, 1000 — São Paulo, SP']])
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8"
        x-data="{ sent: false, submit() { this.sent = true; $store.ui.notifySuccess($t('contact.success')); $el.querySelector('form').reset(); setTimeout(() => this.sent = false, 3000); } }">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-3xl font-bold text-heading sm:text-4xl" x-text="$t('contact.title')"></h1>
            <p class="mt-3 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-[1fr_1.4fr]">
            <div class="space-y-4">
                @foreach ($channels as $c)
                    <div class="surface-card flex items-center gap-4 rounded-2xl border p-5">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon :name="$c['icon']" :size="20" /></span>
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('contact.{{ $c['key'] }}')"></p>
                            <p class="text-sm text-muted">{{ $c['value'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <form @submit.prevent="submit()" class="surface-card space-y-4 rounded-2xl border p-6">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.name')"></label>
                        <input required class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.emailLabel')"></label>
                        <input type="email" required class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                    </div>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.subject')"></label>
                    <input required class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('contact.message')"></label>
                    <textarea required rows="5" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                </div>
                <button type="submit" :disabled="sent"
                    class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-60">
                    <template x-if="!sent"><x-icon name="mail" :size="16" /></template>
                    <template x-if="sent"><x-icon name="check" :size="16" /></template>
                    <span x-text="sent ? $t('contact.sent') : $t('contact.send')"></span>
                </button>
            </form>
        </div>
    </div>
</x-layout.public>
