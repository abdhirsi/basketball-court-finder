<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function reply($status,$data){http_response_code($status);echo json_encode($data);exit;}
if (!(require __DIR__.'/../includes/crowd_test.php')) reply(403,['success'=>false,'message'=>'Testing mode disabled.']);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || ($_SERVER['HTTP_X_CROWD_TEST'] ?? '') !== '1' || stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== 0) reply(405,['success'=>false,'message'=>'Invalid request.']);
$body=json_decode(file_get_contents('php://input'),true);
$id=filter_var($body['court_id'] ?? null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
$level=$body['level'] ?? '';
if (!$id || !in_array($level,['empty','moderate','crowded'],true)) reply(400,['success'=>false,'message'=>'Invalid court or crowd level.']);
session_start();
if (time()-($_SESSION['last_crowd_test'] ?? 0)<2) reply(429,['success'=>false,'message'=>'Please wait two seconds.']);
require __DIR__.'/../includes/db.php';
try {
 $q=$pdo->prepare('INSERT INTO crowd_test_reports (court_id,crowd_level) SELECT court_id,? FROM courts WHERE court_id=? AND is_active=1 AND is_free=1');
 $q->execute([$level,$id]);
 if (!$q->rowCount()) reply(404,['success'=>false,'message'=>'Court unavailable.']);
 $_SESSION['last_crowd_test']=time();
 reply(200,['success'=>true]);
} catch(Throwable $e){error_log($e->getMessage());reply(500,['success'=>false,'message'=>'Could not save report.']);}
