# Svedgfosa PDF Thumbnail Inserter & Featured Images — current readiness

## Version 2.01.06 — reviewer findings resolved

Use the assigned `featured-images` slug/text domain, remove redundant core includes and close all owned buffers explicitly. Native tests cover actual core enhancement, the Elementor opt-out, legacy templates, exception cleanup and frontend helper dependencies. Plugin Check and annotation-free WPCS: **0 errors / 0 warnings**. No WordPress.org upload or email has been sent.

- [Findings, corrections, all checks and limits](review-2.01.06.md), [machine-readable results](review-2.01.06.json), [Plugin Check](plugin-check-2.01.06.json), [manifest](release-manifest-2.01.06.json) and [evidence](evidence/review-2.01.06/).
- [Reusable review guidance](plugin-review-readiness.md) and [skill coverage lessons](wordpress-review-lessons.md).

## Version 2.01.05 — distinctive directory identity

Adopt the owner-selected Svedgfosa name, distribution folder and text domain while retaining stored content, settings and public APIs. The exact renamed ZIP passes Plugin Check and annotation-free WPCS with **0 errors / 0 warnings**, native regressions and the real transition from the published 2.01.04 package. WordPress.org slug reservation/upload remain pending; this GitHub release does not constitute directory approval.

- [Changes, executed checks, manual folder upgrade and limits](rebrand-2.01.05.md).
- [Machine-readable report](rebrand-2.01.05.json), [Plugin Check](plugin-check-2.01.05.json), [manifest](release-manifest-2.01.05.json) and [evidence](evidence/rebrand-2.01.05/).

## WordPress 7.2-RC3 compatibility — 26 November 2026

The unchanged published **2.01.04** passes the executed RC3 native, HTTP, browser-preview and lifecycle checks, including actual core/database upgrade from WordPress 7.1.5. Plugin Check and annotation-free WPCS: **0 errors / 0 warnings**. Full visual Gutenberg/inspector acceptance remains incomplete because the available browser's editor iframe is blank even with the target plugin inactive. This is an RC assessment; `Tested up to` and release artifacts remain unchanged.

- [Field-guide comparison, results, console warnings and limits](wordpress-7.2-compatibility.md).
- [Machine-readable assessment](wordpress-7.2-compatibility.json) and [evidence](evidence/wordpress-7.2-RC3/).

## Version 2.01.04 — annotation-free security checks

**0 runtime PHPCS suppressions. WPCS security/file-function checks and Plugin Check: 0 errors / 0 warnings.** Real WordPress KSES, escaped SVG templates, individual upload-field validation, managed OS locks and atomic WordPress filesystem publication replace the annotated paths. The earlier clean tool reports honored existing annotations; only this release additionally enforces annotation-free checks.

- [Findings, concrete fixes, complete checks and limits](security-2.01.04.md).
- [Machine-readable results](security-2.01.04.json), [Plugin Check](plugin-check-2.01.04.json), [manifest](release-manifest-2.01.04.json) and [evidence](evidence/security-2.01.04/).

## Version 2.01.03 — Elementor Posts PDF thumbnails

**Plugin Check: 0 errors / 0 warnings.** Correct the built-in Elementor Pro Posts/Archive Posts image-control path that rejects virtual PDF IDs. All six real skins and both saved/browser-only media paths are verified; the exact ZIP passes the existing native matrix and fresh/published-upgrade lifecycle.

- [Cause, correction, executed checks and deployment limits](elementor-posts-2.01.03.md).
- [Machine-readable results](elementor-posts-2.01.03.json), [Plugin Check](plugin-check-2.01.03.json), [manifest](release-manifest-2.01.03.json) and [evidence](evidence/elementor-2.01.03/).

## Version 2.01.02 — modular PHP architecture

**Plugin Check: 0 errors / 0 warnings.** Eighteen focused subsystems, a shared request-state object and a compatible public facade replace the monolithic implementation. The exact 250-file ZIP passes the two-version native/HTTP/concurrency matrix, fresh lifecycle and actual 2.01.01 upgrade.

- [Architecture, implementation, executed checks and limits](modular-refactor-2.01.02.md).
- [Machine-readable results](modular-refactor-2.01.02.json), [Plugin Check](plugin-check-2.01.02.json), [manifest](release-manifest-2.01.02.json) and [evidence](evidence/modular-2.01.02/).

