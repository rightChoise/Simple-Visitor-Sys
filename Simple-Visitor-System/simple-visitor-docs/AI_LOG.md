# AI interaction log

Source: available excerpts from the Project Planning Request conversation, 27 November 2026. The prompts below are paraphrased, not fabricated transcripts. Assistant responses and code from that conversation were not accessible, so implementation fixes are not certified as completed.

| # | User prompt / interaction | Requirement or correction | Evidence / status |
|---|---|---|---|
| 1 | Remove `qr.php`; put QR beside the TV display and add download | Integrate QR into `tv.php` | Requested design correction; prior implementation not visible. |
| 2 | Play a small beep/ring for 2–4 seconds for a new visitor | Add a new-visitor alert | Requested feature; not tested. |
| 3 | Use only light mode | Remove unnecessary dark mode | Requested simplification. |
| 4 | Generate QR automatically using available `ipconfig` IPv4; later deploy on server | Derive usable registration URL without asking each time | Requested behavior; production fallback proposed. |
| 5 | Increase photo limit to 5 MB, allow up to five images and retain only ten stored images | Multiple photos and FIFO database cleanup | Earlier requirement; upload limits subsequently revised. |
| 6 | Do not change XAMPP settings; reduce size/file count accordingly and offer camera | Keep uploads within default environment constraints | Correction case A below. |
| 7 | Compress large photos to 2 MB or less; gallery or camera, not both | Shared optional-source upload flow and compression | Correction case B below. |

## Correction case A — Upload limits incompatible with local setup
- Problem identified: the earlier 5 MB / five-image target could exceed PHP's effective per-file or total POST limit. The user explicitly rejected changing XAMPP settings.
- How noticed: the user requested smaller limits and fewer files to preserve normal XAMPP configuration.
- Corrective design: compress before upload, enforce a per-file maximum of 2 MB or less, check the aggregate request budget and adjust the number or compression target accordingly. Reject invalid requests gracefully on the server.
- Status: requirements revised; actual code and successful runtime test not available. The earlier size request originated with the user, so an AI implementation error cannot be independently established from this excerpt alone.

## Correction case B — Camera and gallery both treated as required
- Problem identified: the user reported that the upload flow required both inputs rather than accepting either one.
- How noticed: explicit user correction in the final available prompt.
- Corrective design: merge camera and gallery selections into one image collection and validate the combined collection, not each input separately.
- Status: correction requested; implementation and retest not independently verified.

## Verification note
The rubric asks for at least two actual AI mistakes and their fixes. These are two documented correction cases, but the original AI outputs and completed fixes are missing. Before submission, add the original assistant snippets or commit references and actual retest outcomes to substantiate them. Do not present requested changes as completed fixes without evidence.
