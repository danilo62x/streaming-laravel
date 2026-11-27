import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatNumber,
  formatCompact,
  formatDuration,
  formatTimecode,
  formatDate,
  formatRating,
} from './i18n.js';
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

// ─── data accessors (read window.ST — mirrors src/data/mock.ts) ──────────────
const ST = () => window.ST || {};
const allTitles = () => ST().titles || [];
const allGenres = () => ST().genres || [];
const allPlans = () => ST().plans || [];
const allSubscribers = () => ST().subscribers || [];

const getGenre = (slug) => allGenres().find((g) => g.slug === slug) || null;
const getPlan = (slug) => allPlans().find((p) => p.slug === slug) || null;

function totalEpisodes(t) {
  return t && t.seasons ? t.seasons.reduce((sum, s) => sum + s.episodes.length, 0) : 0;
}
function firstEpisode(t) {
  return t && t.seasons && t.seasons[0] ? t.seasons[0].episodes[0] : undefined;
}
function findEpisode(t, episodeId) {
  for (const season of (t && t.seasons) || []) {
    const ep = season.episodes.find((e) => e.id === episodeId);
    if (ep) return { season, episode: ep };
  }
  return undefined;
}

// ─── catalog/query logic — ported from data/query.ts ─────────────────────────
function publishedTitles() {
  return allTitles().filter((t) => t.status === 'published');
}

function searchTitles(list, query) {
  const q = (query || '').trim().toLowerCase();
  if (!q) return list;
  return list.filter(
    (t) =>
      t.name.toLowerCase().includes(q) ||
      t.synopsis.toLowerCase().includes(q) ||
      t.tagline.toLowerCase().includes(q) ||
      (t.cast || []).some((c) => c.toLowerCase().includes(q)) ||
      (t.director || '').toLowerCase().includes(q)
  );
}

function filterTitles(list, f) {
  let out = list;
  if (f.publishedOnly) out = out.filter((t) => t.status === 'published');
  if (f.query) out = searchTitles(out, f.query);
  if (f.genre) out = out.filter((t) => t.genres.includes(f.genre));
  if (f.type) out = out.filter((t) => t.type === f.type);
  if (f.yearFrom != null) out = out.filter((t) => t.year >= f.yearFrom);
  if (f.yearTo != null) out = out.filter((t) => t.year <= f.yearTo);
  return out;
}

function sortTitles(list, sort) {
  const out = [...list];
  switch (sort) {
    case 'newest':
      return out.sort((a, b) => b.year - a.year || +new Date(b.addedAt) - +new Date(a.addedAt));
    case 'rating':
      return out.sort((a, b) => b.rating - a.rating);
    case 'name':
      return out.sort((a, b) => a.name.localeCompare(b.name));
    case 'relevance':
    default:
      return out.sort(
        (a, b) => Number(b.trending) - Number(a.trending) || b.rating - a.rating || b.year - a.year
      );
  }
}

function byGenreRows(limit = 14) {
  const pub = publishedTitles();
  return allGenres()
    .map((g) => ({
      slug: g.slug,
      key: g.key,
      icon: g.icon,
      titles: pub.filter((t) => t.genres.includes(g.slug)).slice(0, limit),
    }))
    .filter((row) => row.titles.length >= 3);
}

function trendingTitles(limit = 12) {
  return publishedTitles()
    .filter((t) => t.trending)
    .sort((a, b) => b.rating - a.rating)
    .slice(0, limit);
}

function featuredTitle() {
  const pub = publishedTitles();
  return pub.find((t) => t.featured) || pub[0];
}

function newReleases(limit = 12) {
  return sortTitles(publishedTitles(), 'newest').slice(0, limit);
}

function topRated(limit = 12) {
  return sortTitles(publishedTitles(), 'rating').slice(0, limit);
}

function relatedTitles(slug, limit = 8) {
  const base = allTitles().find((t) => t.slug === slug);
  if (!base) return [];
  return publishedTitles()
    .filter((t) => t.slug !== slug && t.genres.some((g) => base.genres.includes(g)))
    .sort((a, b) => b.rating - a.rating)
    .slice(0, limit);
}

function paginate(list, page, perPage) {
  const start = (page - 1) * perPage;
  return list.slice(start, start + perPage);
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};
Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value, i18n.lang);
});
Alpine.magic('compact', () => (value) => {
  touchLang();
  return formatCompact(value, i18n.lang);
});
Alpine.magic('duration', () => (value) => formatDuration(value));
Alpine.magic('timecode', () => (value) => formatTimecode(value));
Alpine.magic('date', () => (iso) => {
  touchLang();
  return formatDate(iso, i18n.lang);
});
Alpine.magic('rating', () => (value) => formatRating(value));
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});

// ─── UI store — key: st-ui (dark-first, sidebar, toasts, lang) ───────────────
let toastId = 0;
const savedUi = load('st-ui', {});
Alpine.store('ui', {
  // OTT experiences are dark-first; the toggle is still available everywhere.
  darkMode: savedUi.darkMode ?? true,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('st-ui', { darkMode: this.darkMode, sidebarCollapsed: this.sidebarCollapsed });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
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
});

