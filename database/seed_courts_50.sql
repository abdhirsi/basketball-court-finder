-- Prototype seed: coordinates are provisional; review before production.

-- Does not delete or overwrite existing courts. Run on an empty courts table for exactly 50 entries.

USE twin_cities_hoops;

SET NAMES utf8mb4;

START TRANSACTION;

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Loring Park', '1382 Willow St.', 'Minneapolis', '55403', 'Loring Park', 44.9697029, -93.2826477, 'outdoor', 'full', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/loring_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Loring Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Central Gym', '3400 Fourth Ave. S', 'Minneapolis', '55408', 'Central', 44.9516891, -93.2779603, 'indoor', 'full', 1, 1, 1, 'Mon–Fri 3–8 PM; Sat noon–5 PM; Sun closed', 'Free indoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/central_gym/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Central Gym' AND city='Minneapolis' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Matthews Park', '2318 S 29th Ave.', 'Minneapolis', '55406', 'Seward', 44.9588861, -93.2319785, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/matthews_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Matthews Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Matthews Recreation Center', '2318 S 29th Ave.', 'Minneapolis', '55406', 'Seward', 44.9599803, -93.2307037, 'indoor', 'full', 1, 1, 1, 'Mon–Fri 3–8 PM; Sat noon–5 PM; Sun closed', 'Free indoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/matthews_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Matthews Recreation Center' AND city='Minneapolis' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'East Phillips Park', '2307 S 17th Ave.', 'Minneapolis', '55404', 'East Phillips', 44.9594564, -93.2481613, 'outdoor', 'full', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/east_phillips_park_cultural_and_community_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='East Phillips Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'East Phillips Park Cultural and Community Center', '2307 S 17th Ave.', 'Minneapolis', '55404', 'East Phillips', 44.9599603, -93.2495311, 'indoor', 'full', 1, 1, 1, 'Mon–Thu noon–8 PM; Fri–Sat noon–6 PM; Sun closed', 'Free indoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/east_phillips_park_cultural_and_community_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='East Phillips Park Cultural and Community Center' AND city='Minneapolis' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Harrison Park', '503 N Irving Ave.', 'Minneapolis', '55405', 'Harrison', 44.9818356, -93.3005555, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/harrison_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Harrison Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Currie Park', '500 15th Ave. S', 'Minneapolis', '55454', 'Cedar-Riverside', 44.9703082, -93.2514500, 'outdoor', 'full', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/currie_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Currie Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Farview Park', '621 N 29th Ave.', 'Minneapolis', '55411', 'Hawthorne', 45.0083247, -93.2874756, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/farview_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Farview Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Farview Recreation Center', '621 N 29th Ave.', 'Minneapolis', '55411', 'Hawthorne', 45.0091743, -93.2872562, 'indoor', 'full', 1, 1, 1, 'Mon–Fri 3–8 PM; Sat noon–5 PM; Sun closed', 'Free indoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/farview_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Farview Recreation Center' AND city='Minneapolis' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'North Commons Park', '1801 James Ave. N', 'Minneapolis', '55411', 'Willard-Hay', 44.9969737, -93.3024147, 'outdoor', 'full', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/north_commons_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='North Commons Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Riverside Park', '2820 S Eighth St.', 'Minneapolis', '55454', 'Cedar-Riverside', 44.9662399, -93.2308529, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/riverside_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Riverside Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Beltrami Park', '1111 Summer St. NE', 'Minneapolis', '55413', 'Beltrami', 44.9977801, -93.2436828, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/beltrami_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Beltrami Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Dickman Park', '614 Second St. NE', 'Minneapolis', '55413', 'St. Anthony West', 44.9948508, -93.2636006, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/dickman_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Dickman Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Phelps Field Park', '701 E 39th St.', 'Minneapolis', '55407', 'Bryant', 44.9319143, -93.2629066, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/phelps_field_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Phelps Field Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Bryant Square Park', '3101 Bryant Ave. S', 'Minneapolis', '55408', 'South Uptown', 44.9457994, -93.2902083, 'outdoor', 'half', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with half-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/bryant_square_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Bryant Square Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Audubon Park', '1320 29th Ave. NE', 'Minneapolis', '55418', 'Audubon Park', 45.0198479, -93.2393890, 'outdoor', 'full', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/audubon_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Audubon Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Longfellow Park', '3435 36th Ave. S', 'Minneapolis', '55406', 'Howe', 44.9406189, -93.2191379, 'outdoor', 'half', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with half-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/longfellow_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Longfellow Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Van Cleve Park', '901 15th Ave. SE', 'Minneapolis', '55414', 'Como', 44.9872605, -93.2316807, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/van_cleve_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Van Cleve Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Lake Hiawatha Park', '2701 E 44th St.', 'Minneapolis', '55406', 'Ericsson', 44.9225268, -93.2329213, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/lake_hiawatha_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Lake Hiawatha Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Northeast Recreation Center', '1530 Johnson St. NE', 'Minneapolis', '55413', 'Northeast Park', 45.0039926, -93.2378179, 'indoor', 'full', 1, 1, 1, 'Mon–Fri 3–8 PM; Sat noon–5 PM; Sun closed', 'Free indoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/northeast_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Northeast Recreation Center' AND city='Minneapolis' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Bottineau Field Park', '2000 Second St. NE', 'Minneapolis', '55418', 'Bottineau', 45.0081775, -93.2664703, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/bottineau_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Bottineau Field Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Bottineau Recreation Center', '2000 Second St. NE', 'Minneapolis', '55418', 'Bottineau', 45.0078514, -93.2666804, 'indoor', 'full', 1, 1, 1, 'Mon–Thu noon–8 PM; Fri–Sat noon–6 PM; Sun closed', 'Free indoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/bottineau_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Bottineau Recreation Center' AND city='Minneapolis' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Powderhorn Park', '3400 15th Ave. S', 'Minneapolis', '55407', 'Powderhorn Park', 44.9403516, -93.2541805, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/powderhorn_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Powderhorn Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Powderhorn Recreation Center', '3400 15th Ave. S', 'Minneapolis', '55407', 'Powderhorn Park', 44.9414768, -93.2547532, 'indoor', 'full', 1, 1, 1, 'Mon–Fri 3–8 PM; Sat noon–5 PM; Sun closed', 'Free indoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/powderhorn_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Powderhorn Recreation Center' AND city='Minneapolis' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Logan Park', '690 13th Ave. NE', 'Minneapolis', '55413', 'Logan Park', 44.9991496, -93.2529908, 'outdoor', 'half', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with half-court facilities in Minneapolis. The outdoor rim is 8 feet high.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/logan_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Logan Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Logan Recreation Center', '690 13th Ave. NE', 'Minneapolis', '55413', 'Logan Park', 45.0007321, -93.2531242, 'indoor', 'full', 1, 1, 1, 'Mon–Fri 3–8 PM; Sat noon–5 PM; Sun closed', 'Free indoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/logan_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Logan Recreation Center' AND city='Minneapolis' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Kenny Park', '1328 W 58th St.', 'Minneapolis', '55419', 'Kenny', 44.8982660, -93.2957914, 'outdoor', 'half', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with half-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/kenny_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Kenny Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Armatage Park', '2500 W 57th St.', 'Minneapolis', '55410', 'Armatage', 44.9011812, -93.3096360, 'outdoor', 'full', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/armatage_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Armatage Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Willard Park', '1626 Queen Ave. N', 'Minneapolis', NULL, 'Willard-Hay', 44.9964662, -93.3095864, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/willard_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Willard Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Holmes Park', '414 Third Ave. SE', 'Minneapolis', '55414', 'Marcy-Holmes', 44.9874320, -93.2522269, 'outdoor', 'full', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with full-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/holmes_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Holmes Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Clinton Field Park', '2433 Clinton Ave.', 'Minneapolis', '55404', 'Whittier', 44.9575387, -93.2708783, 'outdoor', 'half', 1, 1, NULL, '6 AM–midnight', 'Free outdoor basketball with half-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/clinton_field_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Clinton Field Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Bethune Park', '1304 N 10th Ave.', 'Minneapolis', '55411', 'Near-North', 44.9867735, -93.2951976, 'outdoor', 'both', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball with full and half courts in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/bethune_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Bethune Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Cedar Avenue Field Park', '2500 Cedar Ave.', 'Minneapolis', '55404', 'East Phillips', 44.9570387, -93.2479521, 'outdoor', 'half', 1, 1, NULL, '6 AM–midnight', 'Free outdoor basketball with half-court facilities in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/cedar_avenue_field_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Cedar Avenue Field Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Webber Park', '4300 Webber Parkway', 'Minneapolis', '55412', 'Webber-Camden', 45.0346537, -93.2912234, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/webber_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Webber Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Mattocks Park', '441 Macalester St.', 'Saint Paul', '55105', NULL, 44.9281299, -93.1713879, 'outdoor', 'half', 1, NULL, NULL, 'Sunrise–11 PM', 'Free outdoor basketball with half-court facilities in Saint Paul.', 'https://www.stpaul.gov/facilities/mattocks-park', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Mattocks Park' AND city='Saint Paul' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Cayuga Park', '198 Cayuga St.', 'Saint Paul', '55117', NULL, 44.9668379, -93.0923688, 'outdoor', 'unknown', 1, NULL, NULL, 'Sunrise–11 PM', 'Free outdoor basketball in Saint Paul.', 'https://www.stpaul.gov/facilities/cayuga-park', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Cayuga Park' AND city='Saint Paul' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Martin Luther King Recreation Center', '271 Mackubin St.', 'Saint Paul', '55102', NULL, 44.9496426, -93.1224576, 'indoor', 'full', 1, NULL, NULL, 'Check facility schedule', 'Free indoor basketball with full-court facilities in Saint Paul.', 'https://www.stpaul.gov/facilities/martin-luther-king-recreation-center', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Martin Luther King Recreation Center' AND city='Saint Paul' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Hamline Park', '1564 Lafond Ave.', 'Saint Paul', '55104', NULL, 44.9595044, -93.1661802, 'outdoor', 'both', 1, NULL, NULL, 'Sunrise–11 PM', 'Free outdoor basketball with full and half courts in Saint Paul.', 'https://www.stpaul.gov/facilities/hamline-park', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Hamline Park' AND city='Saint Paul' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Merriam Park', '2000 St. Anthony Ave.', 'Saint Paul', '55104', NULL, 44.9528414, -93.1843359, 'outdoor', 'half', 1, NULL, NULL, 'Sunrise–11 PM', 'Free outdoor basketball with half-court facilities in Saint Paul.', 'https://www.stpaul.gov/facilities/merriam-park-recreation-center', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Merriam Park' AND city='Saint Paul' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Merriam Recreation Center', '2000 St. Anthony Ave.', 'Saint Paul', '55104', NULL, 44.9527725, -93.1850730, 'indoor', 'full', 1, NULL, NULL, 'Check facility schedule', 'Free indoor basketball with full-court facilities in Saint Paul.', 'https://www.stpaul.gov/facilities/merriam-park-recreation-center', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Merriam Recreation Center' AND city='Saint Paul' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'El Rio Vista Recreation Center', '179 Robie St. E.', 'Saint Paul', '55107', NULL, 44.9312659, -93.0767646, 'indoor', 'full', 1, NULL, NULL, 'Check facility schedule', 'Free indoor basketball with full-court facilities in Saint Paul. Two large gyms are listed.', 'https://www.stpaul.gov/facilities/el-rio-vista-recreation-center', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='El Rio Vista Recreation Center' AND city='Saint Paul' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Frogtown Community Center – Outdoor', '230 Como Ave.', 'Saint Paul', '55103', 'Frogtown', 44.9610354, -93.1097180, 'outdoor', 'unknown', 1, NULL, NULL, 'Sunrise–11 PM', 'Free outdoor basketball in Saint Paul.', 'https://www.stpaul.gov/facilities/frogtown-community-center', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Frogtown Community Center – Outdoor' AND city='Saint Paul' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Frogtown Community Center – Indoor', '230 Como Ave.', 'Saint Paul', '55103', 'Frogtown', 44.9610354, -93.1097180, 'indoor', 'full', 1, NULL, NULL, 'Check facility schedule', 'Free indoor basketball with full-court facilities in Saint Paul.', 'https://www.stpaul.gov/facilities/frogtown-community-center', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Frogtown Community Center – Indoor' AND city='Saint Paul' AND court_type='indoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Pearl Park', '414 E Diamond Lake Road', 'Minneapolis', '55419', 'Page', 44.9044705, -93.2692060, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/pearl_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Pearl Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Bossen Field Park', '5701 S 28th Ave.', 'Minneapolis', '55417', 'Wenonah', 44.9002418, -93.2319907, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/bossen_field_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Bossen Field Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Bohanon Park', '4917 Bryant Ave. N', 'Minneapolis', '55430', 'Lind-Bohanon', 45.0454127, -93.2932379, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/bohanon_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Bohanon Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'St. Anthony Park', '425 Jefferson St. NE', 'Minneapolis', '55413', 'St. Anthony East', 44.9934360, -93.2557714, 'outdoor', 'unknown', 1, 1, 1, '6 AM–midnight', 'Free outdoor basketball in Minneapolis.', 'https://www.minneapolisparks.org/parks-destinations/parks-lakes/st_anthony_park/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='St. Anthony Park' AND city='Minneapolis' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Barack and Michelle Obama Park', '700 Laurel Ave.', 'Saint Paul', '55104', 'Summit-University', 44.9499837, -93.1310819, 'outdoor', 'full', 1, NULL, NULL, 'Sunrise–11 PM', 'Free outdoor basketball with full-court facilities in Saint Paul.', 'https://www.stpaul.gov/facilities/barack-and-michelle-obama-park', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Barack and Michelle Obama Park' AND city='Saint Paul' AND court_type='outdoor');

INSERT INTO courts (name, address, city, zip_code, neighborhood, latitude, longitude, court_type, court_size, is_free, parking, restrooms, operating_hours, description, source_url, verified_at, is_active)
SELECT 'Harrison Recreation Center', '503 N Irving Ave.', 'Minneapolis', '55405', 'Harrison', 44.9826534, -93.2998438, 'indoor', 'full', 1, 1, 1, 'Mon–Fri 3–8 PM; Sat noon–5 PM; Sun closed', 'Indoor basketball at Harrison Recreation Center. Check the open gym schedule before visiting.', 'https://www.minneapolisparks.org/parks-destinations/recreation_centers_program_facilities/harrison_recreation_center/', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM courts WHERE name='Harrison Recreation Center' AND city='Minneapolis' AND court_type='indoor');

COMMIT;

SELECT city, court_type, COUNT(*) AS total FROM courts WHERE is_active=1 AND is_free=1 GROUP BY city, court_type;
