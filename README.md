# Twin Cities Basketball Court Finder

A small PHP-served map for basketball court records in Minneapolis and Saint Paul.

## Court data and verification

The page queries OpenStreetMap (OSM) through Overpass for objects tagged `sport=basketball` in Minneapolis and Saint Paul. It displays the OSM object name, available address tags, coordinates, indoor/outdoor classification when tagged, `opening_hours`, and selected amenities or access-related tags when present. Missing values are labeled as not tagged; a missing tag does not mean that a court has no hours or amenities.

Each listing links to its OSM record and the applicable official city park directory:

- [Minneapolis Parks park search](https://www.minneapolisparks.org/parks__destinations/parks__lakes/)
- [Saint Paul Find a Park or Amenity](https://www.stpaul.gov/departments/parks-and-recreation/parks/find-park-or-amenity)

These official links let visitors cross-check a park listing, but the application does not automatically verify individual OSM records against the city websites. Listings can be incomplete or outdated; confirm court location, hours, access, amenities, and availability with the city before visiting.

## Run locally

Serve the repository with PHP, for example:

```sh
php -S localhost:8000
```

Then open `http://localhost:8000/`. The page uses Leaflet and OpenStreetMap tiles and needs network access to load Overpass data.

Map data © [OpenStreetMap contributors](https://www.openstreetmap.org/copyright).
