<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';
$test = require __DIR__ . "/../includes/crowd_test.php";
$table = $test ? "crowd_test_reports" : "crowd_reports";
header("Cache-Control: no-store");
try {
    $sql = "SELECT c.court_id, c.name, c.address, c.city, c.zip_code,
        c.neighborhood, c.latitude, c.longitude, c.court_type, c.court_size,
        c.hoop_count, c.is_free, c.lighting, c.parking, c.restrooms,
        c.court_condition, c.operating_hours, c.description, c.image_url,
        c.source_url, c.verified_at, r.average_rating,
        COALESCE(r.rating_count, 0) AS rating_count,
        cr.crowd_level, UNIX_TIMESTAMP(cr.reported_at) AS reported_epoch
        FROM courts c
        LEFT JOIN (SELECT court_id, AVG(rating) AS average_rating,
                   COUNT(*) AS rating_count FROM ratings
                   WHERE rating BETWEEN 1 AND 5 GROUP BY court_id) r
            ON r.court_id = c.court_id
        LEFT JOIN {$table} cr ON cr.report_id = (
            SELECT x.report_id FROM {$table} x
            WHERE x.court_id = c.court_id
              AND x.reported_at >= NOW() - INTERVAL 60 MINUTE
              AND x.reported_at <= NOW()
            ORDER BY x.reported_at DESC, x.report_id DESC LIMIT 1
        )
        WHERE c.is_active = 1 AND c.is_free = 1 ORDER BY c.name ASC";
    $courts = $pdo->query($sql)->fetchAll();
    echo json_encode(['success'=>true,'crowd_test_mode'=>$test,'total'=>count($courts),'courts'=>$courts], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    http_response_code(500);
    error_log($e->getMessage());
    echo json_encode(['success'=>false,'message'=>'Unable to retrieve courts.']);
}