## Version 2.01.01

**Plugin Check: 0 errors / 0 warnings.** Both readmes use only the requested plain-text development/changelog references. Source/build details are in development.txt, which is included alongside readme.txt and changelog.txt in the 230-file plugin ZIP. README.md remains outside the ZIP and its version/author/license banner is removed.

- [Current layout, executed checks and limits](readme-2.01.01.md).
- [Machine-readable scope/results](readme-2.01.01.json), [Plugin Check](plugin-check-2.01.01.json) and [manifest](release-manifest-2.01.01.json).

## Documentation separation 1.11.52

**Plugin Check: 0 errors / 0 warnings.** Development checks and history now live in `development.txt` / `changelog.txt`. The WordPress.org ZIP excludes README.md and development documentation. Current tracked files, the exact ZIP and Git history have clean redacted Gitleaks scans plus manual endpoint/deployment review.

- [Changes, privacy review, checks and limits](documentation-1.11.52.md).
- [Exact installed-ZIP Plugin Check](plugin-check-1.11.52.json), [manifest](release-manifest-1.11.52.json) and [checkpoint](documentation-1.11.52.json).
- [Secret-scan, source-provenance, syntax and analysis evidence](evidence/documentation-1.11.52/).

## Directory preparation 1.11.51

**Plugin Check: 0 errors / 0 warnings.** This documentation/artwork release adds direct source/build references to `readme.txt` and the selected WordPress.org text-document icon. Its PHP behavior and all distributed assets/blocks match the 1.11.50 functional baseline; only version metadata changes in PHP.

- [Current changes, executed checks and verification limits](directory-preparation-1.11.51.md).
- [Exact installed-ZIP Plugin Check and runtime selection](plugin-check-1.11.51.json).
- [229-file manifest](release-manifest-1.11.51.json) and [machine-readable checkpoint](directory-preparation-1.11.51.json).
- [New syntax, regressions, analysis, native WordPress and fresh/upgrade lifecycle evidence](evidence/directory-1.11.51/).
- [Directory icon, original source, generation prompt and upload instructions](../.wordpress-org/README.md).

## Functional baseline 1.11.50

**Plugin Check: 0 errors / 0 warnings. PHPStan: 0 findings** at unchanged level 5 / PHP 7.4 target, with source-verified dependency contracts. No new ignores, suppressions, baseline, exclusions, skip flags or lowered thresholds.

- [Full correction report, measurements, commands and verification limits](warnings-1.11.50.md).
- [Exact Plugin Check output and 36-check / five-runtime-check selection](plugin-check-1.11.50.json).
- [PHPStan result](phpstan-1.11.50.json) and [actual contract corrections](../tools/phpstan/runtime-contracts.md).
- [Current ZIP manifest and hashes](release-manifest-1.11.50.json).
- [Native/HTTP/Node, lifecycle and actual published-upgrade evidence](evidence/warnings-1.11.50/).
- [Machine-readable release verification checkpoint](warnings-1.11.50.json).

The 1.11.50 native matrix passes 1,102 assertions on WordPress 6.0/PHP 7.4.27 and WordPress 7.1.5/PHP 8.2.30, both without/with Imagick. Fresh final-ZIP lifecycle passes 59 assertions; the actual published 1.11.49 ZIP upgrades with settings, media and content retained. New warning-specific tests cover real HTTP routes, repeated locale switching, core excerpt hooks/nesting and measured lookup/invalidation. All JS/CSS asset bytes are unchanged from the browser-tested baseline.

## Historical full audit baseline

The [full 1.11.49 audit](readiness-audit-1.11.49.md), [69-requirement baseline matrix](requirements-verification.json), earlier tool checkpoints and evidence are preserved with their original version/counts. Their old warnings were subsequently corrected as documented above. The immutable v1.11.49 tag is the authoritative source for their old line numbers.

The previously accepted Gutenberg 7.1 visual iframe exception remains. The current report distinguishes new real WordPress/HTTP tests, unchanged-asset prior browser evidence, mocks, static compatibility and environment limitations; clean automated tools do not imply every browser/PHP/theme combination was executed.
