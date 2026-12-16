<?php
$pageTitle = 'Anketler';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/header.php';

$search = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? 'all';
if (!in_array($statusFilter, ['all', 'open', 'closed'], true)) {
    $statusFilter = 'all';
}

$sql = "
    SELECT p.*, u.name AS creator_name,
           (SELECT COUNT(*) FROM votes v WHERE v.poll_id = p.id) AS total_votes
    FROM polls p
    JOIN users u ON u.id = p.user_id
    WHERE 1=1
";
$params = [];

if ($search !== '') {
    $sql .= " AND (p.title LIKE :q OR p.description LIKE :q)";
    $params[':q'] = '%' . $search . '%';
}

if ($statusFilter === 'open') {
    $sql .= " AND p.status = 'open' AND p.closes_at > NOW()";
} elseif ($statusFilter === 'closed') {
    $sql .= " AND (p.status = 'closed' OR p.closes_at <= NOW())";
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$polls = $stmt->fetchAll();
?>

<section class="card">
    <h1>Aktif ve Tamamlanmis Oylamalar</h1>
    <p class="muted">TopkapıVote uzerinde anketleri inceleyin, oy verin veya kendi oylamanizi olusturun.</p>

    <form method="get" action="index.php" class="filter-form">
        <input type="text" name="q" value="<?= e($search) ?>" placeholder="Anket basligi veya aciklama ara...">
        <select name="status">
            <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>Tum Anketler</option>
            <option value="open" <?= $statusFilter === 'open' ? 'selected' : '' ?>>Acik Oylamalar</option>
            <option value="closed" <?= $statusFilter === 'closed' ? 'selected' : '' ?>>Kapanmis Oylamalar</option>
        </select>
        <button type="submit" class="btn">Filtrele</button>
    </form>
</section>

<?php if (!$polls): ?>
    <div class="card">
        <p>Arama kriterlerine uygun anket bulunamadi.</p>
    </div>
<?php else: ?>
    <section class="poll-grid">
        <?php foreach ($polls as $poll): ?>
            <?php
            $isActuallyOpen = ($poll['status'] === 'open') && (strtotime($poll['closes_at']) > time());
            ?>
            <article class="poll-card">
                <div>
                    <?php if (!empty($poll['image_path']) && file_exists(__DIR__ . '/' . $poll['image_path'])): ?>
                        <img src="<?= e($poll['image_path']) ?>" alt="<?= e($poll['title']) ?>" class="poll-cover">
                    <?php endif; ?>
                    <span class="badge <?= $isActuallyOpen ? 'badge-open' : 'badge-closed' ?>">
                        <?= $isActuallyOpen ? 'Acik' : 'Kapali' ?>
                    </span>
                    <h2><a href="poll.php?id=<?= (int) $poll['id'] ?>"><?= e($poll['title']) ?></a></h2>
                    <p><?= e(mb_strimwidth($poll['description'], 0, 130, '...')) ?></p>
                </div>
                <div class="muted">
                    Olusturan: <?= e($poll['creator_name']) ?> · Toplam Oy: <?= (int) $poll['total_votes'] ?>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>