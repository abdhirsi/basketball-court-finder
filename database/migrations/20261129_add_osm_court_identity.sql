-- Add OSM identity fields so imports can safely refresh the same source records.
-- Run after database/schema.sql and before database/import_courts.php.
ALTER TABLE courts
    MODIFY court_type ENUM('indoor', 'outdoor', 'unknown') NOT NULL DEFAULT 'unknown',
    ADD COLUMN osm_type ENUM('node', 'way', 'relation') NULL AFTER is_active,
    ADD COLUMN osm_id BIGINT UNSIGNED NULL AFTER osm_type,
    ADD COLUMN osm_tags JSON NULL AFTER osm_id,
    ADD UNIQUE KEY uq_courts_osm_object (osm_type, osm_id);
