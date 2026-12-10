<?php
$pageTitle = 'Cart & Checkout - FurnishMe';
require_once __DIR__ . '/components/header.php';

if (isset($_GET['add'])) {
    $addId = (int)$_GET['add'];
    $chk = $pdo->prepare("SELECT id FROM products WHERE id = :id");
    $chk->execute(['id' => $addId]);
    if ($chk->fetch()) {
        $_SESSION['cart'][$addId] = ($_SESSION['cart'][$addId] ?? 0) + 1;
        $_SESSION['flash'] = "Added item to cart!";
    }
    $dest = $_GET['redirect'] ?? 'cart.php';
    header("Location: " . $dest);
    exit;
}

if (isset($_GET['remove'])) {
    $remId = (int)$_GET['remove'];
    unset($_SESSION['cart'][$remId]);
    $dest = $_GET['redirect'] ?? 'cart.php';
    header("Location: " . $dest);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_qty'])) {
    foreach ($_POST['qty'] ?? [] as $pid => $q) {
        $pid = (int)$pid;
        $q = (int)$q;
        if ($q <= 0) {
            unset($_SESSION['cart'][$pid]);
        } else {
            $_SESSION['cart'][$pid] = $q;
        }
    }
    $_SESSION['flash'] = "Cart updated.";
    header("Location: cart.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['apply_promo'])) {
    $_SESSION['promo_code'] = strtoupper(trim($_POST['promo_code'] ?? ''));
    header("Location: cart.php");
    exit;
}

$cartItems = getCartItems($pdo);
$subtotal = getCartSubtotal($cartItems);

$promoCode = $_SESSION['promo_code'] ?? '';
$discountRate = 0.0;
$promoNotice = '';

if ($promoCode === 'CODX68') {
    $discountRate = 0.15;
    $promoNotice = "Promo CODX68 applied (15% off)!";
} elseif ($promoCode === 'FURNISH10') {
    $discountRate = 0.10;
    $promoNotice = "Promo FURNISH10 applied (10% off)!";
} elseif ($promoCode !== '') {
    $promoNotice = "Unknown promo code: " . htmlspecialchars($promoCode);
    $promoCode = '';
    unset($_SESSION['promo_code']);
}

$discountAmount = round($subtotal * $discountRate, 2);
$totalAmount = max(0, round($subtotal - $discountAmount, 2));

$orderSuccess = '';
$orderError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $custName = trim($_POST['customer_name'] ?? '');
    $custEmail = trim($_POST['customer_email'] ?? '');
    $address = trim($_POST['shipping_address'] ?? '');

    if (empty($cartItems)) {
        $orderError = "Your cart is empty.";
    } elseif ($custName === '' || !filter_var($custEmail, FILTER_VALIDATE_EMAIL) || $address === '') {
        $orderError = "Please complete your name, valid email, and shipping address.";
    } else {
        $pdo->beginTransaction();
        try {
            $userId = $_SESSION['user']['id'] ?? null;
            $insOrder = $pdo->prepare(
                "INSERT INTO orders (user_id, customer_name, customer_email, shipping_address, promo_code, subtotal, discount_amount, total_amount)
                 VALUES (:uid, :name, :email, :addr, :promo, :sub, :disc, :tot)"
            );
            $insOrder->execute([
                'uid' => $userId,
                'name' => $custName,
                'email' => $custEmail,
                'addr' => $address,
                'promo' => $promoCode !== '' ? $promoCode : null,
                'sub' => $subtotal,
                'disc' => $discountAmount,
                'tot' => $totalAmount,
            ]);
            $orderId = (int)$pdo->lastInsertId();

            $insItem = $pdo->prepare(
                "INSERT INTO order_items (order_id, product_id, product_name, unit_price, quantity)
                 VALUES (:oid, :pid, :pname, :price, :qty)"
            );
            foreach ($cartItems as $cItem) {
                $insItem->execute([
                    'oid' => $orderId,
                    'pid' => (int)$cItem['id'],
                    'pname' => $cItem['name'],
                    'price' => (float)$cItem['price'],
                    'qty' => (int)$cItem['quantity'],
                ]);
            }

            $pdo->commit();
            $_SESSION['cart'] = [];
            unset($_SESSION['promo_code']);
            $orderSuccess = "Order #" . $orderId . " placed! Total paid: $" . number_format($totalAmount, 2);
            $cartItems = [];
            $subtotal = 0.0;
            $discountAmount = 0.0;
            $totalAmount = 0.0;
        } catch (Exception $e) {
            $pdo->rollBack();
            $orderError = "Could not place order: " . $e->getMessage();
        }
    }
}
?>

<section class="heading">
    <h3>shopping cart &amp; checkout</h3>
    <p><a href="index.php">home</a> / <span>cart</span></p>
