<laravel-boost-guidelines>
=== foundation rules ===

# Laravel Boost Guidelines

The Laravel Boost guidelines are specifically curated by Laravel maintainers for this application. These guidelines should be followed closely to ensure the best experience when building Laravel applications.

## Foundational Context

This application is a Laravel application running on PHP 8.4. You are an expert with the Laravel ecosystem. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If the user doesn't see a frontend change reflected in the UI, it could mean they need to run `npm run build`, `npm run dev`, or `composer run dev`. Ask them.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

## Replies

- Be concise in your explanations - focus on what's important rather than explaining obvious details.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists (settled decisions, non-obvious traps, standing constraints). Framework and package guidelines that only apply to specific paths (testing, frontend, components) also live there, under `.ai/rules/boost` — this is not just recorded decisions, it is load-bearing guidance you have not seen inline. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.
- Record durable rules with `record-rule` so the next agent or teammate inherits them instead of working them out again. Pass a `glob` (e.g. `app/Http/Controllers/**`), a short `title`, and a few-line `note`. Always use `record-rule`, never your native memory or notes tool — native memory is personal and session-scoped; only `.ai/rules` is shared with the team and persists in the repo.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.

=== tests rules ===

# Test Enforcement

- Every change must be programmatically tested. Write a new test or update an existing test, then run the affected tests to make sure they pass.
- Run the minimum number of tests needed to ensure code quality and speed. Use `php artisan test --compact` with a specific filename or filter.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

## Vite Error

- If you receive an "Illuminate\Foundation\ViteException: Unable to locate file in Vite manifest" error, you can run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

=== livewire/core rules ===

# Livewire

- Livewire allow to build dynamic, reactive interfaces in PHP without writing JavaScript.
- You can use Alpine.js for client-side interactions instead of JavaScript frameworks.
- Keep state server-side so the UI reflects it. Validate and authorize in actions as you would in HTTP requests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== phpunit/core rules ===

# PHPUnit

- This application uses PHPUnit for testing. All tests must be written as PHPUnit classes. Use `php artisan make:test --phpunit {name}` to create a new test.
- If you see a test using "Pest", convert it to PHPUnit.
- Every time a test has been updated, run that singular test.
- When the tests relating to your feature are passing, ask the user if they would like to also run the entire test suite to make sure everything is still passing.
- Tests should cover all happy paths, failure paths, and edge cases.
- You must not remove any tests or test files from the tests directory without approval. These are not temporary or helper files; these are core to the application.

## Running Tests

- Run the minimal number of tests, using an appropriate filter, before finalizing.
- To run all tests: `php artisan test --compact`.
- To run all tests in a file: `php artisan test --compact tests/Feature/ExampleTest.php`.
- To filter on a particular test name: `php artisan test --compact --filter=testName` (recommended after making a change to a related file).

=== template rules ===

# Guest Invitation Template & Design System Guidelines

When creating or modifying guest invitation templates (`resources/views/guest/templates/{slug}/`), all templates MUST strictly support the **Live Visual Builder (WYSIWYG)** and **Dynamic Design System**:

