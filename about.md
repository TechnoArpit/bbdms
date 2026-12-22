# BBDMS Project Overview and Defense Guide

This guide describes the implementation present in this repository. Where the source does not include an authoritative database definition, the database section identifies columns referenced by PHP rather than claiming a complete schema.

## 1. Project Overview

The Blood Bank and Donor Management System (BBDMS) is a PHP/MySQL website for publishing blood-donor profiles, finding opted-in donors by blood group and distance, and coordinating blood requests between requesters and donors.

| User | What they can do |
|---|---|
| Guest / requester | Browse public pages and donor listings, search donors, and submit a blood request to a selected donor without creating an account. |
| Registered donor | Sign in, maintain a donor profile, choose whether to share a map location, review incoming requests, accept or decline them, and mark accepted requests completed. A donor can also submit requests as a requester. |
| Admin | Manage donors, blood groups, requests, public page/contact content, and contact queries; view dashboard analytics and donor locations. |

The main problem addressed is helping a person who needs blood discover a matching registered donor and contact them through a tracked request flow. The application is a directory and request-coordination tool: the code does not show hospital inventory integration, blood stock management, clinical verification, or proof that a listed donor is currently available.

## 2. Tech Stack and Architecture

The application is a traditional PHP-rendered site. PHP pages query MySQL through PDO and render HTML; the nearby donor and location-update endpoints return JSON for browser-side JavaScript.

| Technology / library | Version evidenced in the repository | Usage |
|---|---|---|
| PHP | Not pinned in the repository | Server-rendered pages, form handling, sessions, JSON endpoints, and PHP `mail()`. |
| PDO / MySQL | PDO MySQL driver; server version not specified | Database connection and prepared SQL queries. The application uses the `bbdms` database name in its connection configuration. |
| Bootstrap, public site | 4.0.0 | Public page layout, form and component classes. |
| Bootstrap, admin | 3.3.6 | Admin layout and components. |
| Poppins | Google Fonts; public pages request 400, 500, 600, 700 and italic 400/700 | Public and admin typography. |
| Leaflet | 1.9.4, loaded from unpkg | Public nearby search, sign-up location picker, and admin donor map. |
| OpenStreetMap tiles | Public OSM tile endpoint; no software version | Basemap tiles used by Leaflet, with OSM attribution in the map UI. |
| Chart.js | 4.4.7, loaded from jsDelivr | Admin dashboard request-status bar chart and donor-by-blood-group doughnut chart. |
| jQuery | 2.2.3 public; 1.10.2 admin | Legacy public scripts and admin components. |
| DataTables | 1.10.11 | Admin table enhancement/pagination where the `#zctb` table is initialized. |
| Font Awesome | 5.0.8 public; 4.4.0 admin | Icons. |
| jQuery UI | 1.9.2 | Legacy date-picker assets in the public frontend. |
| ResponsiveSlides | 1.54 | Home-page rotating banner. |

There is no PHP version requirement, MySQL server version, Composer manifest, or npm manifest declared in the repository. Several libraries are checked into the project under `css/`, `js/`, and `admin/`; Leaflet, Chart.js, Poppins, and map tiles are loaded remotely.

## 3. Folder and File Structure Guide

### Public pages and endpoints

| File | Purpose |
|---|---|
| [`index.php`](index.php) | Home page, hero/banner, and up to six randomly selected public donors. |
| [`about.php`](about.php) | Loads the About page title/content from `tblpages`. |
| [`contact.php`](contact.php) | Stores submitted contact messages in `tblcontactusquery`. |
| [`donor-list.php`](donor-list.php) | Lists public donors and provides client-side blood-group/name/address filtering. |
| [`search-donor.php`](search-donor.php) | Contains both the legacy blood-group/address search and the Leaflet nearby-donor experience. |
| [`sign-up.php`](sign-up.php) | Registers a donor, hashes the submitted password with MD5, and includes a Leaflet location picker. |
| [`login.php`](login.php), [`logout.php`](logout.php) | Donor authentication and logout. |
| [`profile.php`](profile.php) | Donor profile editing and location-sharing controls. |
| [`change-password.php`](change-password.php) | Donor password change. |
| [`contact-blood.php`](contact-blood.php) | Submits a request for a selected donor and emails that donor through the notification helper. |
| [`my-requests.php`](my-requests.php) | Lists requests submitted by the signed-in donor/requester and conditionally displays donor contact details. |
| [`request-received.php`](request-received.php) | Donor inbox; supports accept, decline, and complete actions. |
| [`get-nearby-donors.php`](get-nearby-donors.php) | GET JSON endpoint that filters opted-in donor coordinates and calculates distance. |
| [`update-location.php`](update-location.php) | Authenticated POST JSON endpoint to update or disable a donor's saved location. |

