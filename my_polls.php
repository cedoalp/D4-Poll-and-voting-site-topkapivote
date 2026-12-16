<?php
$pageTitle = 'Anketlerim';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $pollId = filter_input(INPUT_POST, 'poll_id', FILTER_VALIDATE_INT);

    if ($pollId && $pollId > 0) {
        if ($action === 'toggle_status') {
            $chk = $pdo->prepare("SELECT status FROM polls WHERE id = :id AND user_id = :uid");
            $chk->execute([':id' => $pollId, ':uid' => $user['id']]);
            $row = $chk->fetch();
            if ($row) {
                $newStatus = $row['status'] === 'open' ? 'closed' : 'open';
                $upd = $pdo->prepare("UPDATE polls SET status = :status WHERE id = :id AND user_id = :uid");
                $upd->execute([':status' => $newStatus, ':id' => $pollId, ':uid' => $user['id']]);
                $message = 'Anket durumu guncellendi.';
            } else {
                $error = 'Bu anketi guncelleme yetkiniz yok.';
            }
        } elseif ($action === 'delete_poll') {
            $del = $pdo->prepare("DELETE FROM polls WHERE id = :id AND user_id = :uid");
            $del->execute([':id' => $pollId, ':uid' => $user['id']]);
            if ($del->rowCount() > 0) {
                $message = 'Anket silindi.';
            } else {
                $error = 'Anket silinemedi veya size ait degil.';
            }
        }
    }
}

$stmt = $pdo->prepare("
    SELECT p.*, (SELECT COUNT(*) FROM votes v WHERE v.poll_id = p.id) AS total_votes
    FROM polls p
    WHERE p.user_id = :uid
    ORDER BY p.created_at DESC
");
$stmt->execute([':uid' => $user['id']]);
$myPolls = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h1>Anketlerim (CRUD Yonetimi)</h1>
    <p><a href="create_poll.php" class="btn">+ Yeni Anket Olustur</a></p>

    <?php if ($message !== ''): ?>
        <div class="alert alert-success"><?= e($message) ?></div>
    <?php endif; ?>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <table class="data-table">
        <thead>
        <tr>
            <th>Baslik</th>
            <th>Durum</th>
            <th>Oy</th>
            <th>Islemler</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($myPolls as $p): ?>
            <tr>
                <td><a href="poll.php?id=<?= (int) $p['id'] ?>"><?= e($p['title']) ?></a></td>
                <td><?= e($p['status']) ?></td>
                <td><?= (int) $p['total_votes'] ?></td>
                <td>
                    <form method="post" action="my_polls.php" style="display:inline;">
                        <input type="hidden" name="poll_id" value="<?= (int) $p['id'] ?>">
                        <input type="hidden" name="action" value="toggle_status">
                        <button type="submit" class="btn btn-secondary">
                            <?= $p['status'] === 'open' ? 'Kapat' : 'Ac' ?>
                        </button>
                    </form>
                    <form method="post" action="my_polls.php" style="display:inline;">
                        <input type="hidden" name="poll_id" value="<?= (int) $p['id'] ?>">
                        <input type="hidden" name="action" value="delete_poll">
                        <button type="submit" class="btn btn-danger">Sil</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>