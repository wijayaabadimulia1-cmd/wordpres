WIJAYA ABADI MODERN — WORDPRESS THEME

Installation
1. Make a separate backup of your current website and database before changing themes.
2. Install this ZIP at Dashboard > Appearance > Themes > Add New Theme > Upload Theme.
3. Activate and test on a staging copy first. Theme activation does not intentionally delete posts, pages, media, or plugin settings.
4. Open Appearance > Customize:
   - Site Identity: set a custom logo if desired; the supplied circular Honda logo is the default.
   - Identitas & Kontak: WhatsApp and phone default to 6282129358899 / 082129358899. Set address, email, description, and social links here; the number can be changed if needed.
   - Background Website: choose an image from the Media Library for the full-page background. A light overlay keeps text readable.
   - Hero Banner: configure up to three titles, descriptions, and images.
   - Katalog & Simulasi: configure the catalog API, financing schedule API, and response cache.
5. Assign existing menus under Appearance > Menus (or the Navigation settings screen) to Primary and Footer.
   - Default menu links point to sections on the homepage. Legacy menu links to /produk/ and /promo-kredit/ go to their homepage sections; contact and WhatsApp links open a chat.
6. Publish only verified testimonials and dealer gallery entries in the corresponding Dashboard menus; homepage promotions are loaded from the configured promo API.
7. Test existing URLs and search, product, contact, and promo pages before switching the production theme.

Catalog and promo integration
- Default endpoint: https://kreditmotorhonda.tech/api/motors (GET JSON).
- Active promotions load from https://kreditmotorhonda.tech/api/promos (GET JSON); set the endpoint under Appearance > Customize > Wijaya Abadi — Katalog, Promo & Simulasi.
- The theme validates and sanitizes returned motor names, prices, categories, and HTTPS image URLs.
- Promo titles, descriptions, terms, badges, discount labels, and images are validated and sanitized server-side. Promo images are restricted to HTTPS on the configured API host. The server caches API results using the configured cache duration.
- API requests use a short server-side timeout and briefly serve the last validated response on transient upstream failures, so a slow remote service does not stall the WordPress request or abruptly empty the page.
- If the promo service is unavailable and no recent validated response is cached, the page displays a clear status instead of inventing a promotion.
- Responses are cached server-side. When the API is unavailable or returns no usable motors, published WordPress Motor Honda entries are used.
- WordPress fallback motor entries require a featured image (optional), a category, and a numeric OTR price.
- API prices are displayed as received; this theme does not calculate or alter catalog prices.

Credit estimate
- The calculator reads actual down-payment and monthly-installment packages from the configured financing schedule endpoint (default: https://kreditmotorhonda.tech/api/fif-price-list).
- Available down-payment percentages and tenors are limited to packages returned for the selected catalog motor. The monthly installment is never derived from principal, interest assumptions, or an invented fallback.
- If a matching schedule is unavailable or the API cannot be reached, the calculator explains the issue and disables the calculation instead of displaying a guessed amount.
- Estimates are informational only, not a financing offer or approval. Confirm package availability and terms with the dealer.

SEO and existing content
- Uses WordPress title tags and does not add canonical tags or redirects.
- Defers SEO titles, descriptions, Open Graph, canonical URLs, and structured data to Yoast SEO or Rank Math when installed.
- Preserves existing WordPress pages and post slugs; no permalink settings are changed.
- The theme does not replace or deactivate plugins.

Before production activation
This theme package was built separately from the live WordPress installation. The live Dashboard, installed plugins beyond those publicly detectable, active-theme settings, and database were not accessible during build. Back up the current theme and database using the hosting provider's normal procedure, then verify the theme and all legacy URLs on staging.
