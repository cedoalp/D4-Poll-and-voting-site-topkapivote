<?php
$pageTitle = 'Yonetim Paneli';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $pollId = filter_input(INPUT_POST, 'poll_id', FILTER_VALIDATE_INT);

    if ($pollId && $pollId > 0) {
        if ($action === 'close_poll') {
            $stmt = $pdo->prepare("UPDATE polls SET status = 'closed' WHERE id = :id");
            $stmt->execute([':id' => $pollId]);
        } elseif ($action === 'delete_poll') {
            $stmt = $pdo->prepare("DELETE FROM polls WHERE id = :id");
            $stmt->execute([':id' => $pollId]);
        }
    }
}

$polls = $pdo->query("
    SELECT p.*, u.name AS owner_name,
           (SELECT COUNT(*) FROM votes v WHERE v.poll_id = p.id) AS total_votes
    FROM polls p
    JOIN users u ON u.id = p.user_id
    ORDER BY p.created_at DESC
")->fetchAll();

$users = $pdo->query("SELECT id, name, email, role, created_at FROM users ORDER BY id ASC")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Yonetici Paneli (Admin)</h1>
    <p class="muted">Sistemdeki tum anketleri ve kullanicilari yonetin.</p>

    <h2>Tum Anketler</h2>
    <table class="data-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Baslik</th>
            <th>Olusturan</th>
            <th>Durum</th>
            <th>Oy</th>
            <th>Islem</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($polls as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><a href="poll.php?id=<?= (int) $p['id'] ?>"><?= e($p['title']) ?></a></td>
                <td><?= e($p['owner_name']) ?></td>
                <td><?= e($p['status']) ?></td>
                <td><?= (int) $p['total_votes'] ?></td>
                <td>
                    <form method="post" action="admin.php" style="display:inline;">
                        <input type="hidden" name="poll_id" value="<?= (int) $p['id'] ?>">
                        <input type="hidden" name="action" value="close_poll">
                        <button type="submit" class="btn btn-secondary">Kapat</button>
                    </form>
                    <form method="post" action="admin.php" style="display:inline;">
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

<section class="card">
    <h2>Kayitli Kullanicilar</h2>
    <table class="data-table">
        <thead>
        <tr>
            <th>ID</th>
            <th>Ad Soyad</th>
            <th>E-posta</th>
            <th>Rol</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= e($u['name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['role']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>