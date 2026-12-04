# Svedgfosa distribution identity — 2.01.05

The WordPress.org pre-review of 2.01.04 raised one concrete finding: the generic name was considered too close to PDF Thumbnail Generator. The owner selected the unique identifier **Svedgfosa**. This release adopts **Svedgfosa PDF Thumbnail Inserter & Featured Images**, proposed directory slug and text domain `svedgfosa-pdf-thumbnail-inserter`. An exact-name search returned no matches; this does not establish legal exclusivity or guarantee directory approval. The review team must reserve the new slug. No WordPress.org upload or reviewer email has been sent.

## Changes and compatibility

- `pdf-thumbnail-inserter.php`, `readme.txt`, GitHub README and the settings heading use the chosen name. Translation calls, block metadata, editor strings and PHP catalogue paths use the new text domain.
- `scripts/package.py` builds a reproducible ZIP rooted at `svedgfosa-pdf-thumbnail-inserter/` and checks display-name, text-domain, version and stable block-name consistency. The historical PHP entrypoint filename remains stable.
- Shortcodes, the stored `pdf-thumbnail-inserter/pdf-thumbnail` block name, option keys, preview ownership metadata, public PHP classes and 54 public signatures remain unchanged. The 46 ordered hooks remain unchanged except for the plugin action-link hook's directory-dependent basename.
- Independent reverse-normalization compared all 24 PHP/block runtime source files to v2.01.04 and found only the documented identity/version changes. See [runtime scope proof](evidence/rebrand-2.01.05/runtime-equivalence.json).
- Native tests resolve resources from the actually loaded plugin path. The historical API fixture remains unchanged; only the expected directory-dependent action-link hook is normalized.

## Executed verification

The exact ZIP (251 files, SHA-256 `d344d18256cd068265042125954c16f1fb0b9776524cae4ad5281e8413efbfc4`) was installed and activated under its new folder in both native environments listed in the [machine-readable report](rebrand-2.01.05.json). All 53 release checks passed. Commands and full outputs are retained in [evidence](evidence/rebrand-2.01.05/).

- Plugin Check 2.2.0: **0 errors / 0 warnings**, all 36 default checks including five runtime checks, with the early runner loaded and the renamed plugin active.
- WPCS escaping, input validation/sanitization, nonces and alternative-file-function checks: **0 errors / 0 warnings**, annotations ignored, no runtime suppression annotations, custom sanitizer registrations or exclusions.
- Native matrix: 1116 assertions with and without Imagick, plus 62 actual WordPress output-security assertions, 33 real Elementor Pro skin assertions and 37 HTTP maintenance assertions. Lock/deletion concurrency, PDF upload, anonymous viewer/cover responses and query-budget suites also passed.
- Real MO/JIT catalogue tests on both cores verified the renamed language-pack path, local catalogue fallback, missing catalogues and repeated Greek/English locale switching.
- Fresh install/deactivate/uninstall/reinstall: 59 assertions. Transition from the downloaded published 2.01.04 ZIP: 75 assertions. Old-folder deactivation, new-folder activation and removal of the inactive old copy preserved settings, original PDFs, preview image bytes, metadata and stored shortcode/block content.
- 67 syntax checks, six Node regression suites, PHPStan level 5 and seven negative contract probes, PHPCompatibilityWP 7.4–8.4 passed. All bundled PDF.js files matched the pinned upstream distribution/notices; the exact version had no npm advisory response entries at verification time.
- Gitleaks found no findings in the tracked working-tree snapshot, extracted ZIP or Git history. Private-infrastructure pattern inspection of the ZIP was clean. The official PDF.js `/home/web_user` virtual path was verified against upstream bytes, rather than treated as a deployment secret.

## Existing GitHub installations

The new archive has a new folder. Deactivate the old `pdf-thumbnail-inserter` copy, install and activate this ZIP, verify existing settings/content/previews, then remove the inactive old copy. Do not leave both paths active. No automatic folder rewrite or active-plugin migration is performed. WordPress.org users will use the new slug once approved. The GitHub repository URL remains unchanged.

## Limits and directory follow-up

No new full-browser visual session was run; the previously documented editor iframe limitation remains. This release reran the native/HTTP regression matrix and actual skin rendering. The historical 7.2-RC3 browser assessment was performed on 2.01.04; no new 7.2 certification or Tested up to change is claimed. No production site was modified.

Upload the corrected ZIP to the existing pending WordPress.org submission and reply in the original review email thread, explicitly requesting `svedgfosa-pdf-thumbnail-inserter`. The release's `release-verification.json` will record the remote commit/tag and re-downloaded artifact comparison. Passing automated tools is separate from directory approval.
