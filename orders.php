<?php
$pageTitle = 'My Orders - FurnishMe';
require_once __DIR__ . '/components/header.php';

$lookupEmail = trim($_GET['email'] ?? ($_SESSION['user']['email'] ?? ''));
$orders = [];

if ($lookupEmail !== '' && filter_var($lookupEmail, FILTER_VALIDATE_EMAIL)) {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_email = :email ORDER BY created_at DESC");
    $stmt->execute(['email' => $lookupEmail]);
    $orders = $stmt->fetchAll();
}
?>

<section class="heading">
    <h3>order history</h3>
    <p><a href="index.php">home</a> / <span>my orders</span></p>
</section>

<section class="about">
    <div class="content" style="width:100%;">
        <span>track past purchases</span>
        <h3>look up orders by email</h3>
        <form method="GET" style="display:flex;flex-wrap:wrap;gap:1rem;margin:1.5rem 0;">
            <input type="email" name="email" value="<?= htmlspecialchars($lookupEmail) ?>" placeholder="enter order email" required
                   style="padding:1rem 1.5rem;font-size:1.5rem;border-radius:1rem;background:#faf7f6;color:#5e473e;border:0.1rem solid #caab9f;min-width:28rem;">
            <button type="submit" class="btn">view orders</button>
        </form>

        <?php if ($lookupEmail !== '' && empty($orders)): ?>
            <p style="font-size:1.6rem;color:#5e473e;">No orders found for <?= htmlspecialchars($lookupEmail) ?>.</p>
        <?php else: ?>
            <?php foreach ($orders as $ord): ?>
                <?php
                $itStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = :oid");
                $itStmt->execute(['oid' => (int)$ord['id']]);
                $oItems = $itStmt->fetchAll();
                ?>
                <div style="background:#faf7f6;padding:1.8rem;border-radius:1.5rem;margin-bottom:1.5rem;border:0.1rem solid #caab9f;">
                    <h3 style="font-size:1.9rem;color:#5e473e;">
                        Order #<?= (int)$ord['id'] ?> — $<?= number_format((float)$ord['total_amount'], 2) ?>
                    </h3>
                    <p style="font-size:1.4rem;color:#845f51;">
                        Placed on <?= htmlspecialchars($ord['created_at']) ?>
                        <?= $ord['promo_code'] ? ' | Promo: ' . htmlspecialchars($ord['promo_code']) : '' ?>
                    </p>
                    <p style="font-size:1.4rem;color:#5e473e;margin-bottom:0.8rem;">Ship to: <?= htmlspecialchars($ord['shipping_address']) ?></p>
                    <?php foreach ($oItems as $oi): ?>
                        <p style="font-size:1.5rem;color:#5e473e;">
                            &bull; <?= htmlspecialchars($oi['product_name']) ?> &times; <?= (int)$oi['quantity'] ?> ($<?= number_format((float)$oi['unit_price'], 2) ?>)
                        </p>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/components/footer.php'; ?>