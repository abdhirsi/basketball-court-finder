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
$feedback = '';
$error = '';

function scalar(PDO $pdo, string $sql): int
{
    return (int)$pdo->query($sql)->fetchColumn();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        $error = 'The form session expired. Please reload and try again.';
    } else {
        $action = (string)($_POST['action'] ?? '');

        try {
            if ($action === 'user_role') {
                $userId = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
                $role = (string)($_POST['role'] ?? '');
                if (!$userId) throw new InvalidArgumentException('Invalid user selected.');
                if (!in_array($role, ['user', 'admin'], true)) throw new InvalidArgumentException('Invalid role selected.');
                if ($userId === (int)$admin['user_id'] && $role !== 'admin') throw new InvalidArgumentException('You cannot remove your own administrator role.');
                $pdo->prepare('UPDATE users SET role = ? WHERE user_id = ?')->execute([$role, $userId]);
                $feedback = 'User role updated.';
            } elseif ($action === 'user_delete') {
                $userId = filter_var($_POST['user_id'] ?? null, FILTER_VALIDATE_INT);
                if (!$userId) throw new InvalidArgumentException('Invalid user selected.');
                if ($userId === (int)$admin['user_id']) throw new InvalidArgumentException('You cannot delete your own account.');
                $pdo->prepare('DELETE FROM users WHERE user_id = ?')->execute([$userId]);
                $feedback = 'User deleted.';
            } elseif ($action === 'submission') {
                $submissionId = filter_var($_POST['submission_id'] ?? null, FILTER_VALIDATE_INT);
                $status = (string)($_POST['status'] ?? '');
                if (!$submissionId) throw new InvalidArgumentException('Invalid submission selected.');
                if (!in_array($status, ['pending', 'approved', 'rejected'], true)) throw new InvalidArgumentException('Invalid submission status.');
                $pdo->prepare('UPDATE court_submissions SET status = ? WHERE submission_id = ?')->execute([$status, $submissionId]);
                $feedback = 'Court submission updated.';
            } elseif ($action === 'issue_status') {
                $issueId = filter_var($_POST['issue_id'] ?? null, FILTER_VALIDATE_INT);
                $status = (string)($_POST['status'] ?? '');
                if (!$issueId) throw new InvalidArgumentException('Invalid issue selected.');
                if (!in_array($status, ['pending', 'reviewing', 'resolved'], true)) throw new InvalidArgumentException('Invalid issue status.');
                $pdo->prepare('UPDATE court_issues SET status = ? WHERE issue_id = ?')->execute([$status, $issueId]);
                $feedback = 'Issue report updated.';
            } elseif ($action === 'issue_delete') {
                $issueId = filter_var($_POST['issue_id'] ?? null, FILTER_VALIDATE_INT);
                if (!$issueId) throw new InvalidArgumentException('Invalid issue selected.');
                $pdo->prepare('DELETE FROM court_issues WHERE issue_id = ?')->execute([$issueId]);
                $feedback = 'Issue report deleted.';
            }
        } catch (InvalidArgumentException $exception) {
            $error = $exception->getMessage();
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'The database could not complete the requested change.';
        }
    }
}

$stats = [
    'courts' => scalar($pdo, 'SELECT COUNT(*) FROM courts'),
    'users' => scalar($pdo, 'SELECT COUNT(*) FROM users'),
    'pending_submissions' => scalar($pdo, "SELECT COUNT(*) FROM court_submissions WHERE status = 'pending'"),
    'open_issues' => scalar($pdo, "SELECT COUNT(*) FROM court_issues WHERE status <> 'resolved'")
];

