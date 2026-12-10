<?php
$pageTitle = 'Shop - FurnishMe';
require_once __DIR__ . '/components/header.php';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($category !== '') {
    $sql .= " AND category = :category";
    $params['category'] = $category;
}
if ($search !== '') {
    $sql .= " AND (name LIKE :q OR category LIKE :q OR room_type LIKE :q)";
    $params['q'] = '%' . $search . '%';
}
$sql .= " ORDER BY id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$categories = [
    ['label' => 'house sofa', 'icon' => 'image/icon-1.png'],
    ['label' => 'working table', 'icon' => 'image/icon-2.png'],
    ['label' => 'corner table', 'icon' => 'image/icon-3.png'],
    ['label' => 'office chair', 'icon' => 'image/icon-4.png'],
    ['label' => 'new wardrobe', 'icon' => 'image/icon-5.png'],
];
?>

<section class="heading">
    <h3>our shop</h3>
    <p><a href="index.php">home</a> / <span>shop</span></p>
</section>

<section class="category">
    <h1 class="title">
        <span>our categories</span>
        <a href="shop.php">show all &gt;&gt;</a>
    </h1>
    <div class="box-container">
        <?php foreach ($categories as $cat): ?>
            <a href="shop.php?category=<?= urlencode($cat['label']) ?>" class="box">
                <img src="<?= htmlspecialchars($cat['icon']) ?>" alt="<?= htmlspecialchars($cat['label']) ?>">
                <h3><?= htmlspecialchars($cat['label']) ?></h3>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="products">
    <h1 class="title">
        <span>
            <?= $category !== '' ? htmlspecialchars($category) : ($search !== '' ? 'search: "' . htmlspecialchars($search) . '"' : 'our products') ?>
    </h1>

    <div class="box-container">
        <?php if (empty($products)): ?>
            <p style="font-size:1.7rem;color:#5e473e;padding:2rem;">No matching furniture found.</p>
        <?php else: ?>
            <?php foreach ($products as $item): ?>
                <div class="box">
                    <div class="icons">
                        <a href="cart.php?add=<?= (int)$item['id'] ?>&redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>"
                           class="ri-shopping-cart-line" title="Add to cart"></a>
                        <a href="room_picker.php?room=<?= urlencode($item['room_type']) ?>"
                           class="ri-home-smile-line" title="View room ideas"></a>
                    </div>
                    <div class="image">
                        <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
                    </div>
                    <div class="content">
                        <div class="price">$<?= number_format((float)$item['price'], 2) ?></div>
                        <h3><?= htmlspecialchars($item['name']) ?></h3>
                        <p style="font-size:1.3rem;color:#845f51;">Room: <?= htmlspecialchars($item['room_type']) ?></p>
                        <div class="stars">
                            <?php for ($i = 0; $i < (int)$item['rating']; $i++): ?>
                                <i class="fas fa-star"></i>
                            <?php endfor; ?>
                            <span> (<?= (int)$item['reviews_count'] ?>) </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/components/footer.php'; ?>