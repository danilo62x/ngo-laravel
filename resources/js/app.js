import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES, formatCurrency, formatCompact, formatDate, fromNow } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    // zustand persist wraps state in { state, version }
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const NG = window.NG || {};

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompact(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('fromNow', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return fromNow(iso, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: ng-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('ng-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('ng-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: ng-auth ───────────────────────────────────────────────
// Demo account gestor@ong.org / demo123 (mirrors ngo/react stores/auth.ts).
Alpine.store('auth', {
  user: load('ng-auth', { user: null }).user ?? null,

  init() {
    // Sync from server session (set on the page) on first load if present.
    if (NG.user && !this.user) {
      this.user = NG.user;
    }
    Alpine.effect(() => {
      this.user;
      save('ng-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── NGO data store — key: ng-ngo ────────────────────────────────────────────
// Mirrors ngo/react stores/ngo.ts: campaigns / donations / donors / projects /
// volunteers + persisted filters, with the same create/add/update logic and id seq.
let seq = 5000;
const nextId = () => ++seq;
const today = () => new Date().toISOString().slice(0, 10);
const slugify = (s) =>
  s
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');

const DEFAULT_CAMPAIGN_FILTERS = { query: '', cause: '', status: '' };
const DEFAULT_DONATION_FILTERS = { query: '', type: '', status: '', campaignId: null, period: 'all' };

const savedData = load('ng-ngo', {});
Alpine.store('ngo', {
  campaigns: savedData.campaigns ?? (NG.campaigns || []),
  donations: savedData.donations ?? (NG.donations || []),
  donors: savedData.donors ?? (NG.donors || []),
  projects: savedData.projects ?? (NG.projects || []),
  volunteers: savedData.volunteers ?? (NG.volunteers || []),

  campaignFilters: savedData.campaignFilters ?? { ...DEFAULT_CAMPAIGN_FILTERS },
  donationFilters: savedData.donationFilters ?? { ...DEFAULT_DONATION_FILTERS },

  init() {
    Alpine.effect(() => {
      this.campaigns.length;
      this.donations.length;
      this.projects.length;
      JSON.stringify(this.campaignFilters);
      JSON.stringify(this.donationFilters);
      save('ng-ngo', {
        campaigns: this.campaigns,
        donations: this.donations,
        donors: this.donors,
        projects: this.projects,
        volunteers: this.volunteers,
        campaignFilters: this.campaignFilters,
        donationFilters: this.donationFilters,
      });
    });
  },

  // ── Filters ──
  setCampaignFilters(patch) {
    this.campaignFilters = { ...this.campaignFilters, ...patch };
  },
  setDonationFilters(patch) {
    this.donationFilters = { ...this.donationFilters, ...patch };
  },
  resetCampaignFilters() {
    this.campaignFilters = { ...DEFAULT_CAMPAIGN_FILTERS };
  },
  resetDonationFilters() {
    this.donationFilters = { ...DEFAULT_DONATION_FILTERS };
  },

  // ── Campaigns ──
  createCampaign(c) {
    const id = nextId();
    const campaign = { ...c, id, slug: `${slugify(c.title)}-${id}`, raised: 0, donors: 0 };
    this.campaigns.unshift(campaign);
    return campaign;
  },
  updateCampaign(id, patch) {
    const c = this.campaigns.find((x) => x.id === id);
    if (c) Object.assign(c, patch);
  },
  removeCampaign(id) {
    const i = this.campaigns.findIndex((c) => c.id === id);
    if (i !== -1) this.campaigns.splice(i, 1);
  },

  // ── Donations ──
  addDonation(d) {
    const id = nextId();
    const donation = { ...d, id, date: today() };
    this.donations.unshift(donation);
    // Reflect the contribution on its campaign totals.
    if (d.campaignId != null && d.status === 'confirmada') {
      const c = this.campaigns.find((x) => x.id === d.campaignId);
      if (c) {
        c.raised += d.amount;
        c.donors += 1;
      }
    }
    return donation;
  },

  // ── Projects ──
  addProject(p) {
    const id = nextId();
    const project = { ...p, id };
    this.projects.unshift(project);
    return project;
  },
  updateProject(id, patch) {
    const p = this.projects.find((x) => x.id === id);
    if (p) Object.assign(p, patch);
  },
});

// ─── Donate draft store — key: ng-donate ─────────────────────────────────────
const DONATE_DEFAULT = { amount: 100, recurrence: 'unica', campaignId: null };
const savedDonate = load('ng-donate', {});
Alpine.store('donate', {
  amount: savedDonate.amount ?? DONATE_DEFAULT.amount,
  recurrence: savedDonate.recurrence ?? DONATE_DEFAULT.recurrence,
  campaignId: savedDonate.campaignId ?? DONATE_DEFAULT.campaignId,

  init() {
    Alpine.effect(() => {
      save('ng-donate', { amount: this.amount, recurrence: this.recurrence, campaignId: this.campaignId });
    });
  },
  setAmount(amount) {
    this.amount = amount;
  },
  setRecurrence(r) {
    this.recurrence = r;
  },
  setCampaign(id) {
    this.campaignId = id;
  },
  start(patch) {
    Object.assign(this, patch);
  },
  reset() {
    Object.assign(this, DONATE_DEFAULT);
  },
});

// Suggested donation preset chips (mirror PRESET_AMOUNTS).
export const PRESET_AMOUNTS = [25, 50, 100, 250, 500];

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Ported from ngo/react src/data/query.ts + lib/format.ts.
const CAUSE_META = () => NG.causeMeta || {};
const CAUSES = () => NG.causes || [];

window.ngHelpers = {
  causes: CAUSES,
  causeMeta: CAUSE_META,
  presetAmounts: () => PRESET_AMOUNTS,

  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  fromNow: (iso) => fromNow(iso, i18n.lang),

  /** Progress 0..100 of a campaign's goal. */
  goalProgress(c) {
    if (!c || c.goal <= 0) return 0;
    return Math.min(100, Math.round((c.raised / c.goal) * 100));
  },
  percent(part, whole) {
    if (whole <= 0) return 0;
    return Math.min(100, Math.round((part / whole) * 100));
  },

  filterCampaigns(list, f) {
    let out = list;
    if (f.query) {
      const q = f.query.trim().toLowerCase();
      out = out.filter((c) => c.title.toLowerCase().includes(q) || c.description.toLowerCase().includes(q));
    }
    if (f.cause) out = out.filter((c) => c.cause === f.cause);
    if (f.status) out = out.filter((c) => c.status === f.status);
    return out;
  },
  findCampaign(list, slug) {
    return list.find((c) => c.slug === slug);
  },
  activeCampaigns(list) {
    return list.filter((c) => c.status === 'ativa');
  },
  featuredCampaigns(list) {
    return list.filter((c) => c.featured && c.status === 'ativa');
  },

  filterDonations(list, f) {
    let out = list;
    if (f.query) {
      const q = f.query.trim().toLowerCase();
      out = out.filter((d) => d.donorName.toLowerCase().includes(q) || d.campaignTitle.toLowerCase().includes(q));
    }
    if (f.type) out = out.filter((d) => d.type === f.type);
    if (f.status) out = out.filter((d) => d.status === f.status);
    if (f.campaignId != null) out = out.filter((d) => d.campaignId === f.campaignId);
    if (f.period && f.period !== 'all') {
      const days = Number(f.period);
      const cutoff = Date.now() - days * 86400000;
      out = out.filter((d) => new Date(d.date).getTime() >= cutoff);
    }
    return out;
  },
  donationsByDonor(list, donorId) {
    return list
      .filter((d) => d.donorId === donorId)
      .sort((a, b) => +new Date(b.date) - +new Date(a.date));
  },
  recentDonations(list, limit = 5) {
    return [...list].sort((a, b) => +new Date(b.date) - +new Date(a.date)).slice(0, limit);
  },
  searchDonors(list, query) {
    const q = (query || '').trim().toLowerCase();
    if (!q) return list;
    return list.filter((d) => d.name.toLowerCase().includes(q) || d.email.toLowerCase().includes(q));
  },
  topDonors(list, limit = 5) {
    return [...list].sort((a, b) => b.totalDonated - a.totalDonated).slice(0, limit);
  },

  /** Dashboard metrics (mirror computeMetrics). */
  computeMetrics(campaigns, donations, donors) {
    const monthCutoff = Date.now() - 30 * 86400000;
    const monthRaised = donations
      .filter((d) => d.status === 'confirmada' && new Date(d.date).getTime() >= monthCutoff)
      .reduce((s, d) => s + d.amount, 0);
    const active = campaigns.filter((c) => c.status === 'ativa');
    const totalGoal = active.reduce((s, c) => s + c.goal, 0);
    const totalRaised = active.reduce((s, c) => s + c.raised, 0);
    return {
      monthRaised,
      activeDonors: donors.filter((d) => d.donationCount > 0).length,
      recurringDonations: donations.filter((d) => d.type === 'recorrente').length,
      activeCampaigns: active.length,
      goalProgress: totalGoal <= 0 ? 0 : Math.min(100, Math.round((totalRaised / totalGoal) * 100)),
    };
  },
  /** Amount raised per cause (non-zero kept, in CAUSES order). */
  byCause(campaigns) {
    return CAUSES()
      .map((cause) => ({
        cause,
        amount: campaigns.filter((c) => c.cause === cause).reduce((s, c) => s + c.raised, 0),
      }))
      .filter((b) => b.amount > 0);
  },

  paginate(list, page, perPage) {
    const start = (page - 1) * perPage;
    return list.slice(start, start + perPage);
  },
  totalPages(total, perPage) {
    return Math.max(1, Math.ceil(total / perPage));
  },
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