### Shared includes

| File | Purpose |
|---|---|
| [`includes/config.php`](includes/config.php) | Creates the shared PDO MySQL connection. |
| [`includes/header.php`](includes/header.php) | Public navigation and the donor's pending/unread request count. |
| [`includes/footer.php`](includes/footer.php) | Shared public footer. |
| [`includes/notifications.php`](includes/notifications.php) | Validates notification addresses and sends plain-text messages via PHP `mail()`. |

### Admin area

Admin pages live in [`admin/`](admin/); protected pages use the `alogin` session value.

| Area | Key files and responsibilities |
|---|---|
| Authentication/account | `admin/index.php` (login), `admin/forgot-password.php`, `admin/logout.php`, `admin/profile.php`, `admin/change-password.php`. |
| Dashboard and maps | `admin/dashboard.php` (KPIs and Chart.js), `admin/donor-map.php` (saved donor locations). |
| Donors | `admin/add-donor.php`, `admin/donor-list.php` (visibility, location controls, deletion), `admin/download-records.php` (donor export). |
| Blood requests | `admin/blood-requests.php` (status filtering and actions), `admin/request-received-bydonar.php` (search/status filtering and actions), `admin/requests-received.php` (legacy read-only request listing), `admin/includes/blood-request-actions.php` (shared admin action handler). |
| Site content and queries | `admin/add-bloodgroup.php`, `admin/manage-bloodgroup.php`, `admin/manage-pages.php`, `admin/update-contactinfo.php`, `admin/manage-conactusquery.php`. |
| Shared admin layout/config | `admin/includes/config.php`, `admin/includes/header.php`, `admin/includes/leftbar.php`. |

### Assets and database files

- [`css/modern-frontend.css`](css/modern-frontend.css) is the centralized public-site styling layer; [`css/style.css`](css/style.css) and [`css/bootstrap.css`](css/bootstrap.css) are legacy/base frontend styles.
- [`admin/css/modern-admin.css`](admin/css/modern-admin.css) styles the admin dashboard and layout; `admin/css/style.css` and the local admin Bootstrap/DataTables assets provide its legacy base.
- `js/` and `admin/js/` contain the checked-in browser libraries and site/admin scripts.
- `images/blood pin logo.png` is used as the custom donor map marker; other image assets supply page banners and donor imagery.
- [`add-donor-location.sql`](add-donor-location.sql) is the only SQL migration found. A complete initial schema or database dump is not included.

## 4. Core Features and Technical Implementation

### Geolocation, maps, and nearby search

The sign-up form initializes a Leaflet map around `[27.674, 85.357]`. A registrant can click the map, drag its marker, or use browser geolocation; the selected latitude and longitude are submitted with the registration. The donor profile also has a location-sharing control. When enabled, browser geolocation is POSTed to `update-location.php`; when disabled through that endpoint, coordinates are cleared and `is_location_enabled` is set to `0`.

The public nearby search asks the browser for the searcher's location, displays a radius circle, and calls `get-nearby-donors.php`. If browser geolocation is unavailable, the page has a Kathmandu fallback at `[27.7172, 85.3240]`. The UI allows radii from 1 to 50 km and an optional blood-group filter. The API itself defaults an omitted radius to 10 km and checks that the supplied radius is positive, but it does not enforce the UI's 50 km maximum.

The API selects donors only when `is_location_enabled = 1` and both coordinates are non-null. It optionally adds `BloodGroup = :bloodgroup`, calculates distance in SQL, filters with `HAVING distance_km <= :radius`, and orders nearest first. The distance is the Haversine great-circle distance using an Earth radius of 6,371 km:

```text
d_km = 6371 * 2 * asin(sqrt(
    sin²((φdonor - φsearch) / 2)
    + cos(φsearch) * cos(φdonor) * sin²((λdonor - λsearch) / 2)
))
```

The SQL uses `RADIANS`, `SIN`, `COS`, `ASIN`, and `SQRT`, and clamps the square-root input with `LEAST(1, GREATEST(0, ...))` to guard against floating-point edge cases. Results include donor ID, name, blood group, age, gender, coordinates, and distance, but not phone or email. Leaflet uses the custom `images/blood pin logo.png` marker, tooltips, click popups with a request link, and a nearest-donor list.

The admin donor map is different from the public nearby map: it loads donors with saved coordinates server-side, has blood-group and location-status filters, and shows donor contact fields in admin-only popups. It displays the loaded database coordinates; it is not continuous or real-time tracking.

There is also a legacy search form in `search-donor.php`. It compares the selected blood group and entered address against donor records using exact address equality. Its SQL condition is `(status = :status AND BloodGroup = :bloodgroup) OR (Address = :location)`, so the address branch does not also require public donor status.

### Blood-request lifecycle and notifications

1. A requester selects a donor and submits the form in `contact-blood.php`.
2. The page inserts `BloodDonarID`, requester `name`, `EmailId`, `ContactNumber`, `BloodRequirefor`, and `Message` into `tblbloodrequirer`.
3. The donor receives an email notification if PHP's mail transport succeeds.
4. The donor can move a `Pending` request to `Accepted` or `Declined`.
5. An `Accepted` request can then be marked `Completed`.
6. The donor action handler checks both request ownership (`BloodDonarID`) and expected current status in its read/update queries, preventing an action against another donor's request or an already-transitioned state. Admin actions can set any of the four supported statuses and can delete a request.

`Status`, `IsRead`, `ApplyDate`, and `RespondedAt` are referenced by application code. Donor/admin status updates set `RespondedAt = NOW()`. The request form does not insert `Status`, `IsRead`, or `ApplyDate`; their defaults therefore come from the database, but those defaults cannot be verified from the repository's lone location migration. The application expects new rows to be Pending and unread.

The shared public header counts a donor's unread pending requests with the equivalent of:

```sql
SELECT COUNT(*)
FROM tblbloodrequirer
WHERE BloodDonarID = :uid
  AND Status = 'Pending'
  AND IsRead = 0
```

That count is displayed in the My Account navigation. Donor responses set `IsRead = 1`; the admin helper sets it to `1` for non-pending statuses and back to `0` when an admin sets a request to Pending. `includes/notifications.php` sends plain-text email with `mail()`, validates recipient and optional `BBDMS_NOTIFICATION_FROM` addresses, and logs mail failures. The host still needs a configured PHP mail transport or SMTP relay.

### Receiver/donor contact queries and privacy gate

The requester-side query in `my-requests.php` joins `tblbloodrequirer AS r` to `tblblooddonars AS d` on `d.id = r.BloodDonarID`, and selects donor fields under these aliases:

```text
d.FullName      AS DonorName
d.BloodGroup    AS DonorBloodGroup
d.MobileNumber  AS DonorPhone
d.EmailId       AS DonorEmail
d.Address       AS DonorAddress
```

It scopes requests to the signed-in account's email using the donor row for `:uid`. The page renders donor phone/email and Call/WhatsApp actions only when the request status is `Accepted`.

The donor-side action query in `request-received.php` uses the same `r`/`d` join, selecting `r.name AS RequesterName`, `r.EmailId AS RequesterEmail`, and `d.FullName AS DonorName`. Its `WHERE` clause checks request ID, `r.BloodDonarID = :uid`, and the expected current status before changing state. In the inbox table, requester phone/email are shown after acceptance; pending requests say “Accept to view,” and declined/completed rows do not show those fields.

This gate is limited to the account request pages. The public donor list and the legacy public search currently render donor mobile numbers and email addresses, so the overall system does not keep donor contact details private from public visitors.

### Admin dashboard and responsive UI