</section>

<section class="about">
    <div class="content" style="width:100%;">
        <?php if ($orderSuccess): ?>
            <p style="color:#5e473e;font-size:1.8rem;font-weight:500;margin-bottom:1.5rem;">
                <?= htmlspecialchars($orderSuccess) ?> — <a href="orders.php" style="text-decoration:underline;color:#845f51;">View My Orders</a>
            </p>
        <?php endif; ?>
        <?php if ($orderError): ?>
            <p style="color:#945f51;font-size:1.6rem;margin-bottom:1.5rem;"><?= htmlspecialchars($orderError) ?></p>
        <?php endif; ?>

        <?php if (!empty($cartItems)): ?>
            <form method="POST" style="margin-bottom:2.5rem;">
                <?php foreach ($cartItems as $cItem): ?>
                    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1.5rem;background:#faf7f6;padding:1.2rem;border-radius:1.5rem;margin-bottom:1rem;">
                        <div style="display:flex;align-items:center;gap:1.5rem;">
                            <img src="<?= htmlspecialchars($cItem['image']) ?>" alt="" style="height:7rem;border-radius:1rem;">
                            <div>
                                <h3 style="font-size:1.9rem;color:#5e473e;"><?= htmlspecialchars($cItem['name']) ?></h3>
                                <p style="font-size:1.5rem;color:#845f51;">$<?= number_format((float)$cItem['price'], 2) ?> each</p>
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:1rem;">
                            <input type="number" min="0" name="qty[<?= (int)$cItem['id'] ?>]" value="<?= (int)$cItem['quantity'] ?>"
                                   style="width:7rem;padding:0.7rem;font-size:1.5rem;border:0.1rem solid #caab9f;border-radius:0.8rem;">
                            <a href="cart.php?remove=<?= (int)$cItem['id'] ?>" class="btn" style="padding:0.7rem 1.5rem;font-size:1.4rem;">remove</a>
                        </div>
                    </div>
                <?php endforeach; ?>
                <button type="submit" name="update_qty" value="1" class="btn">update quantities</button>
            </form>

            <form method="POST" style="display:flex;flex-wrap:wrap;gap:1rem;align-items:center;margin-bottom:2rem;">
                <input type="text" name="promo_code" placeholder="Promo code (try CODX68)"
                       value="<?= htmlspecialchars($promoCode) ?>"
                       style="padding:1rem 1.4rem;font-size:1.5rem;border:0.1rem solid #caab9f;border-radius:1rem;background:#faf7f6;">
                <button type="submit" name="apply_promo" value="1" class="btn">apply code</button>
                <?php if ($promoNotice): ?>
                    <span style="font-size:1.5rem;color:#5e473e;"><?= htmlspecialchars($promoNotice) ?></span>
                <?php endif; ?>
            </form>

            <div style="font-size:1.7rem;color:#5e473e;margin-bottom:2rem;">
                <p>Subtotal: <strong>$<?= number_format($subtotal, 2) ?></strong></p>
                <p>Discount: <strong>-$<?= number_format($discountAmount, 2) ?></strong></p>
                <p style="font-size:2.1rem;">Total: <strong>$<?= number_format($totalAmount, 2) ?></strong></p>
            </div>

            <form method="POST" style="max-width:55rem;">
                <h3>complete checkout</h3>
                <p style="margin-bottom:0.5rem;">full name</p>
                <input type="text" name="customer_name"
                       value="<?= htmlspecialchars($_SESSION['user']['name'] ?? '') ?>"
                       required style="width:100%;padding:1rem;font-size:1.5rem;margin-bottom:1rem;border-radius:1rem;background:#faf7f6;border:0.1rem solid #caab9f;">
                <p style="margin-bottom:0.5rem;">email</p>
                <input type="email" name="customer_email"
                       value="<?= htmlspecialchars($_SESSION['user']['email'] ?? '') ?>"
                       required style="width:100%;padding:1rem;font-size:1.5rem;margin-bottom:1rem;border-radius:1rem;background:#faf7f6;border:0.1rem solid #caab9f;">
                <p style="margin-bottom:0.5rem;">shipping address</p>
                <textarea name="shipping_address" rows="3" required
                          style="width:100%;padding:1rem;font-size:1.5rem;margin-bottom:1rem;border-radius:1rem;background:#faf7f6;border:0.1rem solid #caab9f;"></textarea>
                <button type="submit" name="place_order" value="1" class="btn">place order</button>
            </form>
        <?php elseif (!$orderSuccess): ?>
            <p style="font-size:1.7rem;color:#5e473e;">Your cart is empty. <a href="shop.php" style="text-decoration:underline;color:#845f51;">Browse furniture</a>.</p>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/components/footer.php'; ?>