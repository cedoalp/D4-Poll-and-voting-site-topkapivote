<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';

$pollId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$pollId || $pollId <= 0) {
    $pollId = filter_input(INPUT_POST, 'poll_id', FILTER_VALIDATE_INT);
}
if (!$pollId || $pollId <= 0) {
    header('Location: index.php');
    exit;
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    $user = current_user();
    $optionId = filter_input(INPUT_POST, 'option_id', FILTER_VALIDATE_INT);

    if (!$optionId || $optionId <= 0) {
        $errors[] = 'Lutfen gecerli bir secenek secin.';
    }

    if (!$errors) {
        $pollStmt = $pdo->prepare("SELECT id, status, closes_at FROM polls WHERE id = :id");
        $pollStmt->execute([':id' => $pollId]);
        $pollCheck = $pollStmt->fetch();

        if (!$pollCheck) {
            $errors[] = 'Anket bulunamadi.';
        } elseif ($pollCheck['status'] !== 'open' || strtotime($pollCheck['closes_at']) <= time()) {
            $errors[] = 'Bu anket kapali veya suresi dolmus; yeni oy kullanilamaz.';
        }

        $optStmt = $pdo->prepare("SELECT id FROM poll_options WHERE id = :opt_id AND poll_id = :poll_id");
        $optStmt->execute([':opt_id' => $optionId, ':poll_id' => $pollId]);
        if (!$optStmt->fetch()) {
            $errors[] = 'Secilen secenek bu ankete ait degil.';
        }

        $dupStmt = $pdo->prepare("SELECT id FROM votes WHERE poll_id = :poll_id AND user_id = :user_id");
        $dupStmt->execute([':poll_id' => $pollId, ':user_id' => $user['id']]);
        if ($dupStmt->fetch()) {
            $errors[] = 'Bu ankete zaten oy verdiniz; ikinci kez oy kullanamazsiniz.';
        }

        if (!$errors) {
            try {
                $insVote = $pdo->prepare("
                    INSERT INTO votes (poll_id, option_id, user_id)
                    VALUES (:poll_id, :option_id, :user_id)
                ");
                $insVote->execute([
                    ':poll_id' => $pollId,
                    ':option_id' => $optionId,
                    ':user_id' => $user['id'],
                ]);
                $success = 'Oyunuz basariyla kaydedildi.';
            } catch (PDOException $e) {
                if ((string) $e->getCode() === '23000') {
                    $errors[] = 'Bu ankete zaten oy verdiniz (veritabani kuralina takildi).';
                } else {
                    $errors[] = 'Oy kaydedilirken bir hata olustu.';
                }
            }
        }
    }
}

$stmt = $pdo->prepare("
    SELECT p.*, u.name AS creator_name
    FROM polls p
    JOIN users u ON u.id = p.user_id
    WHERE p.id = :id
");
$stmt->execute([':id' => $pollId]);
$poll = $stmt->fetch();

if (!$poll) {
    $pageTitle = 'Anket Bulunamadi';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="card"><p>Anket bulunamadi.</p></div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $poll['title'];
require_once __DIR__ . '/includes/header.php';

$optRowsStmt = $pdo->prepare("
    SELECT po.id, po.option_text, COUNT(v.id) AS vote_count
    FROM poll_options po
    LEFT JOIN votes v ON v.option_id = po.id AND v.poll_id = po.poll_id
    WHERE po.poll_id = :poll_id
    GROUP BY po.id, po.option_text
    ORDER BY po.id ASC
");
$optRowsStmt->execute([':poll_id' => $pollId]);
$options = $optRowsStmt->fetchAll();

$totalVotes = array_sum(array_map(fn($r) => (int) $r['vote_count'], $options));
$isOpen = ($poll['status'] === 'open') && (strtotime($poll['closes_at']) > time());

$hasVoted = false;
if ($user) {
    $hvStmt = $pdo->prepare("SELECT id FROM votes WHERE poll_id = :poll_id AND user_id = :user_id");
    $hvStmt->execute([':poll_id' => $pollId, ':user_id' => $user['id']]);
    $hasVoted = (bool) $hvStmt->fetch();
}
?>

<article class="card">
    <span class="badge <?= $isOpen ? 'badge-open' : 'badge-closed' ?>">
        <?= $isOpen ? 'Oylama Acik' : 'Oylama Kapali' ?>
    </span>
    <h1><?= e($poll['title']) ?></h1>
    <p><?= nl2br(e($poll['description'])) ?></p>
    <p class="muted">
        Olusturan: <?= e($poll['creator_name']) ?> · Bitis: <?= e($poll['closes_at']) ?> · Toplam Oy: <?= (int) $totalVotes ?>
    </p>

    <?php if (!empty($poll['image_path']) && file_exists(__DIR__ . '/' . $poll['image_path'])): ?>
        <img src="<?= e($poll['image_path']) ?>" alt="<?= e($poll['title']) ?>" class="poll-cover">
    <?php endif; ?>

    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>

    <?php if (!$user): ?>
        <p class="muted">Oy kullanmak icin <a href="login.php">giris yapin</a>.</p>
    <?php elseif ($hasVoted): ?>
        <div class="alert alert-success">Bu ankette oyunuzu kullandiniz.</div>
    <?php elseif (!$isOpen): ?>
        <div class="alert alert-error">Bu anket kapali veya suresi dolmus; yeni oy alimina kapandi.</div>
    <?php else: ?>
        <form method="post" action="poll.php?id=<?= (int) $pollId ?>" id="voteForm">
            <input type="hidden" name="poll_id" value="<?= (int) $pollId ?>">
            <?php foreach ($options as $opt): ?>
                <div class="form-group">
                    <label>
                        <input type="radio" name="option_id" value="<?= (int) $opt['id'] ?>">
                        <?= e($opt['option_text']) ?>
                    </label>
                </div>
            <?php endforeach; ?>
            <button type="submit" class="btn">Oy Ver</button>
        </form>
    <?php endif; ?>
</article>

<section class="card">
    <h2>Guncel Sonuclar</h2>
    <?php foreach ($options as $opt): ?>
        <?php
        $count = (int) $opt['vote_count'];
        $pct = $totalVotes > 0 ? round(($count / $totalVotes) * 100, 1) : 0;
        ?>
        <div>
            <strong><?= e($opt['option_text']) ?></strong> — <?= $count ?> oy (%<?= $pct ?>)
            <div class="bar-track">
                <div class="bar-fill" style="width: <?= $pct ?>%;"></div>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>