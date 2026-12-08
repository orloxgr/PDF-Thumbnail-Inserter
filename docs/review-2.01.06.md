# WordPress.org review corrections — 2.01.06

The reviewer assigned `svedgfosa-pdf-thumbnail-inserter-featured-images` and reported redundant core includes, an unclosed listing output buffer and the earlier text-domain mismatch. This release addresses the actual loading/lifetime/identity behavior throughout the distributed plugin, while retaining WordPress 6.0/PHP 7.4 support and public/stored APIs. [Machine-readable report](review-2.01.06.json), [exact ZIP manifest](release-manifest-2.01.06.json) and [commands/full outputs](evidence/review-2.01.06/).

## Findings and implemented corrections

| Finding | Cause and correction | Executed evidence |
| --- | --- | --- |
| Unused core includes | `class-admin.php` used core-loaded wp_get_image_editor but included admin image helpers. Preview storage did not use admin file/media helpers. Browser upload did not use the media include; core media.php was already bootstrapped. Remove those includes; conditionally load image metadata/upload helper APIs only when their actual symbols are absent. | A fresh frontend request starts without admin image/file/media APIs. The environment check does not load image.php; publishing real image metadata loads and uses image.php while file/media stay absent. Nine assertions, plus actual AJAX upload/server generation tests. |
| Listing buffer remained open until shutdown | `start_listing_output_buffer` opened a shared request buffer on template_redirect without a paired close. It now registers core enhancement when both APIs exist and the core decision permits it. Legacy core and actual Elementor opt-out use a local template adapter via template_include/load_template, with explicit finally cleanup. | 65 assertions across WP 6.0, WP 7.1.5 with Elementor, and a fresh WP 7.1.5 without Elementor: real core buffer, normal/nested/throwing templates, preserved caller buffers, discarded partial output, disabled setting and actual opt-out. |
| Local renderer cleanup | Card/grid/SVG buffers had a normal-return close but hooks could throw before it. Every local renderer now closes its buffer in finally. | Real KSES and translation-hook exceptions leave no partial output or leaked buffers. |
| Assigned slug differs from text domain | The review team assigned the longer slug after 2.01.05. Update all PHP/JS gettext domains, catalogue paths, block textdomain and package folder to the assigned value. | Real MO/JIT/local catalogue/locale-switching tests, metadata/package checks and Plugin Check on the exact renamed installed ZIP. |

WordPress 6.9+ enhancement is optional. Elementor 4.4.1 actually opts out, so simply switching to the new core hook would lose the WGL listing enhancement. The adapter leaves the core opt-out unchanged and explicitly buffers only its selected-template render scope, rather than opening a separate response-lifetime buffer at template_redirect. This compatibility path still buffers a complete template while the optional listing feature is enabled. It passes the selected template to the normal WordPress load_template environment; no theme or production files are modified. The existing matcher remains specific to supported WGL listing markup, not a general HTML transformation engine.

## Verification

All 53 final release checks passed. Plugin Check 2.2.0: **0 errors / 0 warnings**, all 36 default checks including five correctly initialized runtime checks. Annotation-free WPCS escaping/input/nonces/file-function checks: **0 errors / 0 warnings**. No ignores, custom escaper registrations, lowered thresholds or findings exclusions were added.

Native matrix: 1,116 assertions with/without Imagick, plus 62 WordPress output-security assertions, 65 buffer-lifecycle assertions, nine core-dependency assertions, 33 actual Elementor Pro skin assertions and 37 real HTTP maintenance assertions. Lock/deletion/query/upload/viewer/translation suites passed. Fresh install/deactivate/uninstall/reinstall: 59 assertions. Actual downloaded published 2.01.05 ZIP to the final folder/version, including removal of the inactive old folder: 75 assertions preserving settings, original PDFs, generated previews, ownership and stored shortcode/block content.

An additional real TheGov 2.0.20 category request passed 13 assertions with the feature off/on: the actual theme template renders the post, inserts one browser-only preview, prints its assets and preserves PDF bytes/metadata. The same test ran against the downloaded published 2.01.05 ZIP (13 baseline assertions), then restored/verified active 2.01.06. The theme logs two unset-logo warnings with the feature off and eight diagnostics with it on (including its dereference of a false image-source result). Both sets reproduce exactly with the published baseline. No PDF plugin runtime diagnostics were emitted; the vendor diagnostics are visible in both full outputs and are not suppressed or claimed fixed.

71 syntax checks, six Node suites, PHPStan level 5/seven negative contract probes, and PHPCompatibilityWP 7.4–8.4 passed. Executed environments are in the report. Source-to-upstream PDF.js verification and npm advisory lookup passed. Tracked-source, extracted-ZIP and Git-history secret scans and the ZIP private-infrastructure inspection were clean.

Initial setup attempts exposed missing/recovered old lab copies and an already-active install warning; setup now inspects actual activation state. The first buffer test used a shortcode in a context that intentionally suppresses it; that fixture was corrected. Actual Elementor opt-out was then discovered and covered. The first Plugin Check flagged the newer core decision function without its own function_exists guard; the exact symbol now has a guard too, and the final check is clean. Initial evidence remains visible; none was dismissed using exclusions.

## Recovery and reusable review guidance

The user confirmed disk failure/salvage. Eight damaged tracked files were preserved and restored from the verified prior commit, including three byte mismatches initially hidden by unchanged file metadata. git fsck completed with exit 0; both WordPress cores and the installed Plugin Check/SQLite integration verified against official checksums. The damaged/untracked old test orchestration was rebuilt. Recovery backups and local/private configuration are excluded from Git and the ZIP.

The supplied UltraCache history was separately mapped against the installed skills. Existing general rules had not been applied sufficiently, and specific gaps were added through [manual review guidance](plugin-review-readiness.md), [coverage/lessons](wordpress-review-lessons.md), repository/global plugin-development skill references, directory-skill routing and AGENTS.md. All three skill structures validated. The private email history and personal details are not reproduced.

## Limits and follow-up

No new full-browser visual session was run; the previously documented editor iframe limitation remains. Complete WGL theme visual acceptance was not repeated, although real template/buffer and Elementor skin paths were executed. WordPress 7.2 was not rerun; the official version API offered 7.1.5 at verification time, and Tested up to remains 7.1. PHP 7.4.27/8.2.30 were executed; the broader range was checked statically. No production site was modified.

Manual older-GitHub upgrade: deactivate the old folder, install/activate this ZIP, verify settings/content/previews, then remove the inactive old copy. The assigned WordPress.org slug is now reflected in the code, but this release does not upload the pending directory submission or send an email. Upload the final ZIP in that existing submission and reply in the original review thread. The published release-verification.json verifies remote commit/tag and re-downloaded ZIP source identity.

ZIP SHA-256: `7d4d66de65df9d60874a8e67e71d082230d20cf3464d084194b908faec5c4ba7`.
