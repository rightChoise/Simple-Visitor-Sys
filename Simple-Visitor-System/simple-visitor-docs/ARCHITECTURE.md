# Architecture

## Stack and rationale
| Layer | Technology | Reason |
|---|---|---|
| Client | HTML, CSS, JavaScript | Simple responsive light UI, browser file inputs and image compression. |
| Server | PHP / Apache | Compatible with existing XAMPP environment and common hosting. |
| Database | MySQL/MariaDB | Relational visitor/image records, transactions and ordered retention. |
| QR | Lightweight QR generator (library TBD) | Encodes the registration URL and provides a downloadable image. |
| TV updates | HTTP polling (proposed) | Avoids a dedicated WebSocket server for a small local application. |

## Logical architecture (proposed)
```mermaid
flowchart TD
    TV[TV page: tv.php] --> QR[QR code and download]
    QR --> Phone[Visitor phone / registration page]
    Phone --> Input[Camera or gallery]
    Input --> Compress[Browser compression and upload budget]
    Compress --> PHP[PHP submission handler]
    PHP --> Validate[Server validation and prepared queries]
    Validate --> DB[(MySQL / MariaDB)]
    DB --> Retain[Transactional oldest-image pruning]
    Retain --> DB
    TV --> Poll[Visitor feed endpoint]
    Poll --> DB
    Poll --> TV
    TV --> Audio[2–4 second notification for new visitor]
```

## Logical data model (not verified against actual SQL)
```mermaid
erDiagram
    VISITOR ||--o{ VISITOR_IMAGE : has
    VISITOR {
        bigint id PK
        datetime created_at
    }
    VISITOR_IMAGE {
        bigint id PK
        bigint visitor_id FK
        string mime_type
        int size_bytes
        blob image_data
        datetime created_at
    }
```
Additional visitor details depend on the real form. Image data may require a MEDIUMBLOB or larger type rather than a standard MySQL BLOB; a 2 MB image will not fit in a standard BLOB. Use an appropriate database packet limit and verify it without modifying XAMPP if possible.

## Data flow and constraints
1. The TV generates a QR code for the registration URL. In LAN mode, select an active non-loopback IPv4 address; in production, use a trusted configured URL. Never trust arbitrary Host or forwarded headers.
2. The visitor opens the registration page and selects camera or gallery images. Browser code compresses supported images and validates the total upload budget.
3. PHP checks request size, upload errors, file count, MIME and actual decodability; it validates form fields and uses parameterized SQL.
4. Store the visitor and image records. Within a serialized transaction, delete the oldest excess image rows until the total is at most ten. Order by insertion ID (or timestamp plus ID). Preserve visitor metadata unless a separate retention policy specifies otherwise.
5. The TV requests new records and renders escaped data. Track the highest observed visitor ID and play a short sound for new records after an initial baseline; account for browser autoplay restrictions.

## Security and limitations
Restrict production access to personal visitor details and image downloads; use HTTPS, CSRF protection where appropriate, rate limiting and non-executable image responses. Do not rely on client compression for server security. Images already displayed may become unavailable after FIFO eviction, so handle missing images gracefully. Avoid logging image contents or personal details.

Exact routes (other than `tv.php`), column names, libraries and current implementation are not available. The diagram and schema describe a recommended design, not reverse-engineered code.
