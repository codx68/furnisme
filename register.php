<?php
$pageTitle = 'Create Account - FurnishMe';
require_once __DIR__ . '/components/header.php';

$regError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 4) {
        $regError = "Please enter your name, a valid email, and a password of at least 4 characters.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            $regError = "An account with that email already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ins = $pdo->prepare("INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)");
            $ins->execute(['name' => $name, 'email' => $email, 'hash' => $hash]);
            $_SESSION['user'] = [
                'id' => (int)$pdo->lastInsertId(),
                'name' => $name,
                'email' => $email,
            ];
            header("Location: shop.php");
            exit;
        }
    }
}
?>

<section class="heading">
    <h3>create account</h3>
    <p><a href="index.php">home</a> / <span>register</span></p>
</section>

<div class="contact">
    <form method="POST">
        <h3>sign up</h3>
        <?php if ($regError): ?>
            <p style="color:#945f51;font-size:1.6rem;margin-bottom:1rem;"><?= htmlspecialchars($regError) ?></p>
        <?php endif; ?>
        <span>your name</span>
        <input type="text" name="name" class="box" required>
        <span>your email</span>
        <input type="email" name="email" class="box" required>
        <span>password</span>
        <input type="password" name="password" class="box" required>
        <input type="submit" value="create account" class="btn">
    </form>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>