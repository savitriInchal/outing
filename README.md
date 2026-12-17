# OutinGo (demo)
Swipe-style outing planner with door-to-door Metro planning, last-mile estimates, configurable group tickets, QR tickets and a simulated smart card.

## XAMPP setup
1. Copy `outingo` to `xampp/htdocs/`.
2. Start Apache and MySQL.
3. phpMyAdmin > Import > `database/outingo_db.sql`. Importing this demo SQL drops and recreates its tables and sample data.
4. Open http://localhost/outingo/

Re-import `database/outingo_db.sql` after updating (it recreates the tables).
Pages: `index.php` (search, swipe, book activity, plan journey, confirm), `tickets.php` (My trips), `smartcard.php`, `gate.php` (validate QR). MySQL login is in `config/database.php`.
Distances use OSRM (needs internet) with sample fallback. Last-mile bus, auto and walking options are linked to each activity's saved nearest Metro station and clearly marked as sample data; availability is not live. Group-ticket behavior and discount percentage are configured in `group_ticket_rules` (default discount: 0%; no automatic discount). Fare estimates and tickets are demo data. Metro fare alone is deducted from the smart card; last-mile and other non-Metro transport costs are estimates paid directly. See `docs/`.