`admin/dashboard.php` computes page-load counts for pending, accepted, and completed requests; location-enabled donors; listed blood groups; registered donors; contact queries; and total requests. It renders a request-status bar chart and donors-by-blood-group doughnut chart with Chart.js. `admin/donor-map.php` shows saved donor locations and filters by blood group and location-sharing status.

The public pages share `css/modern-frontend.css`; the admin pages use `admin/css/modern-admin.css`. The public stylesheet provides consistent typography, components, and responsive layouts, while the admin layout includes a responsive sidebar and dashboard/table styling. Bootstrap remains the underlying grid/component framework.

## 5. Database Schema Overview

The following are columns referenced by the PHP application; this is not a complete schema declaration. Exact base-table types, keys, indexes, constraints, and defaults cannot be confirmed because a full schema dump is absent.

| Table | Columns referenced by the application |
|---|---|
| `tblblooddonars` | `id`, `FullName`, `MobileNumber`, `EmailId`, `Age`, `Gender`, `BloodGroup`, `Address`, `Message`, `Password`, `status`, `PostingDate`, `latitude`, `longitude`, `location_updated_at`, `is_location_enabled`. |
| `tblbloodrequirer` | `ID`, `BloodDonarID`, `name`, `EmailId`, `ContactNumber`, `BloodRequirefor`, `Message`, `ApplyDate`, `Status`, `IsRead`, `RespondedAt`. |
| `tblbloodgroup` | `id`, `BloodGroup`, `PostingDate`. |
| `tblcontactusinfo` | `Address`, `EmailId`, `ContactNo`. |
| `tblcontactusquery` | `id`, `name`, `EmailId`, `ContactNumber`, `Message`, `status`. |
| `tblpages` | `type`, `detail`, `PageName`. |
| `tbladmin` | `UserName`, `Password`, `AdminName`, `MobileNumber`, `Email`. |

The checked-in migration `add-donor-location.sql` adds the following fields to `tblblooddonars`:

| Column | Type/default in the migration | Meaning |
|---|---|---|
| `latitude` | `DECIMAL(10,8) NULL` | Saved donor latitude. |
| `longitude` | `DECIMAL(11,8) NULL` | Saved donor longitude. |
| `location_updated_at` | `DATETIME NULL` | Timestamp for the last location update. |
| `is_location_enabled` | `TINYINT(1) NOT NULL DEFAULT 0` | Whether the donor location is eligible for public nearby search. |

The request lifecycle fields are application-level references, not additions described by the included migration.

## 6. Security and Best Practices Used

### Practices present in the code

- Core database operations use PDO prepared statements and bound values, including donor login, request insertion, nearby search, and status updates.
- Donor and admin pages check session values before showing account/admin functions. The location-update endpoint requires a donor session and POST method.
- The location endpoints validate coordinate ranges; `get-nearby-donors.php` restricts the HTTP method and returns JSON errors for invalid input.
- Several HTML templates escape database values with `htmlentities(..., ENT_QUOTES, 'UTF-8')`. Map and dashboard data is serialized with JSON hex-escaping flags, and map labels/popups are built with DOM text nodes/`textContent`.
- Donor request updates are scoped to the logged-in donor and expected request status.
- Notification addresses are validated before calling PHP `mail()`, and failures are logged rather than silently reported as delivered.

### Important limitations to disclose

- Donor and admin passwords are hashed with MD5 in registration, login, password-change, and admin-authentication flows. MD5 is not suitable for password storage; migrate to `password_hash()` / `password_verify()` and rehash existing accounts safely.
- Output escaping is inconsistent. For example, donor profile values are emitted into form fields without consistent HTML escaping; `includes/header.php` outputs contact information directly; `about.php` outputs `tblpages.detail` as HTML. The About content appears intended to support rich text, but it needs an explicit sanitization policy.
- Public donor pages expose phone and email values, even though the account request tables implement an acceptance-based contact gate.
- The reviewed form handlers do not include CSRF tokens. Add CSRF protection to account and admin state-changing actions, including donor status/location operations.
- Database connection settings are hard-coded in PHP configuration files. Use environment-based deployment configuration, a least-privilege database account, and avoid returning raw connection exception details to visitors.
- Several legacy pages suppress PHP errors with `error_reporting(0)`, which can conceal failures. Production error handling should log details privately and present safe, useful messages to users.
- `admin/download-records.php` builds an HTML table for an `.xls` download by concatenating database values without escaping. Escape export values and use a deliberate CSV/XLSX export format.
- Signup/profile forms and APIs have some targeted validation, but input validation is not consistently centralized across all handlers.

