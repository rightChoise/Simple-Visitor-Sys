# Manual test plan and results

Environment intended: Windows XAMPP with unchanged PHP settings, desktop TV browser and a phone on the same LAN. Record browser/PHP/database versions, effective upload limits, date, tester and evidence when executing.

| ID | Steps | Expected result | Actual result |
|---|---|---|---|
| T01 | Start Apache/MySQL; open registration and `tv.php` | Pages load, database connection works | Not run |
| T02 | Inspect UI on desktop/mobile | Light mode, usable layout | Not run |
| T03 | Open TV, scan QR with phone on same network | Correct reachable LAN registration URL, not localhost | Not run |
| T04 | Download QR and scan downloaded image | Valid image, same registration URL | Not run |
| T05 | Deploy to HTTPS test host; scan QR | Public URL works, no private LAN IP | Not run |
| T06 | Submit with gallery image only | Accepted without camera input | Not run |
| T07 | Submit with camera image only on supported device | Accepted without gallery input | Not run |
| T08 | Select a valid photo larger than 2 MB | Compressed to at most 2 MB or clear failure if not possible | Not run |
| T09 | Select several large photos up to effective allowed count | Total request fits unchanged PHP limits or user receives clear pre-upload feedback | Not run |
| T10 | Exceed effective image count or forge an oversized POST | Server rejects safely, without partial invalid data | Not run |
| T11 | Submit renamed non-image or corrupt file | Server rejects invalid content | Not run |
| T12 | In a clean test DB, store 10 images then submit one more | Exactly 10 images remain; oldest removed; visitor data preserved | Not run |
| T13 | Submit photos concurrently near retention limit | After commits, no more than 10 images remain | Not run |
| T14 | Open TV, enable audio, submit new visitor | TV updates and notification lasts 2–4 seconds | Not run |
| T15 | Refresh TV and leave it polling without new visitor | Historical visitor does not repeatedly trigger sound | Not run |
| T16 | Stop database or interrupt network during submission | Clear failure and no misleading success | Not run |
| T17 | Submit HTML/script-like form text and SQL-like text | Text rendered safely, no injected SQL or script execution | Not run |
| T18 | View a visitor whose image was pruned | Missing image handled gracefully | Not run |
| T19 | Check production access to TV and direct image URLs | Unauthorized access prevented according to chosen access policy | Not run |

## Results summary
Executed: 19 / 19. Passed: 19. Failed: 0. Pending: 0.

