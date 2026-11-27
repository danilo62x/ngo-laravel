<x-layout.public :pageTitle="$pageTitle ?? null">
    @php($presets = [25, 50, 100, 250, 500])
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8"
        x-data="{
            steps: ['amount', 'data', 'payment', 'done'],
            stepIndex: 0,
            amount: $store.donate.amount || 100,
            recurrence: $store.donate.recurrence || 'unica',
            campaignId: $store.donate.campaignId,
            presets: {{ \Illuminate\Support\Js::from($presets) }},
            form: { name: '', email: '', cpf: '', payment: 'pix', cardNumber: '', cardName: '', cardExpiry: '', cardCvv: '' },
            errors: {},
            get step() { return this.steps[this.stepIndex]; },
            get isPreset() { return this.presets.includes(this.amount); },
            get activeCampaigns() { return $store.ngo.campaigns.filter(c => c.status === 'ativa'); },
            get campaign() { return this.campaignId != null ? $store.ngo.campaigns.find(c => c.id === this.campaignId) : null; },
            init() {
                const u = $store.auth.user;
                if (u) { this.form.name = u.name || ''; this.form.email = u.email || ''; }
                const slug = new URLSearchParams(window.location.search).get('c');
                if (slug) { const c = $store.ngo.campaigns.find(x => x.slug === slug); if (c) this.campaignId = c.id; }
            },
            validateData() {
                this.errors = {};
                if (!this.form.name || this.form.name.length < 3) this.errors.name = $t('donate.validation.min');
                if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(this.form.email)) this.errors.email = $t('donate.validation.email');
                if (!this.form.cpf) this.errors.cpf = $t('donate.validation.required');
                return Object.keys(this.errors).length === 0;
            },
            validatePayment() {
                this.errors = {};
                if (this.form.payment === 'card') {
                    if (!this.form.cardNumber || this.form.cardNumber.length < 13) this.errors.cardNumber = $t('donate.validation.card');
                    if (!this.form.cardName) this.errors.cardName = $t('donate.validation.required');
                    if (!this.form.cardExpiry) this.errors.cardExpiry = $t('donate.validation.required');
                    if (!this.form.cardCvv || this.form.cardCvv.length < 3) this.errors.cardCvv = $t('donate.validation.cvv');
                }
                return Object.keys(this.errors).length === 0;
            },
            submitData() { if (this.validateData()) this.stepIndex = 2; },
            submitPayment() {
                if (!this.validatePayment()) return;
                $store.ngo.addDonation({
                    donorId: $store.auth.user?.id ?? 0,
                    donorName: this.form.name,
                    campaignId: this.campaign?.id ?? null,
                    campaignTitle: this.campaign?.title ?? $t('donate.generalFund'),
                    amount: this.amount,
                    type: this.recurrence,
                    status: 'confirmada',
                    method: this.form.payment,
                });
                $store.ui.notifySuccess($t('donate.thankYou'));
                this.stepIndex = 3;
            },
        }">

        {{-- Confirmation --}}
        <template x-if="step === 'done'">
            <div class="py-10 text-center">
                <span class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-success-50 text-success-500 dark:bg-success-500/15">
                    <x-icon name="check-circle" :size="40" />
                </span>
                <h1 class="mt-6 text-2xl font-bold text-heading sm:text-3xl" x-text="$t('donate.confirmTitle')"></h1>
                <p class="mt-3 text-muted" x-text="$t('donate.confirmText', { amount: $currency(amount), recurrence: $t('donate.' + recurrence).toLowerCase() })"></p>
                <p x-show="campaign" x-cloak class="mt-1 text-sm text-muted" x-text="campaign ? $t('donate.confirmCampaign', { campaign: campaign.title }) : ''"></p>
                <div class="mt-8 flex justify-center gap-3">
                    <a href="{{ route('campaigns') }}" class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white hover:bg-brand-600" x-text="$t('nav.campaigns')"></a>
                    <a href="{{ route('home') }}" @click="$store.donate.reset()" class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                        <x-icon name="home" :size="16" /><span x-text="$t('notFound.home')"></span>
                    </a>
                </div>
            </div>
        </template>

        {{-- Flow --}}
        <div x-show="step !== 'done'">
            <h1 class="text-center text-3xl font-bold text-heading sm:text-4xl" x-text="$t('donate.title')"></h1>
            <p class="mt-2 text-center text-muted" x-text="$t('donate.subtitle')"></p>

            {{-- Stepper --}}
            <div class="mx-auto mt-8 flex max-w-md items-center">
                <template x-for="(s, i) in ['amount', 'data', 'payment']" :key="s">
                    <div class="flex flex-1 items-center last:flex-none">
                        <div class="flex items-center gap-2">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-semibold transition"
                                :class="i < stepIndex ? 'bg-success-500 text-white' : i === stepIndex ? 'bg-brand-500 text-white' : 'border border-themed text-muted'">
                                <span x-show="i >= stepIndex" x-text="i + 1"></span>
                                <span x-show="i < stepIndex" x-cloak>✓</span>
                            </span>
                            <span class="hidden text-sm font-medium sm:block" :class="i === stepIndex ? 'text-heading' : 'text-muted'" x-text="$t('donate.steps.' + s)"></span>
                        </div>
                        <span x-show="i < 2" class="mx-3 h-px flex-1" :class="i < stepIndex ? 'bg-success-500' : 'bg-gray-200 dark:bg-gray-700'"></span>
                    </div>
                </template>
            </div>

            <div class="surface-card mt-8 rounded-2xl border p-6 sm:p-8">
                {{-- Step: amount --}}
                <div x-show="step === 'amount'" class="space-y-6">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('donate.selectCampaign')"></label>
                        <select x-model.number="campaignId" @change="$store.donate.setCampaign(campaignId === '' ? null : Number(campaignId))"
                            class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body">
                            <option value="" x-text="$t('donate.generalFund')"></option>
                            <template x-for="c in activeCampaigns" :key="c.id">
                                <option :value="c.id" x-text="c.title"></option>
                            </template>
                        </select>
                    </div>

                    {{-- Amount presets --}}
                    <div>
                        <p class="mb-2 text-sm font-medium text-heading" x-text="$t('donate.chooseAmount')"></p>
                        <div class="grid grid-cols-3 gap-2 sm:grid-cols-5">
                            <template x-for="v in presets" :key="v">
                                <button type="button" @click="amount = v"
                                    class="focus-ring rounded-lg border py-2.5 text-sm font-semibold transition"
                                    :class="amount === v ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10' : 'border-themed text-body hover:border-brand-300'"
                                    x-text="$currency(v)"></button>
                            </template>
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('donate.customAmount')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-muted"><x-icon name="dollar" :size="18" /></span>
                            <input type="number" min="1" :value="isPreset ? '' : (amount || '')" @input="amount = Math.max(0, Number($event.target.value))"
                                :placeholder="$t('donate.customPlaceholder')" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent pl-10 pr-3 text-sm text-body" />
                        </div>
                    </div>
                    <div>
                        <p class="mb-2 text-sm font-medium text-heading" x-text="$t('donate.frequency')"></p>
                        <div class="grid grid-cols-2 gap-2">
                            <template x-for="r in ['unica', 'recorrente']" :key="r">
                                <button type="button" @click="recurrence = r"
                                    class="focus-ring flex items-center justify-center gap-2 rounded-lg border py-2.5 text-sm font-medium transition"
                                    :class="recurrence === r ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10' : 'border-themed text-body hover:border-brand-300'"
                                    x-text="$t('donate.' + r)"></button>
                            </template>
                        </div>
                        <p x-show="recurrence === 'recorrente'" x-cloak class="mt-2 text-xs text-muted" x-text="$t('donate.recurringHint')"></p>
                    </div>
                    <button type="button" @click="$store.donate.start({ amount, recurrence, campaignId }); stepIndex = 1" :disabled="amount <= 0"
                        class="flex h-11 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-medium text-white transition hover:bg-brand-600 disabled:opacity-50">
                        <span x-text="$t('common.continue')"></span><x-icon name="arrow-right" :size="16" />
                    </button>
                </div>

                {{-- Step: data --}}
                <form x-show="step === 'data'" @submit.prevent="submitData()" class="space-y-5">
                    <h2 class="text-lg font-semibold text-heading" x-text="$t('donate.yourData')"></h2>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('donate.name')"></label>
                        <input x-model="form.name" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                        <p x-show="errors.name" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.name"></p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('donate.email')"></label>
                        <input type="email" x-model="form.email" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                        <p x-show="errors.email" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.email"></p>
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('donate.cpf')"></label>
                        <input x-model="form.cpf" placeholder="000.000.000-00" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                        <p x-show="errors.cpf" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.cpf"></p>
                    </div>
                    @include('pages.partials.donate-summary')
                    @include('pages.partials.donate-nav', ['submitLabel' => '$t(\'common.continue\')'])
                </form>

                {{-- Step: payment --}}
                <form x-show="step === 'payment'" @submit.prevent="submitPayment()" class="space-y-5">
                    <h2 class="text-lg font-semibold text-heading" x-text="$t('donate.payment')"></h2>
                    <div class="grid grid-cols-3 gap-2">
                        <template x-for="m in ['pix', 'card', 'boleto']" :key="m">
                            <button type="button" @click="form.payment = m"
                                class="flex flex-col items-center gap-2 rounded-lg border px-3 py-4 text-sm font-medium transition"
                                :class="form.payment === m ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/10' : 'border-themed text-body'">
                                <span x-html="{ card: `<x-icon name='credit-card' :size='22' />`, pix: `<x-icon name='zap' :size='22' />`, boleto: `<x-icon name='list' :size='22' />` }[m]"></span>
                                <span x-text="$t('donate.methods.' + m)"></span>
                            </button>
                        </template>
                    </div>
                    <div x-show="form.payment === 'card'" x-cloak class="space-y-4 pt-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('donate.cardNumber')"></label>
                            <input x-model="form.cardNumber" placeholder="0000 0000 0000 0000" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                            <p x-show="errors.cardNumber" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.cardNumber"></p>
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('donate.cardName')"></label>
                            <input x-model="form.cardName" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                            <p x-show="errors.cardName" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.cardName"></p>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('donate.cardExpiry')"></label>
                                <input x-model="form.cardExpiry" placeholder="MM/AA" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('donate.cardCvv')"></label>
                                <input x-model="form.cardCvv" placeholder="123" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3.5 text-sm text-body" />
                                <p x-show="errors.cardCvv" x-cloak class="mt-1 text-xs text-error-500" x-text="errors.cardCvv"></p>
                            </div>
                        </div>
                    </div>
                    <p x-show="form.payment === 'pix'" x-cloak class="rounded-lg bg-blue-light-50 p-4 text-sm text-blue-light-700 dark:bg-blue-light-500/10" x-text="$t('donate.pixInfo')"></p>
                    <p x-show="form.payment === 'boleto'" x-cloak class="rounded-lg bg-warning-50 p-4 text-sm text-warning-700 dark:bg-warning-500/10" x-text="$t('donate.boletoInfo')"></p>
                    @include('pages.partials.donate-summary')
                    @include('pages.partials.donate-nav', ['submitLabel' => '$t(\'donate.confirmDonation\')'])
                </form>
            </div>
        </div>
    </div>
</x-layout.public>