1. **Direct In-Place WYSIWYG Builder Attributes (`data-builder-*`)**:
   - **Direct Couple Model Fields**: Any direct model attribute must be tagged with `data-builder-field="{attribute_name}"`:
     - `groom_name`, `groom_nickname`, `groom_parents`, `groom_instagram`
     - `bride_name`, `bride_nickname`, `bride_parents`, `bride_instagram`
     - `cover_title`, `greeting_badge`
     - `quote_arabic`, `quote_content`, `quote_source`
     - `venue_name`, `venue_address`
   - **Modular Section Parts**: Titles, subtitles, and descriptions of modular sections must have `data-builder-section="{section_key}" data-builder-part="{title|subtitle|content}"`:
     - Example Title: `<h2 data-builder-section="events" data-builder-part="title">{{ $couple->getSectionTitle('events', 'Rangkaian Acara') }}</h2>`
     - Example Subtitle: `<p data-builder-section="events" data-builder-part="subtitle">{{ $couple->getSectionSubtitle('events', 'Save The Date') }}</p>`
     - Example Content / Description: `<p data-builder-section="events" data-builder-part="content" data-multiline="true">{{ $couple->getSectionContent('events', 'Merupakan suatu kehormatan...') }}</p>`
   - **Multi-line Text**: Add `data-multiline="true"` on elements that contain paragraphs or descriptions (e.g. quote content, stories, descriptions) so Enter creates a line break instead of blurring.
   - **Section Root Wrappers**: The root DOM element of every section must have `data-builder-section="{section_key}"` (without `data-builder-part`) so the visual builder can automatically inject the floating section visibility toolbar (`🏷️ [Section Name] | 👁️ Sembunyikan`).
   - **In-Place Photo Upload Containers**: Tag photo containers with `data-builder-photo="{couple_photo|groom_photo|bride_photo}"` so the builder engine can overlay the "📸 Ganti Foto" button.

2. **Dynamic Database Fields & Null-Safe Fallbacks**:
   - **Bride Profile**:
     - Full Name: `{{ $couple->bride_name }}`
     - Nickname: `{{ $couple->bride_nickname }}`
     - Parents / Family: `@if($couple->bride_parents) {{ $couple->bride_parents }} @endif`
     - Instagram: `@if($couple->bride_instagram)` link `<a id="bride-instagram-link" href="https://instagram.com/{{ $couple->bride_instagram_clean }}" target="_blank" rel="noopener">` displaying `{{ '@' . $couple->bride_instagram_clean }}`
     - Profile Photo: `{{ $couple->bride_photo_url }}`
   - **Groom Profile**:
     - Full Name: `{{ $couple->groom_name }}`
     - Nickname: `{{ $couple->groom_nickname }}`
     - Parents / Family: `@if($couple->groom_parents) {{ $couple->groom_parents }} @endif`
     - Instagram: `@if($couple->groom_instagram)` link `<a id="groom-instagram-link" href="https://instagram.com/{{ $couple->groom_instagram_clean }}" target="_blank" rel="noopener">` displaying `{{ '@' . $couple->groom_instagram_clean }}`
     - Profile Photo: `{{ $couple->groom_photo_url }}`
   - **Couple & Cover Photo (Together)**:
     - Use `{{ $couple->couple_photo_url }}` for opening cover screens, hero banners, and couple portraits.
   - **Event & Venue Details**:
     - Wedding Date: `{{ $couple->wedding_date?->translatedFormat(...) }}`
     - Cover Title: `{{ $couple->cover_title_text }}`
     - Hero Greeting Badge: `{{ $couple->greeting_badge_text }}`
     - Venue: `{{ $couple->venue_name }}`, `{{ $couple->venue_address }}`, `{{ $couple->maps_url }}`, `{{ $couple->venue_lat }}`, `{{ $couple->venue_lng }}`
   - **Quotes & Holy Scripture**:
     - Arabic/Original: `{{ $couple->quote_arabic_text }}`
     - Content/Translation: `{{ $couple->quote_content_text }}`
     - Source: `{{ $couple->quote_source_text }}`

3. **Dynamic Theme Engine, CSS Variables & Typography**:
   - In `show.blade.php`, always load Google Fonts covering all customizer options:
     `Alex Brush`, `Cinzel`, `Cormorant Garamond`, `Great Vibes`, `Montserrat`, `Parisienne`, `Playfair Display`, `Plus Jakarta Sans`, `Sacramento`.
   - Bind `:root` dynamic variables to `$couple->theme`:
     - `--c-rose: {{ $couple->theme?->primary_color ?? '#d87a88' }};`
     - `--c-bg-pink: {{ $couple->theme?->secondary_color ?? '#fdf2f5' }};`
     - `--c-blue: {{ $couple->theme?->accent_color ?? '#537a99' }};`
     - `--font-script: '{{ $couple->theme?->font_family ?? 'Great Vibes' }}', cursive;`
     - `--font-serif: '{{ $couple->theme?->font_family ?? 'Playfair Display' }}', serif;`
   - Map template color utility classes with `!important` to the CSS variables so live color pickers update components in real-time at 60fps without reload.

