# Assumptions and decisions


| Topic | Decision / assumption | Reason |
|---|---|---|
| Runtime | PHP on Apache with XAMPP; MySQL/MariaDB assumed | Fits the requested local XAMPP workflow and database image storage. |
| UI | Light mode only | Explicit user preference. |
| QR placement | Integrate QR and download in `tv.php` | Explicit request to remove a separate QR page. |
| URL discovery | Prefer configured trusted public URL in production; select active reachable LAN IPv4 locally | Avoid manual URL entry and avoid localhost QR codes on phones. Multiple adapters may require a fallback. |
| Notification | One 2–4 second sound per newly observed visitor, not per refresh | Matches requested alert duration while avoiding repeated noise. |
| Initial TV load | Do not alert for historical visitors | Proposed to distinguish existing records from new arrivals. |
| Upload source | Camera and gallery are alternatives feeding a shared image list | User explicitly rejected requiring both. Whether zero images are allowed is unknown. |
| Image count | Earlier requirement was up to five per submission; reduce effective count or compress more aggressively to meet request budget | Later requirement prioritizes unchanged XAMPP settings. Exact final count was not visible. |
| Compression | Target below 2 MB per image, with a lower target if needed for aggregate size | The user requested compression to 2 MB or less; a 2 MB file limit alone does not guarantee a valid multipart request. Unsupported or uncompressible inputs should fail clearly. |
| Upload budget | Use actual PHP limits; reserve multipart overhead and enforce limits server-side | Defaults can vary by installation; avoid requiring configuration changes. |
| Retention | Maximum 10 stored images across the application; remove oldest by stable insertion order | Matches the requested 11th-image behavior. Does not imply deleting visitor records. |
| Data model | Separate visitor and image records, with image bytes in the database | Proposed to support multiple photos and independent image eviction. Actual schema unknown. |
| TV updates | Periodic polling with a stable visitor ID | Proposed lightweight solution compatible with conventional PHP hosting. Poll interval unspecified. |
| Security | Validate image content, use prepared statements, escape HTML, restrict TV/image access in production | Necessary safeguards for personal data and untrusted submissions; not verified in code. |
| Retention concurrency | Serialize image insertion and pruning in a transaction | Prevent concurrent submissions from exceeding ten images. |
| Deployment | No public link assumed | None was supplied. |
| Configuration | Document safe environment placeholders without assuming an existing loader | Source configuration was not available. |
| Tests and Git | Mark all runtime tests pending and supply a prospective commit plan | No application runtime or repository history was accessible. |
