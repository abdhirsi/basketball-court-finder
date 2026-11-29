<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/../includes/db.php';

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}
$auth = $pdo->prepare('SELECT user_id, full_name, role FROM users WHERE user_id = ?');
$auth->execute([$_SESSION['user_id']]);
$admin = $auth->fetch();
if (!$admin || $admin['role'] !== 'admin') {
    http_response_code(403);
    exit('<!doctype html><meta charset="utf-8"><title>Forbidden</title><h1>403 — Administrator access required</h1>');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];
$error = '';

$cities = ['Minneapolis', 'Saint Paul'];
$types = ['indoor', 'outdoor'];
$sizes = ['full', 'half', 'both', 'unknown'];
$conditions = ['excellent', 'good', 'fair', 'poor', 'unknown'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        $error = 'Form session expired. Reload and try again.';
    } else {
        $action = (string)($_POST['action'] ?? '');
        $courtId = filter_var($_POST['court_id'] ?? null, FILTER_VALIDATE_INT);
        try {
            if (in_array($action, ['archive', 'restore'], true)) {
                if (!$courtId || $courtId < 1) {
                    throw new InvalidArgumentException('Invalid court selected.');
                }
                $stmt = $pdo->prepare('UPDATE courts SET is_active = :active WHERE court_id = :id');
                $stmt->execute([':active' => $action === 'restore' ? 1 : 0, ':id' => $courtId]);
                header('Location: admin.php?notice=' . ($action === 'archive' ? 'archived' : 'restored') . '#courts');
                exit;
            }

            if ($action === 'save_court') {
                $name = trim((string)($_POST['name'] ?? ''));
                $address = trim((string)($_POST['address'] ?? ''));
                $city = (string)($_POST['city'] ?? '');
                $type = (string)($_POST['court_type'] ?? '');
                $size = (string)($_POST['court_size'] ?? 'unknown');
                $condition = (string)($_POST['court_condition'] ?? 'unknown');
                $lat = filter_var($_POST['latitude'] ?? null, FILTER_VALIDATE_FLOAT);
                $lon = filter_var($_POST['longitude'] ?? null, FILTER_VALIDATE_FLOAT);
                $zip = trim((string)($_POST['zip_code'] ?? ''));
                $neighborhood = trim((string)($_POST['neighborhood'] ?? ''));
                $hoopsRaw = trim((string)($_POST['hoop_count'] ?? ''));
                $hoops = $hoopsRaw === '' ? null : filter_var($hoopsRaw, FILTER_VALIDATE_INT);
                $free = in_array($_POST['is_free'] ?? '', ['0', '1'], true) ? (int)$_POST['is_free'] : null;
                $lighting = in_array($_POST['lighting'] ?? '', ['0', '1'], true) ? (int)$_POST['lighting'] : null;
                $parking = in_array($_POST['parking'] ?? '', ['0', '1'], true) ? (int)$_POST['parking'] : null;
                $restrooms = in_array($_POST['restrooms'] ?? '', ['0', '1'], true) ? (int)$_POST['restrooms'] : null;
                $hours = trim((string)($_POST['operating_hours'] ?? ''));
                $description = trim((string)($_POST['description'] ?? ''));
                $imageUrl = trim((string)($_POST['image_url'] ?? ''));
                $sourceUrl = trim((string)($_POST['source_url'] ?? ''));

                if ($name === '' || strlen($name) > 150) throw new InvalidArgumentException('Court name is required (maximum 150 characters).');
                if ($address === '' || strlen($address) > 255) throw new InvalidArgumentException('Address is required (maximum 255 characters).');
                if (!in_array($city, $cities, true)) throw new InvalidArgumentException('Choose a valid city.');
                if (!in_array($type, $types, true) || !in_array($size, $sizes, true) || !in_array($condition, $conditions, true)) throw new InvalidArgumentException('Choose valid court type, size, and condition values.');
                if ($lat === false || $lon === false || $lat < -90 || $lat > 90 || $lon < -180 || $lon > 180) throw new InvalidArgumentException('Enter valid coordinates.');
                if ($hoopsRaw !== '' && ($hoops === false || $hoops < 0)) throw new InvalidArgumentException('Hoop count must be a non-negative whole number.');
                if (strlen($zip) > 10 || strlen($neighborhood) > 100 || strlen($imageUrl) > 500 || strlen($sourceUrl) > 500) throw new InvalidArgumentException('An optional field exceeds its maximum length.');
                foreach ([$imageUrl, $sourceUrl] as $url) {
                    if ($url !== '' && filter_var($url, FILTER_VALIDATE_URL) === false) throw new InvalidArgumentException('Image and source URLs must be valid URLs.');
                }

                $values = [
                    ':name' => $name, ':address' => $address, ':city' => $city,
                    ':zip_code' => $zip === '' ? null : $zip,
                    ':neighborhood' => $neighborhood === '' ? null : $neighborhood,
                    ':latitude' => $lat, ':longitude' => $lon, ':court_type' => $type,
                    ':court_size' => $size, ':hoop_count' => $hoops,
                    ':is_free' => $free, ':lighting' => $lighting, ':parking' => $parking,
                    ':restrooms' => $restrooms, ':court_condition' => $condition,
                    ':operating_hours' => $hours === '' ? null : $hours,
                    ':description' => $description === '' ? null : $description,
                    ':image_url' => $imageUrl === '' ? null : $imageUrl,
                    ':source_url' => $sourceUrl === '' ? null : $sourceUrl,
                    ':verified_at' => isset($_POST['mark_verified']) ? date('Y-m-d') : null
                ];

                if ($courtId && $courtId > 0) {
                    $values[':court_id'] = $courtId;
                    $sql = 'UPDATE courts SET name=:name,address=:address,city=:city,zip_code=:zip_code,neighborhood=:neighborhood,latitude=:latitude,longitude=:longitude,court_type=:court_type,court_size=:court_size,hoop_count=:hoop_count,is_free=:is_free,lighting=:lighting,parking=:parking,restrooms=:restrooms,court_condition=:court_condition,operating_hours=:operating_hours,description=:description,image_url=:image_url,source_url=:source_url,verified_at=COALESCE(:verified_at,verified_at) WHERE court_id=:court_id';
                    $pdo->prepare($sql)->execute($values);
                    header('Location: admin.php?notice=updated#courts');
                } else {
                    $sql = 'INSERT INTO courts (name,address,city,zip_code,neighborhood,latitude,longitude,court_type,court_size,hoop_count,is_free,lighting,parking,restrooms,court_condition,operating_hours,description,image_url,source_url,verified_at,is_active) VALUES (:name,:address,:city,:zip_code,:neighborhood,:latitude,:longitude,:court_type,:court_size,:hoop_count,:is_free,:lighting,:parking,:restrooms,:court_condition,:operating_hours,:description,:image_url,:source_url,:verified_at,1)';
                    $pdo->prepare($sql)->execute($values);
                    header('Location: admin.php?notice=added#courts');
                }
                exit;
            }

            if ($action === 'resolve_issue') {
                $issueId = filter_var($_POST['issue_id'] ?? null, FILTER_VALIDATE_INT);
                $status = (string)($_POST['status'] ?? '');
                if ($issueId && in_array($status, ['pending', 'reviewing', 'resolved'], true)) {
                    $pdo->prepare('UPDATE court_issues SET status = ? WHERE issue_id = ?')->execute([$status, $issueId]);
                    header('Location: admin.php?notice=issue_updated#issues');
                    exit;
                }
            } elseif ($action === 'submission') {
                $submissionId = filter_var($_POST['submission_id'] ?? null, FILTER_VALIDATE_INT);
                $status = (string)($_POST['status'] ?? '');
                if ($submissionId && in_array($status, ['approved', 'rejected'], true)) {
                    $pdo->prepare('UPDATE court_submissions SET status = ? WHERE submission_id = ?')->execute([$status, $submissionId]);
                    header('Location: admin.php?notice=submission_updated#submissions');
                    exit;
                }
            }
        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'Could not save court changes. Check the values and database constraints.';
        }
    }
}

