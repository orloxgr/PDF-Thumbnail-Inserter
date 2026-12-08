# Repository development and release

Read `development.txt` for architecture, checks, packaging and local-only test requirements. Preserve existing settings, shortcode aliases, stored block names, public PHP APIs and preview ownership metadata.

For a full plugin audit, WordPress.org review response or release, read the applicable WordPress skills and `docs/plugin-review-readiness.md`. Assess the exact submitted/final ZIP and record manual findings as well as executed tool/runtime coverage. A clean Plugin Check result is not a substitute for these checks.

The assigned distribution slug/text domain is `svedgfosa-pdf-thumbnail-inserter-featured-images`; the bootstrap filename and stored block name remain historical compatibility APIs. Package using `python scripts/package.py`; development/test/agent files stay outside the ZIP.

Use isolated disposable sites for write tests. Production sites are read-only unless the user explicitly changes that scope. Follow the user's existing authorization for commits/push/releases, preserve their files, and never force-push or replace published tags/artifacts. The repository uses `main` without extra release branches.
