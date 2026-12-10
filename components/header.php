<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/connection.php';

$pageTitle = $pageTitle ?? 'FurnishMe - Home';
$searchQuery = trim($_GET['q'] ?? '');

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle Login / Logout / Remove Cart Item globally
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['global_action'])) {
    if ($_POST['global_action'] === 'login') {
        $email = trim($_POST['login_email'] ?? '');
        $password = $_POST['login_password'] ?? '';

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user'] = [
                'id'    => (int)$user['id'],
                'name'  => $user['name'],
                'email' => $user['email'],
            ];
            $_SESSION['flash'] = "Welcome back, " . $user['name'] . "!";
        } else {
            $_SESSION['login_error'] = "Invalid email or password.";
            $_SESSION['open_login'] = true;
        }
        header("Location: " . strtok($_SERVER['REQUEST_URI'], '?'));
        exit;
    }

    if ($_POST['global_action'] === 'logout') {
        unset($_SESSION['user']);
        $_SESSION['flash'] = "You have been logged out.";
        header("Location: index.php");
        exit;
    }

    if ($_POST['global_action'] === 'remove_cart') {
        $pid = (int)($_POST['product_id'] ?? 0);
        unset($_SESSION['cart'][$pid]);
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }
}

// Load cart products for the slide-out cart drawer
$drawerCartItems = [];
$drawerCartTotal = 0.0;
$drawerCartCount = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_map('intval', array_keys($_SESSION['cart']));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    foreach ($stmt->fetchAll() as $prod) {
        $pid = (int)$prod['id'];
        $qty = (int)($_SESSION['cart'][$pid] ?? 0);
        if ($qty > 0) {
            $sub = (float)$prod['price'] * $qty;
            $drawerCartTotal += $sub;
            $drawerCartCount += $qty;
            $drawerCartItems[] = [
                'product'  => $prod,
                'qty'      => $qty,
                'subtotal' => $sub,
            ];
        }
    }
}

$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$loginError = $_SESSION['login_error'] ?? null;
$openLoginDrawer = !empty($_SESSION['open_login']);
unset($_SESSION['login_error'], $_SESSION['open_login']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.0.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="header">
    <a href="index.php" class="logo"> <i class="ri-menu-line"></i> FurnishMe </a>

    <form action="shop.php" method="GET" class="search-form" style="background:#ffffff;border:0.15rem solid #5e473e;">
        <input type="search" name="q" value="<?= htmlspecialchars($searchQuery) ?>" placeholder="search furniture..." id="search-box" style="color:#5e473e;">
        <button type="submit" style="background:none;border:none;cursor:pointer;">
            <label for="search-box" class="ri-search-line"></label>
        </button>
    </form>

    <div class="icons">
        <div id="menu-btn" class="ri-menu-line"></div>
        <div id="search-btn" class="ri-search-line"></div>
        <div id="cart-btn" class="ri-shopping-cart-line" style="position:relative;">
            <?php if ($drawerCartCount > 0): ?>
                <span style="position:absolute;top:-0.6rem;right:-0.8rem;background:#5e473e;color:#fff;font-size:1.1rem;padding:0.1rem 0.5rem;border-radius:50%;">
                    <?= $drawerCartCount ?>
                </span>
            <?php endif; ?>
        </div>
        <div id="login-btn" class="ri-user-line"></div>
    </div>
</header>

<?php if ($flashMessage): ?>
    <div style="background:#5e473e;color:#fff;text-align:center;padding:1rem 2rem;font-size:1.5rem;">
        <?= htmlspecialchars($flashMessage) ?>
    </div>
<?php endif; ?>

<div id="closer" class="ri-close-line<?= $openLoginDrawer ? ' active' : '' ?>"></div>

<!-- Slide-out Navigation -->
<nav class="navbar">
    <a href="index.php">home</a>
    <a href="shop.php">shop</a>
    <a href="cart.php">cart &amp; checkout</a>
    <a href="orders.php">my orders</a>
    <a href="about.php">about</a>
    <a href="team.php">team</a>
    <a href="blog.php">blog</a>
    <a href="contact.php">contact</a>
    <a href="admin.php">admin panel</a>
</nav>

<!-- Slide-out Shopping Cart -->
<div class="shopping-cart">
    <?php if (empty($drawerCartItems)): ?>
        <p style="font-size:1.6rem;color:#5e473e;text-align:center;padding:2rem 0;">Your cart is currently empty.</p>
    <?php else: ?>
        <?php foreach ($drawerCartItems as $item): ?>
            <?php $p = $item['product']; ?>
            <div class="box">
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="global_action" value="remove_cart">
                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                    <button type="submit" class="ri-close-line" style="background:none;border:none;cursor:pointer;"></button>
                </form>
                <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                <div class="content">
                    <h3><?= htmlspecialchars($p['name']) ?></h3>
                    <span class="quantity"> <?= $item['qty'] ?> </span>
                    <span class="multiply"> x </span>
                    <span class="price"> $<?= number_format((float)$p['price'], 2) ?> </span>
                </div>
            </div>
        <?php endforeach; ?>
        <h3 class="total"> total : <span>$<?= number_format($drawerCartTotal, 2) ?></span> </h3>
        <a href="cart.php" class="btn">checkout cart</a>
    <?php endif; ?>
</div>

<!-- Slide-out Login Form -->
<div class="login-form<?= $openLoginDrawer ? ' active' : '' ?>">
    <?php if (!empty($_SESSION['user'])): ?>
        <form method="POST">
            <h3>account</h3>
            <p style="font-size:1.5rem;color:#5e473e;margin-bottom:1rem;">
                Signed in as <strong><?= htmlspecialchars($_SESSION['user']['name']) ?></strong>
                (<?= htmlspecialchars($_SESSION['user']['email']) ?>)
            </p>
            <input type="hidden" name="global_action" value="logout">
            <a href="orders.php" class="btn" style="margin-bottom:1rem;">view my orders</a>
            <input type="submit" value="logout" class="btn">
        </form>
    <?php else: ?>
        <form method="POST">
            <h3>login form</h3>
            <?php if ($loginError): ?>
                <p style="background:#fdecea;color:#b3261e;border:0.1rem solid #f5c2c7;padding:0.8rem 1rem;border-radius:0.8rem;font-size:1.4rem;margin-bottom:1rem;">
                    <?= htmlspecialchars($loginError) ?>
                </p>
            <?php endif; ?>
            <input type="hidden" name="global_action" value="login">
            <input type="email" name="login_email" placeholder="enter your email" class="box" required>
            <input type="password" name="login_password" placeholder="enter your password" class="box" required>
            <div class="remember">
                <input type="checkbox" name="remember" id="remember-me">
                <label for="remember-me">remember me</label>
            </div>
            <input type="submit" value="login now" class="btn">
            <p>don't have an account? <a href="register.php">create now</a></p>
        </form>
    <?php endif; ?>
</div>