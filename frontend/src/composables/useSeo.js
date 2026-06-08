/**
 * useSeo — lightweight SEO composable (no external dependencies).
 *
 * Sets <title>, <meta name="description">, Open Graph tags, and
 * <link rel="canonical"> imperatively via the DOM.
 *
 * Usage:
 *   import { useSeo } from '@/composables/useSeo'
 *   useSeo({ title: 'Page Title', description: 'Page description.' })
 */

const SITE_NAME = 'TravelBrief'
const BASE_URL  = import.meta.env.VITE_APP_URL ?? 'http://localhost:5173'

/**
 * @param {object} opts
 * @param {string}  opts.title        - Page title (will have " | TravelBrief" appended unless raw=true)
 * @param {string}  opts.description  - Meta description (max ~160 chars)
 * @param {string}  [opts.image]      - Absolute URL to og:image
 * @param {string}  [opts.canonical]  - Canonical URL (defaults to current href)
 * @param {boolean} [opts.raw]        - If true, use title exactly as provided
 */
export function useSeo({ title, description, image, canonical, raw = false } = {}) {
  const fullTitle = raw ? title : (title ? `${title} | ${SITE_NAME}` : SITE_NAME)
  const canon     = canonical ?? (typeof window !== 'undefined' ? window.location.href : BASE_URL)
  const ogImage   = image ?? `${BASE_URL}/og-default.jpg`

  // ── Title ──────────────────────────────────────────────────────────────────
  document.title = fullTitle

  // ── Helper: upsert a <meta> tag by selector ────────────────────────────────
  function meta(selector, content) {
    if (!content) return
    let el = document.querySelector(selector)
    if (!el) {
      el = document.createElement('meta')
      const [attr, val] = selector.replace(/[\[\]']/g, '').split('=')
      el.setAttribute(attr, val)
      document.head.appendChild(el)
    }
    el.setAttribute('content', content)
  }

  // ── Helper: upsert <link rel="..."> ───────────────────────────────────────
  function link(rel, href) {
    let el = document.querySelector(`link[rel="${rel}"]`)
    if (!el) {
      el = document.createElement('link')
      el.setAttribute('rel', rel)
      document.head.appendChild(el)
    }
    el.setAttribute('href', href)
  }

  // ── Standard meta ──────────────────────────────────────────────────────────
  meta(`meta[name='description']`,           description)

  // ── Open Graph ─────────────────────────────────────────────────────────────
  meta(`meta[property='og:title']`,           fullTitle)
  meta(`meta[property='og:description']`,     description)
  meta(`meta[property='og:image']`,           ogImage)
  meta(`meta[property='og:url']`,             canon)
  meta(`meta[property='og:site_name']`,       SITE_NAME)
  meta(`meta[property='og:type']`,            'website')

  // ── Twitter Card ──────────────────────────────────────────────────────────
  meta(`meta[name='twitter:card']`,           'summary_large_image')
  meta(`meta[name='twitter:title']`,          fullTitle)
  meta(`meta[name='twitter:description']`,    description)
  meta(`meta[name='twitter:image']`,          ogImage)

  // ── Canonical ─────────────────────────────────────────────────────────────
  link('canonical', canon)
}
