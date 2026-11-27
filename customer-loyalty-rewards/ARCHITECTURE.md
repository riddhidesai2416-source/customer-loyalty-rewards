# Architecture

## Technology
- HTML5, CSS3, Bootstrap 5 and JavaScript for responsive UI.
- Core PHP for request handling and business rules.
- PDO + MySQL for parameterized queries and relational storage.
- html5-qrcode for browser camera scanning; QRCode.js for rendering labels; Chart.js for a basic report.

## High-level flow
```mermaid
flowchart TD
 C[Customer Browser] --> P[Core PHP]
 A[Admin Browser] --> P
 P --> D[(MySQL)]
 P --> Q[QR token verification]
 Q --> D
 P --> R[Points and reward transactions]
 R --> D
```

## QR verification
1. QR generator creates a cryptographically random token using `random_bytes`.
2. The application stores only `SHA-256(token)` in `qr_codes`.
3. Customer submits scanned/manual token.
4. Server hashes it and fetches the matching QR row with `FOR UPDATE`.
5. Server checks token existence, status and expiry.
6. On success it marks the code redeemed and inserts the points transaction in one database transaction.
7. Duplicate/unknown attempts are logged for review.

## Points calculation
Customer balance is `SUM(points_transactions.points)` for that customer. Earned transactions are positive; reward redemptions are negative. The browser never supplies the point value.

## Reward redemption
The reward row is locked with `FOR UPDATE`; stock and customer balance are checked server-side; redemption, negative points transaction and stock decrement are committed together.

## Security decisions
Password hashes use `password_hash` / `password_verify`; SQL uses PDO prepared statements; output uses `htmlspecialchars`; POST forms use CSRF tokens; sessions are regenerated after login; admin pages check role. Production hardening remains required (rate limiting, HTTPS, account management, stronger session settings, monitoring and full audit coverage).
