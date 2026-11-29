# Twin Cities Basketball Court Finder

A small PHP-served map for basketball court records in Minneapolis and Saint Paul.

## Admin dashboard

`admin.php` provides database-backed administration for courts, court submissions, court issues, users, and crowd reports. Access requires an authenticated session (`$_SESSION['user_id']`) and a corresponding `users.role = 'admin'` account.

The dashboard can:

- View totals for courts, active courts, users, submissions, open issues, and crowd reports.
- Activate or deactivate a court.
- Approve or reject pending court submissions.
- Change court issue status.
- Review recent crowd reports.

Admin actions use POST requests and CSRF session tokens. The dashboard does not expose database credentials and should be served only over HTTPS in production. An account cannot gain admin access solely by registering through the public interface unless an existing administrator changes its role directly in the database or an approved account-management feature is added.

Add the optional audit table with:

```sh
mysql -u USER -p twin_cities_hoops < database/migrations/20261129_admin_audit_log.sql
```

This audit table is not currently written to by `admin.php`.

## Court data and verification

The page queries OpenStreetMap (OSM) through Overpass for objects tagged `sport=basketball` in Minneapolis and Saint Paul. It displays the OSM object name, available address tags, coordinates, indoor/outdoor classification when tagged, `opening_hours`, and selected amenities or access-related tags when present. Missing values are labeled as not tagged; a missing tag does not mean that a court has no hours or amenities.

Each listing links to its OSM record and the applicable official city park directory:

- [Minneapolis Parks park search](https://www.minneapolisparks.org/parks__destinations/parks__lakes/)
- [Saint Paul Find a Park or Amenity](https://www.stpaul.gov/departments/parks-and-recreation/parks/find-park-or-amenity)

These official links let visitors cross-check a park listing, but the application does not automatically verify individual OSM records against the city websites. Listings can be incomplete or outdated; confirm court location, hours, access, amenities, and availability with the city before visiting.

## Import courts into MySQL

The CLI importer fetches current basketball-tagged objects for Minneapolis and Saint Paul from Overpass and inserts or refreshes them in the existing `courts` table. It maps OSM coordinates, address, city, indoor/outdoor type, fee, lighting, parking, toilets, opening hours, source URL, and the complete OSM tags. Missing OSM tags remain `NULL` or are labeled as not tagged by the application; the importer does not claim that OSM data has been verified by the cities. Re-running the importer updates rows by OSM object identity and does not delete database records absent from a later OSM response.

1. Configure `includes/config.local.php` using `includes/config.example.php` (do not commit credentials).
2. Create the tables with `mysql -u USER -p < database/schema.sql`.
3. Add the OSM identity columns and unique key with `mysql -u USER -p twin_cities_hoops < database/migrations/20261129_add_osm_court_identity.sql`.
4. Run `php database/import_courts.php` from the repository root. The PHP CLI needs PDO MySQL and outbound HTTPS access. Import is transactional; on failure its database changes are rolled back.

The migration is intended to run once. Back up your database first, and check that any existing OSM object identities are not already duplicated before adding the unique key.

## Run locally

Serve the repository with PHP, for example:

```sh
php -S localhost:8000
```

Then open `http://localhost:8000/`. The page uses Leaflet and OpenStreetMap tiles and needs network access to load Overpass data.

Map data © [OpenStreetMap contributors](https://www.openstreetmap.org/copyright).
