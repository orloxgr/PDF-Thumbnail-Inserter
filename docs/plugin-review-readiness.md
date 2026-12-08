# Manual WordPress plugin review before submission

Use this reference for a requested full plugin audit, release-readiness review or response to WordPress.org findings. Ordinary focused edits do not require a complete submission audit. Apply each item to the actual architecture, bootstrap context and supported versions. Automated findings are evidence to investigate, not proof of either correctness or a violation.

## Establish the artifact and finding ledger

- Identify the exact submitted ZIP, version, SHA-256, assigned directory slug and source commit. A review of an older ZIP is not a review of the current checkout.
- For every finding, record the rule, file/line, actual data flow, affected contexts, remediation and executed proof. Search all shipped first-party paths for the same cause; do not fix only the examples in the email.
- Mark items applicable, inapplicable with evidence, or blocked. Keep tool warnings/errors visible. Approval, a clean exit code, and green existing tests do not replace manual review.
- Preserve existing user changes and stable public identifiers. If storage corruption is reported, compare tracked bytes against verified Git objects, preserve salvaged originals, and validate the test environment before trusting results. A clean `git status` can miss corruption with unchanged size/timestamps.

## Core includes and bootstrap

- Inventory every runtime `require`/`include`. Do not manually bootstrap WordPress through `wp-load.php`, `wp-config.php` or `wp-blog-header.php` in shipped plugin endpoints. Test harnesses that explicitly bootstrap isolated WordPress must be excluded from the ZIP.
- Identify the symbol needed from each core helper file and whether the real entry point already loads it. Remove unused/redundant includes. Core files already loaded during normal bootstrap should not be re-included to use their functions.
- Admin helper APIs can legitimately be absent on frontend, cron, CLI or programmatic requests. Where a helper is necessary, guard the required function/class, use `require_once` for its documented helper file, then actually use that API. Do not remove a required dependency merely because an AJAX/admin test preloads it.
- Guard every newer API used on older supported cores; the presence of a different related function is not a substitute for checking the symbol called. Exercise the minimum core and the real entry points.

## Output-buffer lifetimes and HTML enhancement

- Inventory all `ob_start()` calls, including local HTML/SVG renderers. Each owned buffer needs a matching close in the same logical scope. Use `try/finally` where rendering or hooks can throw. Test successful rendering, exceptions, nested buffers, cleanup and preservation of pre-existing buffers.
- Do not open a plugin response buffer on an early hook and rely on shutdown to close it. Use the standard template enhancement buffer on WordPress 6.9+ when it is available and appropriate. Confirm actual core behavior, not only the presence of its hook name.
- Core enhancement is optional and integrations can opt out. Do not force its decision or silently remove an existing feature. If compatibility requires a local scoped adapter, explain its buffering cost, preserve template loading semantics, and test that path with the actual integration and minimum supported core. Avoid speculative chains of fallbacks.
- Core enhancement callbacks run inside PHP output handlers: do not print or start another buffer inside those callbacks. Trace nested render helpers too. Prefer supported HTML APIs for structural changes; justify architecture-specific handling and test untouched markup.
- Discard incomplete renderer output when propagating an exception. Do not close a caller's pre-existing buffers or swallow the original error to claim success.

## Plugin assets, remote services and URL checks

- Load plugin-owned JS/CSS through registration/enqueue APIs on the appropriate hook. Use inline script/style APIs with the correct handle, dependencies, ordering and JSON context. Verify frontend, admin/editor and standalone endpoint behavior where relevant.
- Distinguish plugin-created asset tags from an optimizer transforming tags already emitted by another component. Trace ownership and the actual output path before changing code.
- Inventory actual outbound HTTP calls, embeds, script/style/image/font URLs and runtime downloads. Reuse WordPress core libraries; bundle distributable assets when required by directory policy. Verify legitimate service integrations against current guidelines and document their purpose, data, account requirements, terms/privacy and consent requirements.
- A domain in a matching list, documentation or test fixture is not itself a network request. Trace consumers and, where useful, capture actual requests. Do not remove necessary detection logic or disguise domains merely to quiet a heuristic.
- Verify public metadata, source, service terms/privacy and donation URLs with real responses and redirects. Distinguish a genuine 404 from an unsupported HEAD request, challenge or regional redirect. Do not claim a link works without verification.

## Paths, generated data and file operations

- Resolve plugin paths/URLs from the bootstrap file using WordPress APIs; use the appropriate uploads/content APIs for generated data. Test relocated content/uploads and multisite where supported. Do not confuse filesystem paths with URLs.
- `ABSPATH`, content/plugin constants and native file functions are not categorically forbidden. Determine whether each use is a legitimate core helper, drop-in/bootstrap contract or an avoidable hardcoded plugin/storage assumption.
- Do not store mutable user/runtime data in the plugin directory: updates replace it. Inventory every writer, copy, rename, delete, backup, temporary file and executable-file operation, including wrappers and failure paths.
- Use suitable data storage and filesystem APIs for the execution context. For generated media, prefer WordPress upload/attachment APIs. Check canonical containment, traversal/symlinks, ownership, permissions, atomicity, concurrency, partial writes and cleanup. A change of API name alone does not establish safety.
- Configuration/drop-in management needs an explicit supported contract, authorization and safe failure behavior. Do not create web-readable credential backups, temporary executable PHP or runtime secret PHP files to work around an update. Do not blindly move sensitive data into publicly readable uploads.

