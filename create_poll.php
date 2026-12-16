<?php
$pageTitle = 'Anket Olustur';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';
require_login();

$user = current_user();
$errors = [];
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$closesAtInput = trim($_POST['closes_at'] ?? '');
$rawOptions = $_POST['options'] ?? ['', ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($title === '' || mb_strlen($title) < 4 || mb_strlen($title) > 180) {
        $errors[] = 'Baslik 4 ile 180 karakter arasinda olmalidir.';
    }
    if ($description === '' || mb_strlen($description) < 10) {
        $errors[] = 'Aciklama en az 10 karakter olmalidir.';
    }

    $closesTimestamp = strtotime($closesAtInput);
    if ($closesAtInput === '' || $closesTimestamp === false || $closesTimestamp <= time()) {
        $errors[] = 'Gecerli ve gelecekte bir bitis tarihi/saati girin.';
    }

    $cleanOptions = [];
    if (is_array($rawOptions)) {
        foreach ($rawOptions as $opt) {
            $optTrim = trim((string) $opt);
            if ($optTrim !== '') {
                $cleanOptions[] = mb_substr($optTrim, 0, 160);
            }
        }
    }
    if (count($cleanOptions) < 2) {
        $errors[] = 'En az 2 gecerli secenek girmelisiniz.';
    }

    $uploadedRelPath = null;
    if (!empty($_FILES['cover_image']['name'])) {
        $file = $_FILES['cover_image'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Gorsel yuklenirken hata olustu.';
        } elseif ($file['size'] > 1048576) {
            $errors[] = 'Gorsel boyutu en fazla 1 MB olabilir.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowedMimes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];
            if (!isset($allowedMimes[$mime])) {
                $errors[] = 'Yalnizca JPG, PNG veya WEBP gorseller yuklenebilir.';
            } else {
                $uploadDir = __DIR__ . '/uploads';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0755, true);
                }
                $fileName = 'poll_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $allowedMimes[$mime];
                $dest = $uploadDir . '/' . $fileName;
                if (move_uploaded_file($file['tmp_name'], $dest)) {
                    $uploadedRelPath = 'uploads/' . $fileName;
                } else {
                    $errors[] = 'Gorsel kaydedilemedi.';
                }
            }
        }
    }

    if (!$errors) {
        $pdo->beginTransaction();
        try {
            $insPoll = $pdo->prepare("
                INSERT INTO polls (user_id, title, description, image_path, status, closes_at)
                VALUES (:user_id, :title, :description, :image_path, 'open', :closes_at)
            ");
            $insPoll->execute([
                ':user_id' => $user['id'],
                ':title' => $title,
                ':description' => $description,
                ':image_path' => $uploadedRelPath,
                ':closes_at' => date('Y-m-d H:i:s', $closesTimestamp),
            ]);
            $newPollId = (int) $pdo->lastInsertId();

            $insOpt = $pdo->prepare("INSERT INTO poll_options (poll_id, option_text) VALUES (:poll_id, :option_text)");
            foreach ($cleanOptions as $optText) {
                $insOpt->execute([
                    ':poll_id' => $newPollId,
                    ':option_text' => $optText,
                ]);
            }

            $pdo->commit();
            header('Location: poll.php?id=' . $newPollId);
            exit;
        } catch (Throwable $e) {
            $pdo->rollBack();
            $errors[] = 'Anket olusturulurken bir hata olustu.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h1>Yeni Anket Olustur</h1>

    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>

    <form method="post" action="create_poll.php" enctype="multipart/form-data" id="createPollForm">
        <div class="form-group">
            <label for="pollTitle">Anket Basligi</label>
            <input type="text" id="pollTitle" name="title" value="<?= e($title) ?>" required>
        </div>

        <div class="form-group">
            <label for="pollDesc">Aciklama (<span id="descCounter"><?= mb_strlen($description) ?></span> karakter)</label>
            <textarea id="pollDesc" name="description" rows="4" required><?= e($description) ?></textarea>
        </div>

        <div class="form-group">
            <label for="closesAt">Son Oy Tarihi ve Saati</label>
            <input type="datetime-local" id="closesAt" name="closes_at" value="<?= e($closesAtInput) ?>" required>
        </div>

        <div class="form-group">
            <label for="coverImage">Kapak Gorseli (Opsiyonel, en fazla 1 MB, JPG/PNG/WEBP)</label>
            <input type="file" id="coverImage" name="cover_image" accept=".jpg,.jpeg,.png,.webp">
            <img id="imagePreview" src="" alt="Onizleme" class="poll-cover" style="display: none;">
        </div>

        <div class="form-group" id="optionsContainer">
            <label>Secenekler (En az 2)</label>
            <?php if (is_array($rawOptions) && count($rawOptions) >= 2): ?>
                <?php foreach ($rawOptions as $optVal): ?>
                    <input type="text" name="options[]" value="<?= e((string) $optVal) ?>" placeholder="Secenek metni">
                <?php endforeach; ?>
            <?php else: ?>
                <input type="text" name="options[]" placeholder="1. Secenek">
                <input type="text" name="options[]" placeholder="2. Secenek">
            <?php endif; ?>
        </div>

        <div class="form-group">
            <button type="button" class="btn btn-secondary" id="addOptionBtn">+ Secenek Ekle</button>
        </div>

        <button type="submit" class="btn">Anketi Yayinla</button>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>