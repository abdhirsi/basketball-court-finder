<?php
declare(strict_types=1);

session_start();
require __DIR__ . '/includes/db.php';

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function requireAdmin(PDO $pdo): array
{
    if (empty($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    $stmt = $pdo->prepare('SELECT user_id, full_name, email, role FROM users WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user || $user['role'] !== 'admin') {
        http_response_code(403);
        echo '<!doctype html><meta charset="utf-8"><title>Forbidden</title><h1>403 — Administrator access required</h1>';
        exit;
    }

    return $user;
}

function scalar(PDO $pdo, string $sql): int
{
    return (int)$pdo->query($sql)->fetchColumn();
}

$admin = requireAdmin($pdo);

$feedback = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'] ?? '', (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        $feedback = 'The form session expired. Please try again.';
    } else {
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'toggle_court') {
            $courtId = filter_input(INPUT_POST, 'court_id', FILTER_VALIDATE_INT);
            if ($courtId) {
                $pdo->prepare('UPDATE courts SET is_active = NOT is_active WHERE court_id = ?')->execute([$courtId]);
                $feedback = 'Court status updated.';
            }
        } elseif ($action === 'resolve_issue') {
            $issueId = filter_input(INPUT_POST, 'issue_id', FILTER_VALIDATE_INT);
            $status = (string)($_POST['status'] ?? '');
            if ($issueId && in_array($status, ['pending', 'reviewing', 'resolved'], true)) {
                $pdo->prepare('UPDATE court_issues SET status = ? WHERE issue_id = ?')->execute([$status, $issueId]);
                $feedback = 'Issue status updated.';
            }
        } elseif ($action === 'submission') {
            $submissionId = filter_input(INPUT_POST, 'submission_id', FILTER_VALIDATE_INT);
            $status = (string)($_POST['status'] ?? '');
            if ($submissionId && in_array($status, ['approved', 'rejected'], true)) {
                $pdo->prepare('UPDATE court_submissions SET status = ? WHERE submission_id = ?')->execute([$status, $submissionId]);
                $feedback = 'Court submission updated.';
            }
        }
    }
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf = $_SESSION['csrf_token'];

$stats = [
    'courts' => scalar($pdo, 'SELECT COUNT(*) FROM courts'),
    'active_courts' => scalar($pdo, 'SELECT COUNT(*) FROM courts WHERE is_active = 1'),
    'users' => scalar($pdo, 'SELECT COUNT(*) FROM users'),
    'pending_submissions' => scalar($pdo, "SELECT COUNT(*) FROM court_submissions WHERE status = 'pending'"),
    'open_issues' => scalar($pdo, "SELECT COUNT(*) FROM court_issues WHERE status <> 'resolved'"),
    'reports' => scalar($pdo, 'SELECT COUNT(*) FROM crowd_reports')
];