$users = $pdo->query('SELECT user_id, full_name, email, role, created_at FROM users ORDER BY created_at DESC LIMIT 200')->fetchAll();
$submissions = $pdo->query("SELECT submission_id, name, address, city, court_type, description, status, submitted_at FROM court_submissions ORDER BY submitted_at DESC LIMIT 100")->fetchAll();
$issues = $pdo->query("SELECT i.issue_id, i.issue_type, i.description, i.status, i.reported_at, c.name AS court_name, u.full_name AS reporter FROM court_issues i JOIN courts c ON c.court_id = i.court_id JOIN users u ON u.user_id = i.user_id ORDER BY i.reported_at DESC LIMIT 100")->fetchAll();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Users and Reports — Twin Cities Hoops</title>
    <style>
        :root { --ink:#182b1e; --green:#2f6b46; --line:#d9dfd8; --amber:#fff1c9; --danger:#a13c35; }
        * { box-sizing:border-box; }
        body { margin:0; font:15px system-ui,sans-serif; background:#f5f6f2; color:#202820; }
        .shell { display:grid; grid-template-columns:220px minmax(0,1fr); min-height:100vh; }
        aside { background:var(--ink); color:white; padding:22px 16px; }
        aside h1 { font-size:1.1rem; margin:0 0 24px; }
        nav { display:grid; gap:6px; }
        nav a { color:#edf3ed; text-decoration:none; padding:10px; border-radius:7px; }
        nav a:hover { background:#294634; }
        main { min-width:0; padding:26px; }
        .top { display:flex; justify-content:space-between; gap:12px; }
        .top h2 { margin:0 0 5px; }
        .muted { color:#657064; }
        .feedback,.error { padding:10px 12px; border-radius:7px; margin:14px 0; }
        .feedback { background:#deefdf; }
        .error { background:#f7e1df; color:#762d28; }
        .cards { display:grid; grid-template-columns:repeat(4,minmax(130px,1fr)); gap:10px; margin:20px 0; }
        .card,section { background:white; border:1px solid var(--line); border-radius:9px; }
        .card { padding:13px; }
        .card strong { display:block; font-size:1.6rem; color:var(--green); }
        section { margin-bottom:15px; overflow:hidden; }
        section h3 { margin:0; padding:13px 15px; border-bottom:1px solid var(--line); }
        .table-wrap { overflow:auto; }
        table { width:100%; border-collapse:collapse; }
        th,td { text-align:left; padding:9px 10px; border-bottom:1px solid #edf0ec; vertical-align:top; }
        th { background:#fafbfa; font-size:.82rem; }
        td { font-size:.9rem; }
        .badge { display:inline-block; padding:3px 7px; border-radius:999px; background:#edf3ed; font-size:.78rem; }
        .badge.pending,.badge.reviewing { background:var(--amber); }
        .badge.resolved,.badge.approved { background:#dff1df; }
        .badge.rejected { background:#f5dcda; color:var(--danger); }
        form.inline { display:inline; }
        select,button { font:inherit; }
        select { padding:5px; border:1px solid var(--line); border-radius:6px; }
        button { border:1px solid var(--line); border-radius:6px; background:white; padding:7px 9px; cursor:pointer; }
        button.primary { background:var(--green); color:white; border-color:var(--green); }
        button.danger { color:var(--danger); }
        .actions { display:flex; align-items:center; flex-wrap:wrap; gap:8px; }
        .empty { padding:15px; color:#657064; }
        @media(max-width:1000px) { .cards { grid-template-columns:repeat(2,1fr); } }
        @media(max-width:760px) {
            .shell { grid-template-columns:1fr; }
            nav { grid-template-columns:repeat(2,1fr); }
            main { padding:16px; }
            .top { flex-direction:column; }
        }
    </style>
</head>
<body>
<div class="shell">
    <aside>
        <h1>🏀 Twin Cities Hoops</h1>
        <nav><a href="#overview">Overview</a><a href="#users">Users</a><a href="#submissions">Court submissions</a><a href="#issues">Issue reports</a><a href="../index.php">Public site</a></nav>
    </aside>
    <main>
        <div class="top" id="overview"><div><h2>Administration</h2><div class="muted">Signed in as <?= e($admin['full_name']) ?></div></div><a href="../logout.php">Sign out</a></div>
        <?php if ($feedback): ?><div class="feedback" role="status"><?= e($feedback) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="error" role="alert"><?= e($error) ?></div><?php endif; ?>

        <div class="cards">
            <div class="card"><strong><?= $stats['courts'] ?></strong>Total courts</div>
            <div class="card"><strong><?= $stats['users'] ?></strong>Users</div>
            <div class="card"><strong><?= $stats['pending_submissions'] ?></strong>Pending submissions</div>
            <div class="card"><strong><?= $stats['open_issues'] ?></strong>Open issue reports</div>
        </div>

        <section id="users">
            <h3>Manage users</h3>
            <div class="table-wrap">
                <table><thead><tr><th>Name / email</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead><tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td><?= e($user['full_name']) ?><div class="muted"><?= e($user['email']) ?></div></td>
                        <td><span class="badge"><?= e($user['role']) ?></span></td>
                        <td><?= e($user['created_at']) ?></td>
                        <td><div class="actions">
                            <form class="inline" method="post"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="user_role"><input type="hidden" name="user_id" value="<?= (int)$user['user_id'] ?>"><select name="role" aria-label="User role"><option value="user"<?= $user['role'] === 'user' ? ' selected' : '' ?>>User</option><option value="admin"<?= $user['role'] === 'admin' ? ' selected' : '' ?>>Administrator</option></select> <button type="submit">Save role</button></form>
                            <?php if ($user['user_id'] !== $admin['user_id']): ?><form class="inline" method="post" onsubmit="return confirm('Delete this user and their dependent records?');"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="user_delete"><input type="hidden" name="user_id" value="<?= (int)$user['user_id'] ?>"><button class="danger" type="submit">Delete</button></form><?php endif; ?>
                        </div></td>
                    </tr>
                <?php endforeach; ?>
                </tbody></table>
                <?php if (!$users): ?><div class="empty">No users found.</div><?php endif; ?>
            </div>
        </section>

        <section id="submissions">
            <h3>Court submissions</h3>
            <div class="table-wrap">
                <table><thead><tr><th>Submission</th><th>Location</th><th>Status</th><th>Actions</th></tr></thead><tbody>
                <?php foreach ($submissions as $submission): ?>
                    <tr>
                        <td><?= e($submission['name']) ?><div class="muted"><?= e($submission['address']) ?></div></td>
                        <td><?= e($submission['city']) ?> · <?= e($submission['court_type']) ?><div class="muted"><?= e($submission['submitted_at']) ?></div></td>
                        <td><span class="badge <?= e($submission['status']) ?>"><?= e($submission['status']) ?></span></td>
                        <td><form class="inline" method="post"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="submission"><input type="hidden" name="submission_id" value="<?= (int)$submission['submission_id'] ?>"><select name="status"><option value="pending"<?= $submission['status'] === 'pending' ? ' selected' : '' ?>>Pending</option><option value="approved"<?= $submission['status'] === 'approved' ? ' selected' : '' ?>>Approved</option><option value="rejected"<?= $submission['status'] === 'rejected' ? ' selected' : '' ?>>Rejected</option></select> <button type="submit">Save</button></form></td>
                    </tr>
                <?php endforeach; ?>
                </tbody></table>
                <?php if (!$submissions): ?><div class="empty">No court submissions.</div><?php endif; ?>
            </div>
        </section>

        <section id="issues">
            <h3>Issue reports</h3>
            <div class="table-wrap">
                <table><thead><tr><th>Court / issue</th><th>Reporter</th><th>Reported</th><th>Status</th><th>Actions</th></tr></thead><tbody>
                <?php foreach ($issues as $issue): ?>
                    <tr>
                        <td><?= e($issue['court_name']) ?><div><?= e($issue['issue_type']) ?></div><div class="muted"><?= e($issue['description']) ?></div></td>
                        <td><?= e($issue['reporter']) ?></td>
                        <td><?= e($issue['reported_at']) ?></td>
                        <td><span class="badge <?= e($issue['status']) ?>"><?= e($issue['status']) ?></span></td>
                        <td><div class="actions"><form class="inline" method="post"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="issue_status"><input type="hidden" name="issue_id" value="<?= (int)$issue['issue_id'] ?>"><select name="status"><option value="pending"<?= $issue['status'] === 'pending' ? ' selected' : '' ?>>Pending</option><option value="reviewing"<?= $issue['status'] === 'reviewing' ? ' selected' : '' ?>>Reviewing</option><option value="resolved"<?= $issue['status'] === 'resolved' ? ' selected' : '' ?>>Resolved</option></select> <button type="submit">Save</button></form><form class="inline" method="post" onsubmit="return confirm('Delete this issue report?');"><input type="hidden" name="csrf" value="<?= e($csrf) ?>"><input type="hidden" name="action" value="issue_delete"><input type="hidden" name="issue_id" value="<?= (int)$issue['issue_id'] ?>"><button class="danger" type="submit">Delete</button></form></div></td>
                    </tr>
                <?php endforeach; ?>
                </tbody></table>
                <?php if (!$issues): ?><div class="empty">No issue reports.</div><?php endif; ?>
            </div>
        </section>
    </main>
</div>
</body>
</html>
