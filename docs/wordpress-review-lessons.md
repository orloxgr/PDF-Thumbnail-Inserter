# Review lessons and skill coverage

This compares the supplied UltraCache review history with the installed WordPress skills, plus the PDF plugin's latest review. It summarizes technical categories only; the private email correspondence and personal details are not reproduced. Historical reviewer examples and author explanations are not an independent audit of UltraCache's current code.

## Accountability

Using a skill means applying its relevant checks and retaining evidence. Reading a skill or passing Plugin Check does not establish that a full review took place. General security/compatibility guidance already required examining unnecessary dependencies, error cleanup and metadata consistency even when the skill did not name the exact failure. Those omissions were failures of the earlier review as well as opportunities to improve its checklist.

## Coverage and additions

| Review category | Existing coverage | What the added reference requires |
| --- | --- | --- |
| Plugin-owned script/style tags | Directory guidelines covered core libraries and remote executable assets; security guidance mentioned script APIs for JSON. No complete asset-ownership check. | Separate owned assets from optimizer transformations; verify enqueue/inline APIs, dependencies and real output contexts. |
| Reported third-party domains | Directory guidelines covered remote code/services and consent. | Trace whether each string actually causes a request; distinguish matching examples from remote assets and verify legitimate service documentation. |
| Invalid public terms/privacy URLs | Service/readme policy existed; response/redirect validation was not explicit. | Verify actual public URLs, redirects and error/challenge cases rather than assume a plausible URL works. |
| Hardcoded locations and constants | General architecture guidance existed, but its short references did not inventory file/data flows. | Resolve plugin/uploads paths with the appropriate APIs; trace legitimate core/drop-in constants instead of banning every occurrence. |
| Runtime data, backups and executable writes | Options API and general database safety were covered. | Inventory every writer/deleter/temporary/backup path, upgrade survival, public exposure, ownership, atomicity and rollback. |
| Escaping, inline JSON and full-page cache output | Late context-specific escaping, JSON/script APIs and KSES were already explicit. | Require hostile-context tests and separate fragment escaping from whole-document cache provenance. Do not destroy cached HTML to satisfy a heuristic. |
| Function/class/option identifiers | Naming/trademarks were covered; comprehensive shared-identifier and dynamic-key tracing was not. | Trace actual option/transient key producers, inventory global identifiers, preserve compatibility and distinguish drop-in/library contracts. Do not ban valid add_option usage. |
| Direct/redundant core includes | Normal plugin loading and security were covered generally. | Inventory each include's required symbol and bootstrap context; retain only necessary conditional helper loads and test frontend contexts. |
| Unclosed output buffers | Not explicitly covered in the short plugin-development references. | Pair ownership/cleanup in one scope, use finally for exceptions, inspect nested callbacks, actual core enhancement and integration opt-outs. |
| Assigned slug and text domain | Display-name/slug checks and Plugin Check were covered. | Use the actual assigned slug consistently across PHP/JS/catalogues/block metadata, keeping stored block names/settings stable. |
| Submission claims and artifact verification | Plugin Check reference already required runtime setup, full findings and honest reporting. | Add a finding ledger with source/data-flow proof, exact final ZIP identity, fresh lifecycle and meaningful regression evidence. |

The UltraCache history contains repeated examples of domain-string detection, dynamic option names and full-page HTML output. The generalizable lesson is to analyze these locations accurately, not to encode every historical suggested change as a universal rule. A domain literal is not proof of a request; a variable option name is not proof of a missing prefix; a whole cached page is not post-content markup. Changing an API solely to avoid a scanner is not an architectural fix.

## Installed changes and persistence

- The repository's `wp-plugin-development` skill and the global `~/.codex/skills/wp-plugin-development` skill now route full audits/review responses/releases to `references/plugin-review-readiness.md`.
- The repository's `wp-plugin-directory-guidelines` skill also routes these tasks to that implementation reference, in addition to its policy and Plugin Check references.
- The reference is maintained in [plugin-review-readiness.md](plugin-review-readiness.md). Installed copies contain the same bytes. Original skill files are backed up locally; private messages were not copied into a skill.
- [AGENTS.md](../AGENTS.md) makes the tracked reference part of this repository's release/review instructions, so a fresh clone retains the lessons even though installed agent skills are excluded from Git and the plugin ZIP.
- All three modified skills passed the skill-creator structural validator. This validates their structure, not guaranteed agent compliance. The new core dependency and buffer guidance was additionally applied in the actual 2.01.06 native regressions.

The reference does not authorize submission, email, production changes or publication beyond the user's existing instructions. It introduces no new approval requirement. Future fixes should extend a check only when its applicability and evidence are clear, rather than copying reviewer wording into unconditional bans.