## 7. Project Defense Q&A

1. **What problem does BBDMS solve?**  
   It helps requesters discover registered donors by blood group and approximate distance, submit a request, and lets donors respond through a tracked status flow.

2. **Why use Leaflet and OpenStreetMap?**  
   Leaflet provides interactive markers, tooltips, popups, and map controls without a proprietary mapping SDK. The site uses OpenStreetMap tiles and includes attribution. The tile service's usage policy and availability still need to be respected.

3. **How do you prevent SQL injection?**  
   Database operations use PDO prepared statements and bind user-controlled values rather than interpolating them into SQL. Some optional query fragments are added only after validating their filters. This does not replace input validation or output encoding.

4. **How does nearby donor search work?**  
   The browser supplies the search coordinates, optional blood group, and radius to a JSON endpoint. SQL computes Haversine distance in kilometers, keeps only opted-in donors with coordinates inside the radius, and orders them nearest-first.

5. **How does the blood-request lifecycle work?**  
   The insert omits status fields, so database defaults determine the initial state; the application expects it to be Pending and unread. The donor may accept or decline it, and an accepted request can be marked completed. Donor actions enforce the expected current status; admin actions can override the supported statuses.

6. **How does contact privacy work?**  
   In the donor inbox, requester phone/email are revealed after the donor accepts. In My Requests, donor phone/email and call links are revealed after acceptance. This protection is incomplete because the public donor list and legacy search expose donor contact details.

7. **How are unread request notifications counted?**  
   The shared header counts rows for the signed-in donor where `Status = 'Pending'` and `IsRead = 0`. Donor responses update `IsRead`, and the count appears beside My Account/Request Received.

8. **What does the admin dashboard measure?**  
   It queries request-status totals, location-enabled donors, blood groups, total donors, contact queries, and total requests when the page loads. Chart.js renders request status and donor blood-group charts.

9. **How is donor location consent represented?**  
   The database has `is_location_enabled`, latitude/longitude, and an update timestamp. Public nearby search filters for enabled donors with coordinates. The profile endpoint clears coordinates when sharing is disabled; sign-up also collects coordinates and a sharing choice, but its checkbox is checked by default.

10. **What should be improved next?**  
    Replace MD5 password storage, add CSRF protection, make donor contact visibility private by default, standardize escaping/validation, and add a complete schema/migration set with constraints and indexes.

## 8. Future Enhancements

Prioritized improvements grounded in current gaps:

1. Replace MD5 with `password_hash()` / `password_verify()`, add safe migration/rehashing, rate-limit authentication, and review session lifecycle handling.
2. Add CSRF tokens and consistent server-side validation to public and admin form actions.
3. Remove phone/email from public donor listings; require a request or donor-authorized contact flow before disclosure. Make location sharing explicit and off by default, and provide clear retention/deletion controls.
4. Enforce a server-side maximum nearby-search radius (the UI currently caps at 50 km but the API does not), add request throttling, and consider bounding returned result counts.
5. Fix the legacy donor search so address and blood-group conditions are intentional, use partial/normalized address search if desired, and always apply the public donor-status condition.
6. Add a complete baseline schema and versioned migrations for the request lifecycle, indexes, foreign keys, and documented defaults; the included SQL currently only adds donor location fields.
7. Replace hard-coded connection configuration with environment-based settings, use a least-privilege database account, and improve structured error logging.
8. Sanitize rich-text CMS content and apply context-appropriate escaping consistently, including profile fields and donor exports.
9. Use a configured transactional email provider/queue with delivery tracking and retries instead of relying solely on server-configured PHP `mail()`.
10. Add automated tests for request ownership/status transitions, location consent/radius boundaries, escaping, and public contact-data exposure; add donor verification/availability workflows and an audit history for admin changes.
