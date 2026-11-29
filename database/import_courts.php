<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require __DIR__ . '/../includes/db.php';

const OVERPASS_URL = 'https://overpass-api.de/api/interpreter';
const CITIES = ['Minneapolis', 'Saint Paul'];

function fetchCityCourts(string $city): array
{
    $escapedCity = addcslashes($city, "\\\"");
    $query = '[out:json][timeout:60];'
        . 'area["name"="' . $escapedCity . '"]["boundary"="administrative"]["admin_level"="8"]->.city;'
        . 'nwr["sport"~"basketball",i](area.city);'
        . 'out center tags;';

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\nUser-Agent: TwinCitiesBasketballCourtFinder/1.0\r\n",
            'content' => http_build_query(['data' => $query]),
            'timeout' => 75,
            'ignore_errors' => true
        ]
    ]);

    $response = @file_get_contents(OVERPASS_URL, false, $context);
    if ($response === false) {
        throw new RuntimeException("Could not fetch OpenStreetMap data for {$city}.");
    }

    $statusLine = $http_response_header[0] ?? '';
    if (!preg_match('/\s200\s/', $statusLine)) {
        throw new RuntimeException("Overpass returned an error for {$city}: {$statusLine}");
    }

    $data = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
    return $data['elements'] ?? [];
}

function courtCoordinates(array $element): ?array
{
    if (isset($element['lat'], $element['lon'])) {
        return [(float)$element['lat'], (float)$element['lon']];
    }
    if (isset($element['center']['lat'], $element['center']['lon'])) {
        return [(float)$element['center']['lat'], (float)$element['center']['lon']];
    }
    return null;
}

function courtType(array $tags): string
{
    $indoor = strtolower((string)($tags['indoor'] ?? ''));
    $leisure = strtolower((string)($tags['leisure'] ?? ''));
    $building = strtolower((string)($tags['building'] ?? ''));

    if ($indoor === 'yes' || in_array($leisure, ['sports_centre', 'sports_hall'], true)
        || in_array($building, ['sports_hall', 'sports_centre'], true)) {
        return 'indoor';
    }
    if ($indoor === 'no' || $leisure === 'pitch') {
        return 'outdoor';
    }
    return 'unknown';
}

function taggedBoolean(?string $value): ?int
{
    return match (strtolower((string)$value)) {
        'yes', 'true', '1' => 1,
        'no', 'false', '0' => 0,
        default => null
    };
}

function addressFromTags(array $tags): string
{
    if (!empty($tags['addr:full'])) {
        return substr((string)$tags['addr:full'], 0, 255);
    }

    $street = implode(' ', array_filter([
        $tags['addr:housenumber'] ?? null,
        $tags['addr:street'] ?? null
    ], static fn($part): bool => $part !== null && $part !== ''));
    $address = implode(', ', array_filter([
        $street,
        $tags['addr:unit'] ?? null,
        $tags['addr:postcode'] ?? null
    ], static fn($part): bool => $part !== null && $part !== ''));

    return $address !== '' ? substr($address, 0, 255) : 'Address not tagged';
}

$sql = <<<'SQL'
INSERT INTO courts (
    name, address, city, zip_code, neighborhood, latitude, longitude,
    court_type, is_free, lighting, parking, restrooms, operating_hours,
    source_url, is_active, osm_type, osm_id, osm_tags
) VALUES (
    :name, :address, :city, :zip_code, :neighborhood, :latitude, :longitude,
    :court_type, :is_free, :lighting, :parking, :restrooms, :operating_hours,
    :source_url, 1, :osm_type, :osm_id, :osm_tags
)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    address = VALUES(address),
    city = VALUES(city),
    zip_code = VALUES(zip_code),
    neighborhood = VALUES(neighborhood),
    latitude = VALUES(latitude),
    longitude = VALUES(longitude),
    court_type = VALUES(court_type),
    is_free = VALUES(is_free),
    lighting = VALUES(lighting),
    parking = VALUES(parking),
    restrooms = VALUES(restrooms),
    operating_hours = VALUES(operating_hours),
    source_url = VALUES(source_url),
    osm_tags = VALUES(osm_tags),
    is_active = 1,
    updated_at = CURRENT_TIMESTAMP
SQL;
$upsert = $pdo->prepare($sql);

$imported = 0;
$skipped = 0;
$pdo->beginTransaction();

try {
    foreach (CITIES as $city) {
        foreach (fetchCityCourts($city) as $element) {
            $type = $element['type'] ?? '';
            $id = $element['id'] ?? null;
            $tags = $element['tags'] ?? [];
            $coordinates = courtCoordinates($element);

            if (!in_array($type, ['node', 'way', 'relation'], true)
                || !is_int($id) && !ctype_digit((string)$id)
                || $coordinates === null) {
                $skipped++;
                continue;
            }

            $upsert->execute([
                ':name' => substr((string)($tags['name'] ?? 'Unnamed basketball court'), 0, 150),
                ':address' => addressFromTags($tags),
                ':city' => $city,
                ':zip_code' => isset($tags['addr:postcode']) ? substr((string)$tags['addr:postcode'], 0, 10) : null,
                ':neighborhood' => isset($tags['addr:suburb'])
                    ? substr((string)$tags['addr:suburb'], 0, 100)
                    : (isset($tags['addr:neighbourhood']) ? substr((string)$tags['addr:neighbourhood'], 0, 100) : null),
                ':latitude' => $coordinates[0],
                ':longitude' => $coordinates[1],
                ':court_type' => courtType($tags),
                ':is_free' => taggedBoolean(isset($tags['fee']) ? (string)$tags['fee'] : null) === 0
                    ? 0
                    : (strtolower((string)($tags['fee'] ?? '')) === 'no' ? 1 : null),
                ':lighting' => taggedBoolean(isset($tags['lit']) ? (string)$tags['lit'] : null),
                ':parking' => taggedBoolean(isset($tags['parking']) ? (string)$tags['parking'] : null),
                ':restrooms' => taggedBoolean(isset($tags['toilets']) ? (string)$tags['toilets'] : null),
                ':operating_hours' => $tags['opening_hours'] ?? null,
                ':source_url' => 'https://www.openstreetmap.org/' . $type . '/' . $id,
                ':osm_type' => $type,
                ':osm_id' => (string)$id,
                ':osm_tags' => json_encode($tags, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)
            ]);
            $imported++;
        }
    }

    $pdo->commit();
} catch (Throwable $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    fwrite(STDERR, 'Import failed; database changes rolled back: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}

printf("Imported or refreshed %d OSM court records; skipped %d invalid records.\n", $imported, $skipped);
printf("Source: OpenStreetMap via Overpass. Official city verification is not performed by this import.\n");