4. **Cover Screen Bypass in Builder Mode**:
   - In `_cover.blade.php`: Always include `@if(!empty($isBuilder)) style="display: none !important;" @endif` so the opening envelope does not block the visual builder when the couple opens the editor.

5. **Modular Section Architecture (Enable/Disable & Custom Content)**:
   - Every modular section MUST check `$couple->hasSection('section_key')`:
     - `quote`: `@if($couple->hasSection('quote'))`
     - `story`: `@if($couple->hasSection('story') && !empty($couple->story))`
     - `countdown`: `@if($couple->hasSection('countdown'))`
     - `events`: `@if($couple->hasSection('events') && $couple->events->isNotEmpty())`
     - `location`: `@if($couple->hasSection('location') && ($couple->venue_name || $couple->venue_address || $couple->maps_url || ($couple->venue_lat && $couple->venue_lng)))`
     - `gallery`: `@if($couple->hasSection('gallery') && $couple->galleryPhotos->isNotEmpty())`
     - `video`: `@if($couple->hasSection('video'))`
     - `gift`: `@if($couple->hasSection('gift') && $couple->giftAccounts->isNotEmpty())`
     - `rsvp`: `@if($couple->hasSection('rsvp'))`
     - `guestbook`: `@if($couple->hasSection('guestbook'))`
     - `footer`: `@if($couple->hasSection('footer'))`
     - `music`: `@if($couple->hasSection('music') && !empty($couple->music_url))`
   - Dynamic Titles, Subtitles & Content:
     - Title: `$couple->getSectionTitle('section_key', 'Default Title')`
     - Subtitle: `$couple->getSectionSubtitle('section_key', 'Default Subtitle')`
     - Content / Description: `$couple->getSectionContent('section_key', 'Default Content')`

6. **Subviews & Livewire Components**:
   - Organize complex sections into clean modular subviews: `_cover.blade.php`, `_hero.blade.php`, `_quote.blade.php`, `_profile.blade.php`, `_countdown.blade.php`, `_events.blade.php`, `_story.blade.php`, `_timeline.blade.php`, `_video.blade.php`, `_map.blade.php`, `_gallery.blade.php`, `_gift.blade.php`, `_rsvp.blade.php`, `_guestbook.blade.php`, `_footer.blade.php`.
   - Embed Livewire components for interactive forms:
     `@livewire('guest.rsvp-form', ['couple' => $couple, 'guestName' => $guestName])`
     `@livewire('guest.guestbook-form', ['couple' => $couple, 'guestName' => $guestName])`

=== monetization & tier rules ===

# Feature Gating & Tier Consultation Rule

1. **Mandatory Consultation on New Features**:
   - Whenever creating ANY new feature in the application, the AI Agent MUST ALWAYS consult the user:
     *"Who can access this feature and how full can each tier (Free, Bronze, Silver, Gold VIP) access it?"*
2. **Admin Dynamic Control Requirement**:
   - Every tier permission or quota limit MUST be configurable dynamically by the Admin via the app (`plan_tiers` database table and Admin Plan Tier settings UI). Never hardcode tier restrictions directly in feature code without a corresponding column and toggle/field in `PlanTier`.
3. **White-label & Watermark Policy**:
   - Free, Bronze, and Silver tiers CANNOT remove the TemanHidup watermark badge.
   - Only Gold / VIP tier can remove the watermark badge (`can_remove_watermark = true`).

=== branding & identity rules ===

# Brand Identity Rule

- **Brand Name**: The platform is exclusively named **TemanHidup**.
- **Rebranding Mandate**: The legacy name "NikahYuk" is completely and permanently rebranded.
- **Strict Prohibition**: NEVER mention, display, or refer to "NikahYuk" anywhere in views, code, documentation, comments, meta tags, or responses. Always use **TemanHidup** exclusively.

</laravel-boost-guidelines>
