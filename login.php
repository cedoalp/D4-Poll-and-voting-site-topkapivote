<?php
$pageTitle = 'Giris Yap';
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/auth.php';

$errors = [];
$email = trim($_POST['email'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $errors[] = 'E-posta ve sifre zorunludur.';
    } else {
        $stmt = $pdo->prepare("SELECT id, name, email, password_hash, role FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $u = $stmt->fetch();

        if ($u && password_verify($password, $u['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $u['id'];
            $_SESSION['user_name'] = $u['name'];
            $_SESSION['user_email'] = $u['email'];
            $_SESSION['user_role'] = $u['role'];
            header('Location: index.php');
            exit;
        }
        $errors[] = 'E-posta veya sifre hatali.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h1>Giris Yap</h1>
    <?php if (isset($_GET['registered'])): ?>
        <div class="alert alert-success">Kayit tamamlandi, simdi giris yapabilirsiniz.</div>
    <?php endif; ?>
    <?php foreach ($errors as $err): ?>
        <div class="alert alert-error"><?= e($err) ?></div>
    <?php endforeach; ?>
    <form method="post" action="login.php" id="loginForm">
        <div class="form-group">
            <label for="loginEmail">E-posta</label>
            <input type="email" id="loginEmail" name="email" value="<?= e($email) ?>" required>
        </div>
        <div class="form-group">
            <label for="loginPass">Sifre</label>
            <input type="password" id="loginPass" name="password" required>
        </div>
        <button type="submit" class="btn">Giris Yap</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>