$courts = $pdo->query('SELECT court_id, name, address, city, court_type, is_active, verified_at, updated_at FROM courts ORDER BY updated_at DESC LIMIT 100')->fetchAll();
$submissions = $pdo->query("SELECT submission_id, name, address, city, court_type, description, status, submitted_at FROM court_submissions ORDER BY submitted_at DESC LIMIT 50")->fetchAll();
$issues = $pdo->query("SELECT i.issue_id, i.issue_type, i.description, i.status, i.reported_at, c.name AS court_name, u.full_name FROM court_issues i JOIN courts c ON c.court_id = i.court_id JOIN users u ON u.user_id = i.user_id ORDER BY i.reported_at DESC LIMIT 50")->fetchAll();
$recentReports = $pdo->query("SELECT r.crowd_level, r.reported_at, c.name AS court_name, u.full_name FROM crowd_reports r JOIN courts c ON c.court_id = r.court_id JOIN users u ON u.user_id = r.user_id ORDER BY r.reported_at DESC LIMIT 20")->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard — Twin Cities Hoops</title>
    <style>
        :root { --ink:#182b1e; --green:#2f6b46; --pale:#edf3ed; --line:#d9dfd8; --amber:#fff1c9; --red:#a13c35; }
        * { box-sizing:border-box; }
        body { margin:0; font:16px system-ui,-apple-system,sans-serif; background:#f5f6f2; color:#202820; }
        .shell { display:grid; grid-template-columns:240px minmax(0,1fr); min-height:100vh; }
        aside { background:var(--ink); color:#fff; padding:24px 18px; }
        aside h1 { font-size:1.15rem; margin:0 0 24px; }
        aside nav { display:grid; gap:6px; }
        aside nav a { color:#edf3ed; text-decoration:none; padding:10px 12px; border-radius:7px; }
        aside nav a:hover { background:#294634; }
        main { min-width:0; padding:28px; }
        .top { display:flex; justify-content:space-between; align-items:start; gap:18px; }
        .top h2 { margin:0 0 4px; }
        .muted { color:#657064; }
        .feedback { padding:10px 12px; background:#deefdf; border:1px solid #b7d2ba; border-radius:7px; margin:16px 0; }
        .cards { display:grid; grid-template-columns:repeat(6,minmax(130px,1fr)); gap:12px; margin:22px 0; }
        .card { background:#fff; border:1px solid var(--line); border-radius:9px; padding:14px; }
        .card strong { display:block; font-size:1.7rem; color:var(--green); }
        .grid { display:grid; grid-template-columns:minmax(0,1.55fr) minmax(300px,.75fr); gap:16px; }
        section { background:#fff; border:1px solid var(--line); border-radius:9px; margin-bottom:16px; overflow:hidden; }
        section h3 { margin:0; padding:14px 16px; border-bottom:1px solid var(--line); }
        .table-wrap { overflow:auto; }
        table { width:100%; border-collapse:collapse; }
        th,td { text-align:left; padding:10px 12px; border-bottom:1px solid #edf0ec; vertical-align:top; }
        th { background:#fafbfa; font-size:.82rem; }
        td { font-size:.92rem; }
        .badge { display:inline-block; padding:3px 7px; border-radius:999px; background:var(--pale); font-size:.78rem; }
        .badge.pending,.badge.reviewing { background:var(--amber); }
        .badge.resolved,.badge.approved { background:#dff1df; }
        .badge.rejected { background:#f5dcda; color:var(--red); }
        form.inline { display:inline; }
        button,select { font:inherit; }
        button { border:1px solid var(--line); border-radius:6px; background:#fff; padding:6px 8px; cursor:pointer; }
        button.primary { background:var(--green); color:#fff; border-color:var(--green); }
        select { max-width:120px; padding:5px; border:1px solid var(--line); border-radius:6px; }
        .empty { padding:16px; color:#657064; }
        @media (max-width:1100px) { .cards { grid-template-columns:repeat(3,1fr); } .grid { grid-template-columns:1fr; } }
        @media (max-width:760px) { .shell { grid-template-columns:1fr; } aside { position:static; } aside nav { grid-template-columns:repeat(2,minmax(0,1fr)); } main { padding:18px; } .cards { grid-template-columns:repeat(2,1fr); } .top { flex-direction:column; } }
    </style>
</head>
<body>
<div class="shell">
    <aside>
        <h1>🏀 Twin Cities Hoops</h1>
        <nav aria-label="Admin navigation">
            <a href="#overview">Overview</a>
            <a href="#courts">Courts</a>
            <a href="#submissions">Submissions</a>
            <a href="#issues">Issues</a>
            <a href="#reports">Crowd reports</a>
            <a href="index.php">Public site</a>
        </nav>
    </aside>
    <main>
        <div class="top" id="overview">
            <div><h2>Administration</h2><div class="muted">Signed in as <?= e($admin['full_name']) ?></div></div>
            <a href="logout.php">Sign out</a>
        </div>
        <?php if ($feedback): ?><div class="feedback" role="status"><?= e($feedback) ?></div><?php endif; ?>

        <div class="cards">
            <div class="card"><strong><?= $stats['courts'] ?></strong>Total courts</div>
            <div class="card"><strong><?= $stats['active_courts'] ?></strong>Active courts</div>
            <div class="card"><strong><?= $stats['users'] ?></strong>Users</div>
            <div class="card"><strong><?= $stats['pending_submissions'] ?></strong>Pending submissions</div>
            <div class="card"><strong><?= $stats['open_issues'] ?></strong>Open issues</div>
            <div class="card"><strong><?= $stats['reports'] ?></strong>Crowd reports</div>
        </div>

        <div class="grid">
            <div>
                <section id="courts">
                    <h3>Recent courts</h3>
                    <div class="table-wrap">
                        <table><thead><tr><th>Name</th><th>City</th><th>Type</th><th>Verified</th><th>Status</th></tr></thead><tbody>
                        <?php foreach ($courts as $court): ?>
                        <tr>
                            <td><?= e($court['name']) ?><div class="muted"><?= e($court['address']) ?></div></td>
                            <td><?= e($court['city']) ?></td>
                            <td><?= e($court['court_type']) ?></td>
                            <td><?= e($court['verified_at'] ?: 'Not verified') ?></td>
                            <td><form class="inline" method="post"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="toggle_court"><input type="hidden" name="court_id" value="<?= e($court['court_id']) ?>"><button type="submit" class="<?= $court['is_active'] ? '' : 'primary' ?>"><?= $court['is_active'] ? 'Deactivate' : 'Activate' ?></button></form></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody></table>
                        <?php if (!$courts): ?><div class="empty">No courts in the database.</div><?php endif; ?>
                    </div>
                </section>

                <section id="submissions">
                    <h3>Court submissions</h3>
                    <div class="table-wrap">
                        <table><thead><tr><th>Submission</th><th>City</th><th>Type</th><th>Status</th><th>Action</th></tr></thead><tbody>
                        <?php foreach ($submissions as $submission): ?>
                        <tr><td><?= e($submission['name']) ?><div class="muted"><?= e($submission['address']) ?></div></td><td><?= e($submission['city']) ?></td><td><?= e($submission['court_type']) ?></td><td><span class="badge <?= e($submission['status']) ?>"><?= e($submission['status']) ?></span></td><td><?php if ($submission['status'] === 'pending'): ?><form class="inline" method="post"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="submission"><input type="hidden" name="submission_id" value="<?= e($submission['submission_id']) ?>"><button name="status" value="approved" class="primary">Approve</button> <button name="status" value="rejected">Reject</button></form><?php endif; ?></td></tr>
                        <?php endforeach; ?>
                        </tbody></table>
                        <?php if (!$submissions): ?><div class="empty">No court submissions.</div><?php endif; ?>
                    </div>
                </section>

                <section id="issues">
                    <h3>Court issues</h3>
                    <div class="table-wrap">
                        <table><thead><tr><th>Court</th><th>Issue</th><th>Reporter</th><th>Status</th></tr></thead><tbody>
                        <?php foreach ($issues as $issue): ?>
                        <tr><td><?= e($issue['court_name']) ?></td><td><?= e($issue['issue_type']) ?><div class="muted"><?= e($issue['description']) ?></div></td><td><?= e($issue['full_name']) ?></td><td><form class="inline" method="post"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="resolve_issue"><input type="hidden" name="issue_id" value="<?= e($issue['issue_id']) ?>"><select name="status" aria-label="Issue status"><option value="pending" <?= $issue['status'] === 'pending' ? 'selected' : '' ?>>Pending</option><option value="reviewing" <?= $issue['status'] === 'reviewing' ? 'selected' : '' ?>>Reviewing</option><option value="resolved" <?= $issue['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option></select> <button type="submit">Save</button></form></td></tr>
                        <?php endforeach; ?>
                        </tbody></table>
                        <?php if (!$issues): ?><div class="empty">No court issues.</div><?php endif; ?>
                    </div>
                </section>
            </div>

            <div>
                <section id="reports">
                    <h3>Recent crowd reports</h3>
                    <div class="table-wrap">
                        <table><thead><tr><th>Court</th><th>Report</th></tr></thead><tbody>
                        <?php foreach ($recentReports as $report): ?>
                        <tr><td><?= e($report['court_name']) ?><div class="muted"><?= e($report['full_name']) ?></div></td><td><span class="badge <?= e($report['crowd_level']) ?>"><?= e($report['crowd_level']) ?></span><div class="muted"><?= e($report['reported_at']) ?></div></td></tr>
                        <?php endforeach; ?>
                        </tbody></table>
                        <?php if (!$recentReports): ?><div class="empty">No crowd reports.</div><?php endif; ?>
                    </div>
                </section>
            </div>
        </div>
    </main>
</div>
</body>
</html>