$notices = ['added'=>'Court added.','updated'=>'Court changes saved.','archived'=>'Court archived.','restored'=>'Court restored.','issue_updated'=>'Issue status updated.','submission_updated'=>'Submission status updated.'];
$notice = $notices[(string)($_GET['notice'] ?? '')] ?? '';
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT);
$editing = null;
if ($editId) {
    $stmt = $pdo->prepare('SELECT * FROM courts WHERE court_id = ?');
    $stmt->execute([$editId]);
    $editing = $stmt->fetch() ?: null;
}
$formCourt = $editing ?? [];
function field(array $row, string $key, mixed $default = ''): string { return e($row[$key] ?? $default); }
function selected(array $row, string $key, string $value, string $default = ''): string { return (string)($row[$key] ?? $default) === $value ? ' selected' : ''; }
function scalar(PDO $pdo, string $sql): int { return (int)$pdo->query($sql)->fetchColumn(); }

$stats = [
    'courts'=>scalar($pdo,'SELECT COUNT(*) FROM courts'),
    'active'=>scalar($pdo,'SELECT COUNT(*) FROM courts WHERE is_active=1'),
    'users'=>scalar($pdo,'SELECT COUNT(*) FROM users'),
    'submissions'=>scalar($pdo,"SELECT COUNT(*) FROM court_submissions WHERE status='pending'"),
    'issues'=>scalar($pdo,"SELECT COUNT(*) FROM court_issues WHERE status<>'resolved'"),
    'reports'=>scalar($pdo,'SELECT COUNT(*) FROM crowd_reports')
];
$courts = $pdo->query('SELECT court_id,name,address,city,court_type,is_active,verified_at,updated_at FROM courts ORDER BY is_active DESC,updated_at DESC LIMIT 200')->fetchAll();
$submissions = $pdo->query('SELECT submission_id,name,address,city,court_type,description,status,submitted_at FROM court_submissions ORDER BY submitted_at DESC LIMIT 50')->fetchAll();
$issues = $pdo->query('SELECT i.issue_id,i.issue_type,i.description,i.status,i.reported_at,c.name AS court_name,u.full_name FROM court_issues i JOIN courts c ON c.court_id=i.court_id JOIN users u ON u.user_id=i.user_id ORDER BY i.reported_at DESC LIMIT 50')->fetchAll();
$reports = $pdo->query('SELECT r.crowd_level,r.reported_at,c.name AS court_name,u.full_name FROM crowd_reports r JOIN courts c ON c.court_id=r.court_id JOIN users u ON u.user_id=r.user_id ORDER BY r.reported_at DESC LIMIT 20')->fetchAll();
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Dashboard — Twin Cities Hoops</title>
<style>
:root{--ink:#182b1e;--green:#2f6b46;--line:#d9dfd8;--amber:#fff1c9;--red:#a13c35}*{box-sizing:border-box}body{margin:0;font:15px system-ui,sans-serif;background:#f5f6f2;color:#202820}.shell{display:grid;grid-template-columns:220px minmax(0,1fr);min-height:100vh}aside{background:var(--ink);color:white;padding:22px 16px}aside h1{font-size:1.1rem;margin:0 0 24px}nav{display:grid;gap:6px}nav a{color:#edf3ed;text-decoration:none;padding:10px;border-radius:7px}nav a:hover{background:#294634}main{min-width:0;padding:26px}.top{display:flex;justify-content:space-between;align-items:start}.top h2{margin:0 0 5px}.muted{color:#657064}.feedback,.error{padding:10px 12px;border-radius:7px;margin:14px 0}.feedback{background:#deefdf}.error{background:#f7e1df;color:#762d28}.cards{display:grid;grid-template-columns:repeat(6,minmax(115px,1fr));gap:10px;margin:20px 0}.card,section{background:white;border:1px solid var(--line);border-radius:9px}.card{padding:13px}.card strong{display:block;font-size:1.6rem;color:var(--green)}.grid{display:grid;grid-template-columns:minmax(0,1.5fr) minmax(280px,.8fr);gap:14px}section{margin-bottom:15px;overflow:hidden}section h3{margin:0;padding:13px 15px;border-bottom:1px solid var(--line)}.body{padding:15px}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse}th,td{text-align:left;padding:9px 10px;border-bottom:1px solid #edf0ec;vertical-align:top}th{background:#fafbfa;font-size:.82rem}td{font-size:.9rem}.badge{display:inline-block;padding:3px 7px;border-radius:999px;background:#edf3ed;font-size:.78rem}.badge.pending,.badge.reviewing{background:var(--amber)}.badge.resolved,.badge.approved{background:#dff1df}.badge.rejected{background:#f5dcda;color:var(--red)}form.inline{display:inline}button,.button,select,input,textarea{font:inherit}button,.button{border:1px solid var(--line);border-radius:6px;background:white;padding:7px 9px;cursor:pointer;text-decoration:none;color:inherit}button.primary,.button.primary{background:var(--green);color:white;border-color:var(--green)}button.danger{color:var(--red)}select{max-width:125px;padding:5px;border:1px solid var(--line);border-radius:6px}.empty{padding:15px;color:#657064}.court-form{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:11px}.court-form label{display:grid;gap:4px;font-size:.88rem}.court-form input,.court-form select,.court-form textarea{width:100%;padding:8px;border:1px solid #cbd2c9;border-radius:6px;background:white}.court-form textarea{min-height:75px}.span2{grid-column:1/-1}.checkrow,.actions{display:flex;flex-wrap:wrap;gap:10px;align-items:center}.checkrow label{display:flex;align-items:center;gap:5px}.form-note{font-size:.82rem;color:#657064}.archived{color:var(--red)}@media(max-width:1100px){.cards{grid-template-columns:repeat(3,1fr)}.grid{grid-template-columns:1fr}}@media(max-width:760px){.shell{grid-template-columns:1fr}nav{grid-template-columns:repeat(2,1fr)}main{padding:16px}.cards{grid-template-columns:repeat(2,1fr)}.top{gap:12px;flex-direction:column}.court-form{grid-template-columns:1fr}.span2{grid-column:auto}}
</style></head>
<body><div class="shell"><aside><h1>🏀 Twin Cities Hoops</h1><nav aria-label="Admin navigation"><a href="#overview">Overview</a><a href="#courts">Courts</a><a href="#court-form">Add court</a><a href="#submissions">Submissions</a><a href="#issues">Issues</a><a href="#reports">Crowd reports</a><a href="../index.php">Public site</a></nav></aside>
<main><div class="top" id="overview"><div><h2>Administration</h2><div class="muted">Signed in as <?= e($admin['full_name']) ?></div></div><a href="../logout.php">Sign out</a></div>
<?php if($notice):?><div class="feedback" role="status"><?=e($notice)?></div><?php endif;?><?php if($error):?><div class="error" role="alert"><?=e($error)?></div><?php endif;?>
<div class="cards"><div class="card"><strong><?=$stats['courts']?></strong>Total courts</div><div class="card"><strong><?=$stats['active']?></strong>Active courts</div><div class="card"><strong><?=$stats['users']?></strong>Users</div><div class="card"><strong><?=$stats['submissions']?></strong>Pending submissions</div><div class="card"><strong><?=$stats['issues']?></strong>Open issues</div><div class="card"><strong><?=$stats['reports']?></strong>Crowd reports</div></div>
<div class="grid"><div>
<section id="court-form"><h3><?=$editing?'Edit court: '.e($editing['name']):'Add a court'?></h3><div class="body"><form method="post" action="admin.php#court-form"><input type="hidden" name="csrf" value="<?=e($csrf)?>"><input type="hidden" name="action" value="save_court"><input type="hidden" name="court_id" value="<?=e($editing['court_id']??'')?>"><div class="court-form">
<label>Court name *<input name="name" maxlength="150" required value="<?=field($formCourt,'name')?>"></label><label>Address *<input name="address" maxlength="255" required value="<?=field($formCourt,'address')?>"></label>
<label>City *<select name="city" required><option value="">Choose city</option><option value="Minneapolis"<?=selected($formCourt,'city','Minneapolis')?>>Minneapolis</option><option value="Saint Paul"<?=selected($formCourt,'city','Saint Paul')?>>Saint Paul</option></select></label>
<label>Type *<select name="court_type" required><option value="indoor"<?=selected($formCourt,'court_type','indoor')?>>Indoor</option><option value="outdoor"<?=selected($formCourt,'court_type','outdoor','outdoor')?>>Outdoor</option></select></label>
<label>Latitude *<input type="number" name="latitude" step="any" min="-90" max="90" required value="<?=field($formCourt,'latitude')?>"></label><label>Longitude *<input type="number" name="longitude" step="any" min="-180" max="180" required value="<?=field($formCourt,'longitude')?>"></label>
<label>ZIP code<input name="zip_code" maxlength="10" value="<?=field($formCourt,'zip_code')?>"></label><label>Neighborhood<input name="neighborhood" maxlength="100" value="<?=field($formCourt,'neighborhood')?>"></label>
<label>Size<select name="court_size"><?php foreach($sizes as $v):?><option value="<?=e($v)?>"<?=selected($formCourt,'court_size',$v,'unknown')?>><?=e(ucfirst($v))?></option><?php endforeach;?></select></label><label>Hoop count<input type="number" name="hoop_count" min="0" step="1" value="<?=field($formCourt,'hoop_count')?>"></label>
<label>Condition<select name="court_condition"><?php foreach($conditions as $v):?><option value="<?=e($v)?>"<?=selected($formCourt,'court_condition',$v,'unknown')?>><?=e(ucfirst($v))?></option><?php endforeach;?></select></label><label>Operating hours<input name="operating_hours" value="<?=field($formCourt,'operating_hours')?>" placeholder="Unknown if blank"></label>
<div class="span2 checkrow"><?php foreach(['is_free'=>'Free access','lighting'=>'Lighting','parking'=>'Parking','restrooms'=>'Restrooms'] as $key=>$label):?><label><?=e($label)?><select name="<?=e($key)?>"><option value="">Unknown</option><option value="1"<?=selected($formCourt,$key,'1')?>>Yes</option><option value="0"<?=selected($formCourt,$key,'0')?>>No</option></select></label><?php endforeach;?></div>
<label class="span2">Description<textarea name="description"><?=field($formCourt,'description')?></textarea></label><label>Image URL<input type="url" name="image_url" maxlength="500" value="<?=field($formCourt,'image_url')?>"></label><label>Source URL<input type="url" name="source_url" maxlength="500" value="<?=field($formCourt,'source_url')?>"></label>
<label class="span2 checkrow"><span><input type="checkbox" name="mark_verified" value="1"> Mark verified today</span><span class="form-note">Only mark after independent verification.</span></label><div class="span2 actions"><button class="primary"><?=$editing?'Save changes':'Add court'?></button><?php if($editing):?><a class="button" href="admin.php#courts">Cancel</a><?php endif;?></div>
</div></form></div></section>
<section id="courts"><h3>Courts</h3><div class="table-wrap"><table><thead><tr><th>Court</th><th>City / type</th><th>Verified</th><th>Actions</th></tr></thead><tbody><?php foreach($courts as $court):?><tr><td><?=e($court['name'])?><div class="muted"><?=e($court['address'])?></div><?php if(!$court['is_active']):?><span class="archived">Archived</span><?php endif;?></td><td><?=e($court['city'])?><br><?=e($court['court_type'])?></td><td><?=e($court['verified_at']?:'Not verified')?></td><td><div class="actions"><a class="button" href="admin.php?edit=<?=(int)$court['court_id']?>#court-form">Edit</a><form class="inline" method="post"><input type="hidden" name="csrf" value="<?=e($csrf)?>"><input type="hidden" name="court_id" value="<?=(int)$court['court_id']?>"><button class="<?=$court['is_active']?'danger':'primary'?>" name="action" value="<?=$court['is_active']?'archive':'restore'?>"><?=$court['is_active']?'Archive':'Restore'?></button></form></div></td></tr><?php endforeach;?></tbody></table><?php if(!$courts):?><div class="empty">No courts in the database.</div><?php endif;?></div></section>
<section id="submissions"><h3>Court submissions</h3><div class="table-wrap"><table><thead><tr><th>Submission</th><th>City / type</th><th>Status</th><th>Action</th></tr></thead><tbody><?php foreach($submissions as $s):?><tr><td><?=e($s['name'])?><div class="muted"><?=e($s['address'])?></div></td><td><?=e($s['city'])?><br><?=e($s['court_type'])?></td><td><span class="badge <?=e($s['status'])?>"><?=e($s['status'])?></span></td><td><?php if($s['status']==='pending'):?><form class="inline" method="post"><input type="hidden" name="csrf" value="<?=e($csrf)?>"><input type="hidden" name="action" value="submission"><input type="hidden" name="submission_id" value="<?=(int)$s['submission_id']?>"><button class="primary" name="status" value="approved">Approve</button> <button name="status" value="rejected">Reject</button></form><?php endif;?></td></tr><?php endforeach;?></tbody></table><?php if(!$submissions):?><div class="empty">No court submissions.</div><?php endif;?></div></section>
<section id="issues"><h3>Court issues</h3><div class="table-wrap"><table><thead><tr><th>Court / issue</th><th>Reporter</th><th>Status</th></tr></thead><tbody><?php foreach($issues as $i):?><tr><td><?=e($i['court_name'])?><div><?=e($i['issue_type'])?></div><div class="muted"><?=e($i['description'])?></div></td><td><?=e($i['full_name'])?></td><td><form class="inline" method="post"><input type="hidden" name="csrf" value="<?=e($csrf)?>"><input type="hidden" name="action" value="resolve_issue"><input type="hidden" name="issue_id" value="<?=(int)$i['issue_id']?>"><select name="status"><option value="pending"<?=selected($i,'status','pending')?>>Pending</option><option value="reviewing"<?=selected($i,'status','reviewing')?>>Reviewing</option><option value="resolved"<?=selected($i,'status','resolved')?>>Resolved</option></select> <button>Save</button></form></td></tr><?php endforeach;?></tbody></table><?php if(!$issues):?><div class="empty">No court issues.</div><?php endif;?></div></section>
</div><div><section id="reports"><h3>Recent crowd reports</h3><div class="table-wrap"><table><thead><tr><th>Court</th><th>Report</th></tr></thead><tbody><?php foreach($reports as $r):?><tr><td><?=e($r['court_name'])?><div class="muted"><?=e($r['full_name'])?></div></td><td><span class="badge"><?=e($r['crowd_level'])?></span><div class="muted"><?=e($r['reported_at'])?></div></td></tr><?php endforeach;?></tbody></table><?php if(!$reports):?><div class="empty">No crowd reports.</div><?php endif;?></div></section></div></div>
</main></div></body></html>