## Escaping, JSON and complete document responses

- Trace input validation/sanitization and escape dynamic values at the final sink for HTML text, attributes, URLs, CSS/JS and allowed markup. Stored options and previously sanitized values still require output-context handling. Unslash only data actually slashed by WordPress; do not blindly unslash `$_FILES`.
- For plugin fragments, use a narrow HTML schema or directly escaped fixed templates that preserve required behavior. Check hostile attributes/protocols and preservation of responsive images, canvases and SVG geometry where used.
- For JSON embedded into an HTML script context, use WordPress script APIs and encoding that cannot terminate the script element (including appropriate JSON_HEX flags where needed). Test a payload containing `</script>`. An HTTP JSON response has a different context; do not copy inline-HTML rules mechanically.
- A complete cached HTML response is not a post-content fragment. Do not run a full page through `esc_html()` or `wp_kses_post()` and destroy valid document/script/style/CSP markup. Verify its producer, cache population authorization, cache keys/variants, canonical owned paths, strict filenames/extensions, access rules, content type and serving boundary. Path validation alone does not prove trustworthy content.
- If a scanner cannot model a valid whole-document sink, keep the specific finding and provenance proof visible for review. Do not invent an escaping wrapper or register a custom escaper solely to hide it. Respect the user's annotation-free requirements; do not add `phpcs:ignore`, exclusions or lower thresholds to manufacture a clean result.

## Shared identifiers, options and concurrency

- Inventory plugin-owned global functions/classes/namespaces/constants, options/transients/cache keys, hooks/cron/AJAX/nonce/REST identifiers and JS globals. Use a distinctive plugin prefix; avoid reserved WordPress global prefixes. Existing public identifiers may need aliases or migration rather than a blanket rename.
- A variable passed to an option/transient API is not proof of a missing prefix. Follow every producer/helper/constant and record concrete possible keys. Test dynamic suffix bounds and ownership. Likewise, a constant or helper name is not proof that its produced value is prefixed.
- `function_exists`/`class_exists` wrappers do not resolve collisions in plugin-owned declarations. Distinguish legitimate shared-library and WordPress drop-in contracts from collision-hiding guards.
- Do not ban or replace `add_option()` merely to avoid a warning. Options API operations and dedicated lock tables have different atomicity, expiry, ownership, cache and cleanup behavior. Change storage/locking only with an architectural reason and concurrency tests. Specify autoload behavior deliberately for applicable supported versions.

## Identity, exact ZIP checks and reporting

- Use the slug actually assigned by the review team. Match the plugin header text domain, every PHP/JS gettext call, block textdomain and catalogue paths to it. Check header/readme display names, folder, version fields and packaging consistency.
- Do not rename stored block names, shortcode aliases, option keys, public hooks/classes or attachment metadata just because the distribution slug changed. Test an upgrade from the actual previous published ZIP, including manual folder transitions when applicable.
- Build the runtime-only ZIP through the existing reproducible packaging process. Exclude skills, tests, development tools, metadata, temporary artifacts and secrets. Verify exact source bytes, structure, install/activate/upgrade/deactivate behavior, settings and file preservation.
- Run repository checks, applicable WPCS/static compatibility checks, and Plugin Check on the exact installed/active ZIP with correctly initialized runtime coverage. Exercise meaningful browser/server flows with WP_DEBUG, inspect diagnostics, and identify unexecuted tests. Scan artifacts and tracked source for secrets/private infrastructure without publishing sensitive values.
- For each closed finding, retain the executed evidence. Record remaining limitations honestly and respect the release gate. Do not infer publication, reviewer approval or email authorization from passing tests. Submission and reply are separate actions requiring the user's authorization.

## Primary references

- [Directory guidelines](https://developer.wordpress.org/plugins/wordpress-org/detailed-plugin-guidelines/)
- [Plugin directories](https://developer.wordpress.org/plugins/plugin-basics/determining-plugin-and-content-directories/)
- [Enqueue APIs](https://developer.wordpress.org/reference/functions/wp_enqueue_script/)
- [Escaping](https://developer.wordpress.org/apis/security/escaping/)
- [Internationalization](https://developer.wordpress.org/plugins/internationalization/how-to-internationalize-your-plugin/)
- [Template enhancement buffer contract](https://developer.wordpress.org/reference/hooks/wp_template_enhancement_output_buffer/)
- [Plugin Check](https://wordpress.org/plugins/plugin-check/)
