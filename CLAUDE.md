# Project-Specific Information

This is Avoca's fork of studio1902/statamic-peak. `upstream` is the Peak remote; merge its tags
(`git merge v22.x.y`), never rebase.

## Merging upstream

- Navigation views: `resources/views/navigation` from upstream should be merged into
  `resources/views/layout/navigation` in this fork.
- Cards: this fork ships its own `cards` block (fieldset + `page_builder/_cards`). Keep ours on merge.
- Text component uses `span-lg` class (not upstream's `span-md`).
- `resources/css/site.css` differs from upstream by two imports: `components/clickable-parent.css`
  (in the components layer, beside upstream's buttons and caption) and `colours.css` at the end.
  `.lede` is a typography token and rule in `typography.css`; `components/buttons.css` holds the `.btn` scheme
  only: upstream's `.button` and `.button-inline`, which nothing in the kit, Peak Tools or Peak SEO uses, are
  removed, so remove them again after an upstream merge. There is no `avoca.css`.
- What Tailwind scans is named in `site.css` alone. It imports Tailwind with `source(none)`, so the
  prototype, docs such as `AGENTS.md`, and the fieldsets and config aren't scanned, and Peak's four
  `@source` lines are moved from the top of `peak.css` to the end of `site.css`, followed by a line for
  `fieldsets/columns.yaml`, whose Vertical Align Content option is printed into a class. `critical.css`
  imports `peak.css`, so Peak's list there scanned every view for the critical CSS too. When an upstream
  merge brings the list back into `peak.css`, take it out again; keep `critical.css`'s shared imports free
  of `@source` lines.
- `peak.css` adds `:where(.half-space-t) > * { --stack-item-space: initial; }` after `.half-space-t`: Peak's half
  top margin sets `--stack-item-space` on the block, and every `stack-*` inside inherited it. Re-apply after an
  upstream merge.
- The forms plugin (`@plugin "@tailwindcss/forms"`) is in `site.css`, just above the `peak.css` import, and
  in `critical-forms.css`, not in `peak.css`, so `critical.css` doesn't inline its base styles for inputs on
  every page. When an upstream merge brings it back into `peak.css`, take it out again.
- Critical CSS: the layout yields a `critical_css` section with `critical.css` as its default. The form component
  (`components/_form`) fills it with `critical-forms.css`, which imports `critical.css` and adds the forms plugin, the
  Form block and the form component, the form field views, the notification and the contact details. A page inlines one critical sheet, never
  two: Tailwind orders utilities within a sheet, so a utility in a second sheet would beat a responsive one
  in the first.
- Robots: Peak SEO serves `/robots.txt` from the SEO global. The `bots` global only holds `llms.txt`.

## Typography (since Peak v22, "Modern typography")

- The `typography/*` partials are gone upstream and here. Write plain elements: `<h2 class="...">`,
  `<p>`, `<figcaption class="caption">`, `<article class="prose max-w-none">`.
- Peak's `.prose` rules only style content inside a wrapper element that is the direct child of
  `.prose` (Bard chunks render as `<div>`). Hand-written prose must be wrapped the same way:
  `<article class="prose"><div>…</div></article>`, never bare headings or lists in the article.
- Body and heading colour come from `--body-color` / `--headings-color` (upstream tokens). Do not
  add `text-neutral` or a colour utility to text inside page-builder blocks: the `.scheme-*`
  classes in `colours.css` invert those tokens (and the `--prose-*` tokens) for dark backgrounds.

## Fresh-install rules (learned from the sandbox check)

- `StarterKitPostInstall.php` is stock upstream except for two Avoca additions and one removal, all to
  re-apply on merge: `cleanUp()` deletes the skeleton's `public/robots.txt` so Peak SEO's robots route is
  not shadowed, `setAgency()` asks who is running the project and copies its `logo.png` to
  `public/images/form-mail-logo.png` (the Configuration global's Form mail logo, which form emails show), and
  `setMailFromAddress()` no longer rewrites the contact form's addresses, because the form reads the Site Details
  email instead. Remove its `replaceInContact()` call again after a merge. Avoca Tools is listed in `starter-kit.yaml` like any other dependency, which it
  can be now that the package is public. It used to be required by the hook, because Statamic installs a
  kit's dependencies before the hook runs and a plain `statamic new` couldn't find a private package
  listed there.
- New sites require statamic-tools `>=0.2.0 <1.0`, in `starter-kit.yaml`: they start on the current
  release and take every release after it up to 1.0. Version tags live on GitHub and the addon's
  CHANGELOG.md says what each release changed. A site stays on the version in its own `composer.lock` until
  someone updates it, and at launch it is held to its line, such as `^0.2.0`, as the recipe's Launch section
  says. 1.0 is a deliberate move: change the constraint in `starter-kit.yaml` and run
  `scripts/install-check.sh` before any site takes it.
- Peak Commands, a paid addon, is off by default: `modules.commands.default` is `false` in `starter-kit.yaml`,
  so the install prompt defaults to No and a non-interactive install leaves it out. Upstream Peak defaults it
  on, so re-apply on merge. Avoca's library and `avoca:make:collection` replace its install and make commands.
- Never name an env key ending in `APP_URL=` (e.g. `VITE_APP_URL`): the post-install does a
  substring replace of `APP_URL=` and corrupts the line. The Vite key is `VITE_SITE_URL`.
- Global values live in `content/globals/default/<handle>.yaml`. Statamic 6 ignores an inline
  `data:` block in the root `content/globals/<handle>.yaml`; the root file holds only the title.
- After any upstream merge, and after changing `starter-kit.yaml`, `StarterKitPostInstall.php` or the
  kit's dependencies: run `scripts/install-check.sh` before merging to main. It installs the last commit
  into a new site in a temporary folder, builds, renders pages and runs `avoca:site:check --strict`. It
  runs on this computer rather than in GitHub Actions, which the kit no longer needs now that every
  package it installs is public.
- Default robots policy (SEO global → Robots): allow search engines and AI search/assistant
  fetchers, block AI training crawlers. Edit the list in the CP, never in a template; Peak SEO
  appends the Sitemap line itself, so do not add one.

## Colours (decided 14 Sept 2026)

- Every colour token lives in `resources/css/colours.css`. The palette block in
  upstream `theme.css` and the black/white/grey lines in upstream `peak.css` are removed on purpose;
  re-remove them after an upstream merge.
- `colours.css` is plain `@theme`. `site.css` imports it with `theme(static)`, so every colour exists in the
  full sheet for hand-written CSS and `/site/style`; `critical.css` imports it plain, so the inlined sheet
  carries only the colours its templates and CSS read.
- One grey scale, spelt `gray` (Peak's and Tailwind's spelling), mapped to Tailwind's slate. There
  is no `neutral` scale and no alias. Never write `neutral` in Avoca views, CSS or content.
- Text colour is `--body-color` (gray-800) and `--headings-color` (gray-900), declared in
  `colours.css`. Upstream `typography.css` is edited so its `--prose-*` tokens read those two instead
  of `--color-neutral`; re-apply after an upstream merge. Do not put a text colour class on ordinary
  text: it inherits the body colour, which is what lets the dark and primary schemes invert it.
- Heading sizes are the `--typography-h1…h6` tokens at the top of `typography.css` (one step per
  level: 4xl, 2xl, xl, lg, base, sm). That block differs from upstream on purpose, as do the
  prose colour tokens beside it; re-apply both after an upstream merge.
- Block subheadings (the `<h3>` under the `<h2>` in text, media and text, columns, cards and two
  images) carry `.subheading`, declared in `typography.css`: the h4 size in medium weight. Restyle
  subheadings there, not in the partials.
- Card titles in the Cards block are `<h3>` elements carrying `.card-heading`, declared in
  `typography.css`: the h4 size. Restyle card titles there, not in the partial.
- `--font-weight-medium: 500` is enabled in `theme.css` (upstream leaves it commented out). A custom font needs a
  500 file in `fonts.css`, or medium falls back to the regular face.
- Heading line height is `--typography-headings-line-height` in `typography.css`, which reads Tailwind's
  `--leading-tight`, set to 1.2 in `theme.css` (Tailwind's own is 1.25). Upstream uses `--leading-tight`
  directly. The `.heading-size-*` classes take it too.
  Size a heading with `heading-size-*`, never `text-*` or `leading-*`: Tailwind's text utilities carry
  their own line height and would override the token.
- Line height is Peak's wiring onto Tailwind's leading scale, in `typography.css`: `--typography-line-height`
  (`--leading-normal`, 1.5) on `body` for body copy, and `--typography-headings-line-height` (`--leading-tight`)
  for headings and anything set at a heading size. A site tunes the line heights by setting `--leading-*` in
  `theme.css`, never by giving these two a number. Before that, body copy took Tailwind's preflight 1.5 on
  `html` and nothing in the kit set it.
- Prose spacing is tokens in `typography.css`, in a `:root` block rather than `@theme`, because the
  `--prose-*` tokens in there are the prose colours that `/site/style` lists as swatches. `--prose-space`
  is the gap between paragraphs and the text around them, and `--prose-list-space`,
  `--prose-list-item-space`, `--prose-list-indent` and `--prose-list-marker-gap` set the list rhythm.
  Text straight inside a prose container takes the smaller of the container's stack spacing and
  `--prose-space`, so a block that renders Bard into a stacked prose container keeps the paragraph
  rhythm, while a tighter container such as the contact details keeps its own.
- Lines, borders and tables read tokens from `colours.css`, never a grey class, so each colour scheme can
  override them: `--divider-colour` (the Divider block), `--border-colour` (the generic border, used by text
  cards and the desktop navigation), and `--table-border-colour`, `--table-header-bg` and `--table-cell-bg`
  (the Table set). Light, Primary and Dark override them, so tables keep readable text on dark backgrounds.
  Use `border-(--border-colour)` for any new bordered element.
  The Pull quote set's quotation marks and author dash use `--quote-mark-colour`: the brand colour, white
  on Primary (where the brand colour vanishes) and 60% brand colour mixed with white on Dark (the brand
  colour alone measured 2.79:1 there).

## Scripts

- `site.js` registers Alpine's collapse and focus plugins and starts Alpine. Focus stays in `site.js`, unlike on
  sites whose header has no focus trap: the mobile navigation uses `x-trap` on every page. Upstream also registers
  morph, which nothing uses; it is uninstalled here, so leave it out after an upstream merge.
- Persist is `resources/js/persist.js`, which the layout loads ahead of `site.js` only where something uses it:
  Peak's toolbar (local only) and Peak SEO's consent banner (`seo:use_consent_banner`). It imports Alpine's core
  and registers the plugin as the module runs, not on `alpine:init`: the banner's inline `alpine:init` listener
  calls `Alpine.$persist` and is registered first, so a plugin registered on `alpine:init` arrives too late.
- Precognition loads with `forms.js`, which the form component pushes, together with the captcha's script.
- `manualChunks` in `vite.config.js` gives only Alpine's core a chunk of its own, shared by `site.js` and
  `persist.js`. Every other package goes with the entry that imports it, so a plugin only some pages need isn't
  in a chunk every page loads. Upstream splits every package into its own chunk; keep ours on merge.

## Images

- `config/statamic-peak-tools.php` makes WebP the Picture tag's only format, so a picture has one `<source>`,
  not a JPEG one beside it that no browser the build targets picks. `default_widths` repeats Peak Tools' own
  nine, because Laravel replaces the whole `picture` key; when Peak Tools changes its defaults, copy them again.
- No kit block shows an image at a fixed size or knows it leads the page, so the kit passes no `:widths` and
  every picture is lazy. A site that has either follows the recipe's Images section, overriding Peak's picture
  partial to pass `widths` through.

## Vendor overrides

- To change what an add-on renders, copy its view into `resources/views/vendor/<package>/` at the same path, which
  Laravel uses in place of the package's, and change only what has to change. Never rebuild it as a view of our own.
  The copy's header names the package version it came from and says how to repeat the changes, and each change is
  marked `{{# Avoca #}}` (or described in the header when it is one line).
- The kit's copies: Peak SEO's `snippets/_seo` (the JSON-ld field through the antlers modifier) and
  `components/_consent_banner` (Peak's `neutral` as `gray-800`, and a revoke date check that no longer breaks the
  script when no date is set). After updating one of those packages, compare its view with the copy and repeat the
  changes. Peak Tools' form handler is used as it ships, with no copy, since Peak Tools 9.3 (`^9.3` in `starter-kit.yaml`).

## Bard sets

- The Buttons set uses `span-lg` inside an article, the width of the text around it. Upstream uses
  `span-md`, which starts the buttons in from the text edge.
- The size field saves its XL option as `2xl`. Pull quote and Video had no `2xl` case, upstream too, so XL
  fell back to `span-md`. They now map it to `span-content`, like Image, HTML and Table.

## Page builder blocks

- Heading fields: every block's heading is `heading`, with `sub_heading` where it has one. Cards (once
  `cards_heading` and `cards_subheading`) and Call to action (once `title`) were renamed to match. Keep these
  names if an upstream merge brings the old ones back. Fields inside a repeated item, such as `card_title`, keep
  their own names.
- Scope: block templates read the block's own fields through `block:` (`{{ block:heading }}`, `{{ if block:align == 'centre' }}`,
  `:image="block:image"`), in conditions, switches and attribute values too. Blocks render inside `{{ page_builder scope="block" }}`,
  and an unscoped read of a key the block lacks falls back to the page, then to anything else in scope such as globals. Statamic
  gives every field in a block's fieldset a key, null when empty, so the risk is a name the fieldset lacks: the Call to action and
  Divider have no `colour_scheme` or `block_margins`, so a page value of either name used to style their section.
  - Pass the block's values into shared partials as parameters: `{{ partial:components/buttons :buttons="block:buttons" }}`, and
    `:colour_scheme="block:colour_scheme" :block_margins="block:block_margins"` on every `page_builder/block` call. A parameter is
    set even when it is null, so nothing falls back, and the partial still works as a text editor set, where the set's own fields
    are in scope.
  - A loop over the block's own replicator, grid, group or assets that reads item fields takes a named scope and reads them through
    it: `{{ block:cards scope="card" }}{{ card:card_title }}{{ /block:cards }}`. Loop variables such as `index`, `last` and
    `total_results` stay unscoped.
  - Text editor loops need no scope inside: `{{ block:article }}{{ partial src="components/{type}" }}{{ /block:article }}`. Every
    item has its own `type`, and each set's partial reads its own fields.
- Call to action: the panel takes a colour scheme class, `scheme-{panel_scheme}`, Primary by default, with
  Dark and Light as options. Its heading, text and buttons use that scheme's tokens, so a Primary button shows
  white with brand-colour text on the Primary panel. The field is `panel_scheme`, not `colour_scheme`, because
  the block wrapper applies `colour_scheme` to the whole section.
- Cards: the buttons sit at the foot of each card (`mt-auto`), level across a row, and the image, title
  and text are stacked (`stack-6`, `stack-4`). The card text article is no longer `contents`.
- Form: the block (`page_builder/_form`) holds the heading, text and contact details; the form itself is Peak's form
  component, `components/_form`, kept as close to Peak's as it can be. Its changes, listed in its header: it fills the
  `critical_css` section and pushes `forms.js` and the captcha's script; it renders the captcha and seeds
  `captcha-response` in `x-data`, because Precognition only submits the keys a form starts with (without it the token
  never reached the server), and resets Turnstile once a token is used, as each works once; required markers and errors use `--form-error`; the consent label is for screen
  readers only; and the button reads `strings.form_send` (Send message), kept in every language's `strings.php` when an
  upstream merge removes it, since without Forms Pro Statamic's `form_button_label` is always Submit. When an upstream merge changes Peak's component, take theirs and repeat those changes.
  The heading field is `heading`, labelled Heading, like the other blocks. The template used to read
  `title`, so the heading never showed, and the contact page content moved from `title` to `heading` with the fix.
  The heading and text sit together in a `header` (`gap-2`), and the form column is `stack-8`.
  Required markers and inline errors use `--form-error` from `colours.css`: red on Default and Light, white on
  Primary and a light red on Dark, so they stay readable on every scheme. The consent link hover uses
  `--btn-inline-hover-text` for the same reason, and the success message uses `heading-size-6`.
- Form IDs are the field handles, as upstream Peak's are, in the field views and the form component alike, with one
  `#summary`. Two forms on one page would share IDs; no kit page has two.
- Success message and Thank-you page: both are in a form's settings. Peak Tools adds the required Success message
  (Fields); `AppServiceProvider::bootFormRedirects()` adds the optional Thank-you page (After submission, its own
  section because sections are keyed by name) and returns it through `Form::redirect()`, which Statamic checks first
  on a successful submission. Peak Tools' handler follows the redirect. Statamic has no redirect setting of its own.
- Form emails: the contact form's emails are Peak Tools' `peak_email` connection, whose views live in Peak Tools
  (`peak-tools-email::form`), with each email's text in its Body. The kit has no `resources/views/email` and no
  `form_email_config` fieldset, though upstream still ships both unused: leave them out after a merge, with the
  `form_mail_*` strings.
- Forms 2 (Statamic 6.44): forms live in `resources/forms/{handle}.yaml` with their fields and email connections; there
  are no form blueprints. The field views are named for the Forms 2 types. Statamic looks for a view named after a
  field's underlying fieldtype (`textarea`, `select`, `radio`, `text`…) before the Forms 2 name, so never add a view
  under a Forms 1 name, or an upstream merge's: it would draw every Forms 2 type built on it. Upstream's
  `time.antlers.html` (v22.6.0) is one: leave it out, as `time_picker` covers it.

## Site guidance and the AI block catalogue

- `resources/site/blocks/<handle>.md` and `resources/site/sets/<handle>.md` are the default guidance for each block
  and set: description, When to use, When not to use and Notes for AI. Sites edit their own copies.
- `resources/site/design.md` holds the rules every block shares, such as colour schemes, spacing and headings.
- `resources/site/facts.md` holds the facts a site's pages may state, each with its source, for agents writing copy as
  avocadesign/statamic-tools' `recipe/facts.md` says. Keep its sections in step with the ones that file names.
- `resources/site/catalogue.md` is generated by `php please avoca:site:catalogue` from avocadesign/statamic-tools. Never
  edit it by hand: after changing a fieldset or a guidance file, regenerate it and commit it with the change.
- Placeholder text from a stub never reaches the catalogue, so an unwritten section is left out.

## Agency and prototype

- `AGENCY` in `.env` names the company running the project: a folder in `public/agencies` holding its
  `agency.json` (name and link) and logos: `logo.svg`, `logo-dark.svg` and `logo.png` for email. The install
  asks for it (`setAgency()`, or `AVOCA_AGENCY` for a script). Its logo stands in
  on form emails (copied to the images container as `form-mail-logo.png`, the Configuration
  global's Form mail logo) and in the site header
  (`components/_logo`) until the client's arrives, and signs the prototype. The control panel keeps Statamic's own
  logo (`config/statamic/cp.php`). Peak's logo is gone from the kit;
  keep it out after an upstream merge. Honest Design has a placeholder logo until its own arrives.
- `prototype/` is an empty discovery prototype: version 1 as content only, `data.js`, `pages.js` and `version.json`.
  Avoca Tools (v0.1.22 on) serves it at `/prototype`, on for local and staging unless `PROTOTYPE_ENABLED` says
  otherwise, with its interface, sign-in and helpers, and draws the pages with the site's real CSS. Decisions aren't
  written into `data.js`: with feedback on, the team raises them from reviewers' comments on the pages. The kit no longer
  ships a controller, middleware, config, routes, sign-in view or test for it: don't bring them back after an upstream
  merge, because a site with its own `PrototypeController` keeps serving that copy instead of the add-on's.
