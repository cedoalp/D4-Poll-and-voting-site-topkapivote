<?php
$pageTitle = 'Kayit Ol';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';

$errors = [];
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($name === '' || mb_strlen($name) < 2) {
        $errors[] = 'Ad soyad en az 2 karakter olmalidir.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Gecerli bir e-posta adresi girin.';
    }
    $password = $_POST['password'] ?? '';
    if (strlen($password) < 6) {
        $errors[] = 'Sifre en az 6 karakter olmalidir.';
    }

    if (!$errors) {
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $chk->execute([':email' => $email]);
        if ($chk->fetch()) {
            $errors[] = 'Bu e-posta zaten kayitli.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("
                INSERT INTO users (name, email, password_hash, role)
                VALUES (:name, :email, :hash, 'member')
            ");
            $ins->execute([
                ':name' => $name,
                ':email' => $email,
                ':hash' => $hash,
            ]);
            header('Location: login.php?registered=1');
            exit;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Kayit Ol</h1>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>
    <form method="post" action="register.php" id="registerForm">
        <div class="form-group">
            <label for="regName">Ad Soyad</label>
            <input type="text" id="regName" name="name" value="<?= e($name) ?>" required>
        </div>
        <div class="form-group">
            <label for="regEmail">E-posta</label>
            <input type="email" id="regEmail" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group">
            <label for="regPass">Sifre (en az 6 karakter)</label>
            <input type="password" id="regPass" name="password" required>
        </div>
        <button type="submit" class="btn">Kayit Ol</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>