// ─── Auth store — key: st-auth (demo admin@stream.com / demo123) ─────────────
Alpine.store('auth', {
  user: load('st-auth', { user: null }).user ?? null,

  init() {
    // Sync from server session (set on the page) on first load if present.
    if (ST().user && !this.user) this.user = ST().user;
    Alpine.effect(() => {
      this.user;
      save('st-auth', { user: this.user });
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

// ─── Curated Unsplash cinema set (mirrors IMG.cinema in data.js/mock.ts) ────
const _ST_CINEMA = ['1440404653325-ab127d49abc1', '1524985069026-dd778a71c7b4', '1536440136628-849c177e76a1', '1485846234645-a62644f84728', '1517604931442-7e0c8ed2963c', '1542204165-65bf26472b9b', '1489599849927-2ee91cede3ba', '1478720568477-152d9b164e26', '1518676590629-3dcbd9c5a5c9', '1688678004647-945d5aaf91c1', '1595769816263-9b910be24d5f'];
function _stImgHash(s) { let h = 0; for (let i = 0; i < s.length; i++) h = (h * 31 + s.charCodeAt(i)) >>> 0; return h; }
function _stNewImg(seed, w, h) { const id = _ST_CINEMA[_stImgHash(seed) % _ST_CINEMA.length]; return `https://images.unsplash.com/photo-${id}?w=${w}&h=${h}&fit=crop&q=70&auto=format`; }

// ─── Catalog store — key: st-catalog (titles + admin mutations) ──────────────
function slugify(name) {
  return name
    .toLowerCase()
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/(^-|-$)/g, '');
}

Alpine.store('catalog', {
  // Persisted admin edits override the seed; start from window.ST seed.
  titles: load('st-catalog', { titles: null }).titles ?? allTitles(),
  subscribers: allSubscribers(),

  init() {
    Alpine.effect(() => {
      this.titles.length;
      save('st-catalog', { titles: this.titles });
    });
  },
  getTitle(slug) {
    return this.titles.find((t) => t.slug === slug);
  },
  addTitle(input) {
    const id = Math.max(0, ...this.titles.map((t) => t.id)) + 1;
    let slug = slugify(input.name) || `titulo-${id}`;
    if (this.titles.some((t) => t.slug === slug)) slug = `${slug}-${id}`;
    const title = {
      id,
      slug,
      name: input.name,
      type: input.type,
      genres: input.genres,
      year: input.year,
      maturity: input.maturity,
      synopsis: input.synopsis,
      tagline: input.tagline ?? '',
      poster: _stNewImg(`st-poster-new-${id}`, 360, 540),
      backdrop: _stNewImg(`st-back-new-${id}`, 1280, 720),
      rating: input.rating,
      runtime: input.type === 'movie' ? input.runtime : null,
      seasons: input.type === 'series' ? [] : null,
      cast: [],
      director: '—',
      featured: false,
      trending: false,
      status: input.status ?? 'draft',
      addedAt: new Date().toISOString(),
    };
    this.titles = [title, ...this.titles];
    return title;
  },
  updateTitle(slug, patch) {
    this.titles = this.titles.map((t) => (t.slug === slug ? { ...t, ...patch } : t));
  },
  publish(slug, published = true) {
    this.updateTitle(slug, { status: published ? 'published' : 'draft' });
  },
  removeTitle(slug) {
    this.titles = this.titles.filter((t) => t.slug !== slug);
  },
});

// ─── Watch store — key: st-watch (watchlist + progress) ──────────────────────
const seededProgress = () => {
  const out = {};
  (ST().progressSeeds || []).forEach((p) => {
    out[p.titleSlug] = { progress: p.progress, episodeId: p.episodeId, watchedAt: p.watchedAt };
  });
  return out;
};
const savedWatch = load('st-watch', null);
Alpine.store('watch', {
  watchlist: savedWatch?.watchlist ?? (ST().watchlistSeed || []),
  progress: savedWatch?.progress ?? seededProgress(),

  init() {
    Alpine.effect(() => {
      this.watchlist.length;
      Object.keys(this.progress).length;
      save('st-watch', { watchlist: this.watchlist, progress: this.progress });
    });
  },
  isInWatchlist(slug) {
    return this.watchlist.includes(slug);
  },
  toggleWatchlist(slug) {
    const has = this.isInWatchlist(slug);
    if (has) this.removeFromWatchlist(slug);
    else this.addToWatchlist(slug);
    return !has;
  },
  addToWatchlist(slug) {
    if (this.isInWatchlist(slug)) return;
    this.watchlist = [slug, ...this.watchlist];
  },
  removeFromWatchlist(slug) {
    this.watchlist = this.watchlist.filter((s) => s !== slug);
  },
  getProgress(slug) {
    return this.progress[slug];
  },
  setProgress(slug, progress, episodeId) {
    this.progress = {
      ...this.progress,
      [slug]: {
        progress: Math.min(100, Math.max(0, progress)),
        episodeId,
        watchedAt: new Date().toISOString(),
      },
    };
  },
  clearProgress(slug) {
    const next = { ...this.progress };
    delete next[slug];
    this.progress = next;
  },
  continueWatching() {
    return Object.entries(this.progress)
      .filter(([, p]) => p.progress > 0 && p.progress < 98)
      .sort((a, b) => +new Date(b[1].watchedAt) - +new Date(a[1].watchedAt))
      .map(([slug]) => slug);
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
window.stHelpers = {
  getGenre,
  getPlan,
  totalEpisodes,
  firstEpisode,
  findEpisode,
  publishedTitles,
  filterTitles,
  sortTitles,
  byGenreRows,
  trendingTitles,
  featuredTitle,
  newReleases,
  topRated,
  relatedTitles,
  paginate,
  genreKey: (slug) => getGenre(slug)?.key ?? slug,
  metrics: () => ST().metrics || {},
  viewsSeries: () => ST().viewsSeries || [],
  genreShare: () => ST().genreShare || [],
  topTitles: () => ST().topTitles || [],
  retentionSeries: () => ST().retentionSeries || [],
  deviceShare: () => ST().deviceShare || [],
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatNumber: (v) => formatNumber(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatDuration,
  formatRating,
  formatDate: (iso) => formatDate(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
