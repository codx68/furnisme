<?php
$pageTitle = 'Admin Panel - FurnishMe';
require_once __DIR__ . '/components/header.php';

$productCategories = [
    'house sofa'   => 'House Sofa',
    'working table'=> 'Working Table',
    'corner table' => 'Corner Table',
    'office chair' => 'Office Chair',
    'new wardrobe' => 'New Wardrobe',
];

function uploadAdminImage(string $fieldName, string $subFolder): array {
    if (empty($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'path' => null, 'error' => null];
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'path' => null, 'error' => 'Image upload failed (error code ' . (int)$file['error'] . ').'];
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        return ['ok' => false, 'path' => null, 'error' => 'Image must be 5 MB or smaller.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'path' => null, 'error' => 'Only JPG, PNG, WEBP, or GIF images are allowed.'];
    }

    $safeSub = preg_replace('/[^a-zA-Z0-9_-]/', '', $subFolder);
    $uploadDir = __DIR__ . '/image/' . ($safeSub !== '' ? $safeSub : 'uploads');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $filename = $safeSub . '_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $allowedMimes[$mime];
    $targetDisk = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $targetDisk)) {
        return ['ok' => false, 'path' => null, 'error' => 'Could not save uploaded image.'];
    }

    return ['ok' => true, 'path' => 'image/' . $safeSub . '/' . $filename, 'error' => null];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_action'])) {
    if ($_POST['admin_action'] === 'admin_login') {
        $username = trim($_POST['admin_user'] ?? '');
        $password = $_POST['admin_pass'] ?? '';

        if ($username === 'admin' && $password === '12345') {
            $_SESSION['is_admin'] = true;
            $_SESSION['flash'] = "Admin panel unlocked.";
        } else {
            $_SESSION['flash'] = "Invalid admin username or password.";
        }
        header("Location: admin.php");
        exit;
    }

    if ($_POST['admin_action'] === 'admin_logout') {
        unset($_SESSION['is_admin']);
        $_SESSION['flash'] = "Logged out of admin panel.";
        header("Location: admin.php");
        exit;
    }

    if ($_POST['admin_action'] === 'decline_order' && !empty($_SESSION['is_admin'])) {
        $orderId = (int)($_POST['order_id'] ?? 0);
        if ($orderId > 0) {
            $delStmt = $pdo->prepare("DELETE FROM orders WHERE id = :id");
            $delStmt->execute(['id' => $orderId]);
            $_SESSION['flash'] = "Order #" . $orderId . " has been declined and removed.";
        }
        header("Location: admin.php?tab=orders");
        exit;
    }

    // Add item to sell
    if ($_POST['admin_action'] === 'add_product' && !empty($_SESSION['is_admin'])) {
        $name = trim($_POST['product_name'] ?? '');
        $price = (float)($_POST['product_price'] ?? 0);
        $category = strtolower(trim($_POST['product_category'] ?? 'house sofa'));
        if (!array_key_exists($category, $productCategories)) {
            $category = 'house sofa';
        }
        $description = trim($_POST['product_description'] ?? '');

        $upload = uploadAdminImage('product_image_file', 'products');
        if (!$upload['ok']) {
            $_SESSION['flash'] = $upload['error'];
            header("Location: admin.php?tab=products");
            exit;
        }

        $image = $upload['path'] ?? 'image/product-1.png';

        if ($name !== '' && $price >= 0) {
            $insProd = $pdo->prepare(
                "INSERT INTO products (name, price, category, image, description) VALUES (:name, :price, :category, :image, :description)"
            );
            $insProd->execute([
                'name'        => $name,
                'price'       => $price,
                'category'    => $category,
                'image'       => $image,
                'description' => $description !== '' ? $description : null,
            ]);
            $_SESSION['flash'] = "Item added to store!";
        } else {
            $_SESSION['flash'] = "Please enter an item name and valid price.";
        }
        header("Location: admin.php?tab=products");
        exit;
    }

    // Update existing item
    if ($_POST['admin_action'] === 'update_product' && !empty($_SESSION['is_admin'])) {
        $productId = (int)($_POST['product_id'] ?? 0);
        $name = trim($_POST['product_name'] ?? '');
        $price = (float)($_POST['product_price'] ?? 0);
        $category = strtolower(trim($_POST['product_category'] ?? 'house sofa'));
        if (!array_key_exists($category, $productCategories)) {
            $category = 'house sofa';
        }
        $description = trim($_POST['product_description'] ?? '');

        $curStmt = $pdo->prepare("SELECT image FROM products WHERE id = :id LIMIT 1");
        $curStmt->execute(['id' => $productId]);
        $existingProd = $curStmt->fetch();

        if (!$existingProd) {
            $_SESSION['flash'] = "Item not found.";
            header("Location: admin.php?tab=products");
            exit;
        }

        $upload = uploadAdminImage('product_image_file', 'products');
        if (!$upload['ok']) {
            $_SESSION['flash'] = $upload['error'];
            header("Location: admin.php?tab=products&edit_product=" . $productId);
            exit;
        }

        $image = $upload['path'] ?? $existingProd['image'];

        if ($name !== '' && $price >= 0) {
            $updProd = $pdo->prepare(
                "UPDATE products SET name = :name, price = :price, category = :category, image = :image, description = :description WHERE id = :id"
            );
            $updProd->execute([
                'name'        => $name,
                'price'       => $price,
                'category'    => $category,
                'image'       => $image,
                'description' => $description !== '' ? $description : null,
                'id'          => $productId,
            ]);
            $_SESSION['flash'] = "Item #" . $productId . " updated!";
        } else {
            $_SESSION['flash'] = "Please enter an item name and valid price.";
        }
        header("Location: admin.php?tab=products");
        exit;
    }

    // Delete item
    if ($_POST['admin_action'] === 'delete_product' && !empty($_SESSION['is_admin'])) {
        $productId = (int)($_POST['product_id'] ?? 0);
        if ($productId > 0) {
            $delProd = $pdo->prepare("DELETE FROM products WHERE id = :id");
            $delProd->execute(['id' => $productId]);
            $_SESSION['flash'] = "Item #" . $productId . " deleted.";
        }
        header("Location: admin.php?tab=products");
        exit;
    }

    if ($_POST['admin_action'] === 'add_post' && !empty($_SESSION['is_admin'])) {
        $title = trim($_POST['post_title'] ?? '');
        $excerpt = trim($_POST['post_excerpt'] ?? '');
        $author = trim($_POST['post_author'] ?? 'admin');

        $upload = uploadAdminImage('post_image_file', 'blog');
        if (!$upload['ok']) {
            $_SESSION['flash'] = $upload['error'];
            header("Location: admin.php?tab=posts");
            exit;
        }

        $image = $upload['path'] ?? 'image/blog-1.jpg';

        if ($title !== '' && $excerpt !== '') {
            $insPost = $pdo->prepare(
                "INSERT INTO posts (title, excerpt, image, author) VALUES (:title, :excerpt, :image, :author)"
            );
            $insPost->execute([
                'title'   => $title,
                'excerpt' => $excerpt,
                'image'   => $image,
                'author'  => $author !== '' ? $author : 'admin',
            ]);
            $_SESSION['flash'] = "Blog post published!";
        } else {
            $_SESSION['flash'] = "Please enter both a blog title and content.";
        }
        header("Location: admin.php?tab=posts");
        exit;
    }

    if ($_POST['admin_action'] === 'update_post' && !empty($_SESSION['is_admin'])) {
        $postId = (int)($_POST['post_id'] ?? 0);
        $title = trim($_POST['post_title'] ?? '');
        $excerpt = trim($_POST['post_excerpt'] ?? '');
        $author = trim($_POST['post_author'] ?? 'admin');

        $curStmt = $pdo->prepare("SELECT image FROM posts WHERE id = :id LIMIT 1");
        $curStmt->execute(['id' => $postId]);
        $existingPost = $curStmt->fetch();

        if (!$existingPost) {
            $_SESSION['flash'] = "Blog post not found.";
            header("Location: admin.php?tab=posts");
            exit;
        }

        $upload = uploadAdminImage('post_image_file', 'blog');
        if (!$upload['ok']) {
            $_SESSION['flash'] = $upload['error'];
            header("Location: admin.php?tab=posts&edit_post=" . $postId);
            exit;
        }

        $image = $upload['path'] ?? $existingPost['image'];

        if ($title !== '' && $excerpt !== '') {
            $updPost = $pdo->prepare(
                "UPDATE posts SET title = :title, excerpt = :excerpt, image = :image, author = :author WHERE id = :id"
            );
            $updPost->execute([
                'title'   => $title,
                'excerpt' => $excerpt,
                'image'   => $image,
                'author'  => $author !== '' ? $author : 'admin',
                'id'      => $postId,
            ]);
            $_SESSION['flash'] = "Blog post #" . $postId . " updated!";
        } else {
            $_SESSION['flash'] = "Please enter both a blog title and content.";
        }
        header("Location: admin.php?tab=posts");
        exit;
    }

    if ($_POST['admin_action'] === 'delete_post' && !empty($_SESSION['is_admin'])) {
        $postId = (int)($_POST['post_id'] ?? 0);
        if ($postId > 0) {
            $delPost = $pdo->prepare("DELETE FROM posts WHERE id = :id");
            $delPost->execute(['id' => $postId]);
            $_SESSION['flash'] = "Blog post #" . $postId . " deleted.";
        }
        header("Location: admin.php?tab=posts");
        exit;
    }
}

$isAdmin = !empty($_SESSION['is_admin']);
$tab = $_GET['tab'] ?? 'dashboard';
$allowedTabs = ['dashboard', 'orders', 'products', 'posts', 'messages', 'subscribers'];
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'dashboard';
}

$editPostId = isset($_GET['edit_post']) ? (int)$_GET['edit_post'] : 0;
$editingPost = null;

$editProductId = isset($_GET['edit_product']) ? (int)$_GET['edit_product'] : 0;
$editingProduct = null;

$orders = [];
$orderItemsByOrder = [];
$products = [];
$posts = [];
$messages = [];
$subscribers = [];

if ($isAdmin) {
    $orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC")->fetchAll();

    $itemsStmt = $pdo->query("SELECT * FROM order_items ORDER BY id ASC");
    foreach ($itemsStmt->fetchAll() as $row) {
        $orderItemsByOrder[(int)$row['order_id']][] = $row;
    }

    $products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
    if ($editProductId > 0) {
        foreach ($products as $pr) {
            if ((int)$pr['id'] === $editProductId) {
                $editingProduct = $pr;
                break;
            }
        }
    }

    $posts = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC, id DESC")->fetchAll();
    if ($editPostId > 0) {
        foreach ($posts as $p) {
            if ((int)$p['id'] === $editPostId) {
                $editingPost = $p;
                break;
            }
        }
    }

    $messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
    $subscribers = $pdo->query("SELECT * FROM subscribers ORDER BY subscribed_at DESC")->fetchAll();
}

$adminBtnBase = "display:inline-flex;align-items:center;gap:0.6rem;padding:1rem 1.8rem;border-radius:1rem;font-size:1.5rem;font-weight:600;color:#ffffff;background:#845f51;border:none;cursor:pointer;white-space:nowrap;text-decoration:none;";
$adminTabActive = "background:#4a352d;color:#ffffff;box-shadow:0 0.2rem 0.6rem rgba(0,0,0,0.12);";
?>

<section class="heading">
    <h3>admin panel</h3>
    <p><a href="index.php">home</a> / <a href="admin.php">admin</a><?= $isAdmin && $tab !== 'dashboard' ? ' / <span>' . htmlspecialchars($tab) . '</span>' : '' ?></p>
</section>

<?php if (!$isAdmin): ?>
    <div class="contact">
        <form method="POST">
            <h3>admin login</h3>
            <input type="hidden" name="admin_action" value="admin_login">
            <span>username</span>
            <input type="text" name="admin_user" placeholder="enter admin username" class="box" required>
            <span>password</span>
            <input type="password" name="admin_pass" placeholder="enter admin password" class="box" required>
            <input type="submit" value="login to admin" class="btn" style="color:#ffffff;background:#5e473e;">
        </form>
    </div>
<?php else: ?>
    <section class="about">
        <div class="content" style="width:100%;">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1.5rem;margin-bottom:2rem;">
                <div>
                    <span style="font-size:1.4rem;color:#845f51;text-transform:uppercase;letter-spacing:0.08rem;">store management</span>
                    <h3 style="margin:0.2rem 0 0;font-size:2.6rem;color:#4a352d;">admin dashboard</h3>
                </div>
                <form method="POST" style="margin:0;">
                    <input type="hidden" name="admin_action" value="admin_logout">
                    <button type="submit" style="<?= $adminBtnBase ?>background:#4a352d;">
                        <i class="ri-logout-box-r-line"></i> logout admin
                    </button>
                </form>
            </div>

            <!-- Admin Section Links -->
            <div style="display:flex;flex-wrap:wrap;gap:1rem;margin-bottom:2.5rem;padding-bottom:1.8rem;border-bottom:0.15rem solid #d8c2b8;">
                <a href="admin.php?tab=dashboard" style="<?= $adminBtnBase ?><?= $tab === 'dashboard' ? $adminTabActive : '' ?>">
                    overview
                </a>
                <a href="admin.php?tab=orders" style="<?= $adminBtnBase ?><?= $tab === 'orders' ? $adminTabActive : '' ?>">
                    customer purchases (<?= count($orders) ?>)
                </a>
                <a href="admin.php?tab=products" style="<?= $adminBtnBase ?><?= $tab === 'products' ? $adminTabActive : '' ?>">
                    shop items (<?= count($products) ?>)
                </a>
                <a href="admin.php?tab=posts" style="<?= $adminBtnBase ?><?= $tab === 'posts' ? $adminTabActive : '' ?>">
                    blog posts (<?= count($posts) ?>)
                </a>
                <a href="admin.php?tab=messages" style="<?= $adminBtnBase ?><?= $tab === 'messages' ? $adminTabActive : '' ?>">
                    messages (<?= count($messages) ?>)
                </a>
                <a href="admin.php?tab=subscribers" style="<?= $adminBtnBase ?><?= $tab === 'subscribers' ? $adminTabActive : '' ?>">
                    subscribers (<?= count($subscribers) ?>)
                </a>
            </div>

            <?php if ($tab === 'dashboard'): ?>
                <!-- Overview Cards -->
                <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(23rem, 1fr));gap:1.8rem;">
                    <div style="background:#faf7f6;padding:2.2rem;border-radius:1.6rem;border:0.1rem solid #d8c2b8;display:flex;flex-direction:column;justify-content:space-between;gap:1.4rem;">
                        <div>
                            <h3 style="font-size:2rem;color:#4a352d;margin:0 0 0.6rem;display:flex;align-items:center;gap:0.7rem;">
                                <i class="ri-shopping-bag-3-line" style="color:#845f51;"></i> Customer Purchases
                            </h3>
                            <p style="font-size:1.55rem;color:#6e554b;margin:0;">
                                <?= count($orders) ?> total order(s)
                            </p>
                        </div>
                        <div>
                            <a href="admin.php?tab=orders" style="<?= $adminBtnBase ?>">view all orders &rarr;</a>
                        </div>
                    </div>

                    <div style="background:#faf7f6;padding:2.2rem;border-radius:1.6rem;border:0.1rem solid #d8c2b8;display:flex;flex-direction:column;justify-content:space-between;gap:1.4rem;">
                        <div>
                            <h3 style="font-size:2rem;color:#4a352d;margin:0 0 0.6rem;display:flex;align-items:center;gap:0.7rem;">
                                <i class="ri-sofa-line" style="color:#845f51;"></i> Shop Items
                            </h3>
                            <p style="font-size:1.55rem;color:#6e554b;margin:0;">
                                <?= count($products) ?> item(s) in catalog
                            </p>
                        </div>
                        <div>
                            <a href="admin.php?tab=products" style="<?= $adminBtnBase ?>">manage items &rarr;</a>
                        </div>
                    </div>

                    <div style="background:#faf7f6;padding:2.2rem;border-radius:1.6rem;border:0.1rem solid #d8c2b8;display:flex;flex-direction:column;justify-content:space-between;gap:1.4rem;">
                        <div>
                            <h3 style="font-size:2rem;color:#4a352d;margin:0 0 0.6rem;display:flex;align-items:center;gap:0.7rem;">
                                <i class="ri-article-line" style="color:#845f51;"></i> Blog Posts
                            </h3>
                            <p style="font-size:1.55rem;color:#6e554b;margin:0;">
                                <?= count($posts) ?> published post(s)
                            </p>
                        </div>
                        <div>
                            <a href="admin.php?tab=posts" style="<?= $adminBtnBase ?>">manage blog &rarr;</a>
                        </div>
                    </div>

                    <div style="background:#faf7f6;padding:2.2rem;border-radius:1.6rem;border:0.1rem solid #d8c2b8;display:flex;flex-direction:column;justify-content:space-between;gap:1.4rem;">
                        <div>
                            <h3 style="font-size:2rem;color:#4a352d;margin:0 0 0.6rem;display:flex;align-items:center;gap:0.7rem;">
                                <i class="ri-mail-line" style="color:#845f51;"></i> Contact Messages
                            </h3>
                            <p style="font-size:1.55rem;color:#6e554b;margin:0;">
                                <?= count($messages) ?> customer message(s)
                            </p>
                        </div>
                        <div>
                            <a href="admin.php?tab=messages" style="<?= $adminBtnBase ?>">read messages &rarr;</a>
                        </div>
                    </div>

                    <div style="background:#faf7f6;padding:2.2rem;border-radius:1.6rem;border:0.1rem solid #d8c2b8;display:flex;flex-direction:column;justify-content:space-between;gap:1.4rem;">
                        <div>
                            <h3 style="font-size:2rem;color:#4a352d;margin:0 0 0.6rem;display:flex;align-items:center;gap:0.7rem;">
                                <i class="ri-user-follow-line" style="color:#845f51;"></i> Subscribers
                            </h3>
                            <p style="font-size:1.55rem;color:#6e554b;margin:0;">
                                <?= count($subscribers) ?> newsletter signup(s)
                            </p>
                        </div>
                        <div>
                            <a href="admin.php?tab=subscribers" style="<?= $adminBtnBase ?>">view list &rarr;</a>
                        </div>
                    </div>
                </div>

            <?php elseif ($tab === 'orders'): ?>
                <!-- Customer Purchases List -->
                <h3 style="margin-bottom:1.5rem;font-size:2.2rem;color:#4a352d;">all customer purchases (<?= count($orders) ?>)</h3>
                <?php if (empty($orders)): ?>
                    <p style="font-size:1.6rem;color:#5e473e;">No customer orders yet.</p>
                <?php else: ?>
                    <?php foreach ($orders as $ord): ?>
                        <?php $oid = (int)$ord['id']; ?>
                        <?php $items = $orderItemsByOrder[$oid] ?? []; ?>
                        <div style="background:#faf7f6;padding:1.8rem;border-radius:1.5rem;margin-bottom:1.5rem;border:0.1rem solid #d8c2b8;">
                            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:0.8rem;">
                                <h3 style="font-size:2rem;color:#4a352d;margin:0;">
                                    Order #<?= $oid ?> — $<?= number_format((float)$ord['total_amount'], 2) ?>
                                </h3>
                                <form method="POST" style="margin:0;" onsubmit="return confirm('Decline and delete Order #<?= $oid ?>?');">
                                    <input type="hidden" name="admin_action" value="decline_order">
                                    <input type="hidden" name="order_id" value="<?= $oid ?>">
                                    <button type="submit" style="<?= $adminBtnBase ?>background:#b3261e;">decline order</button>
                                </form>
                            </div>

                            <p style="font-size:1.5rem;color:#4a352d;margin-bottom:0.4rem;">
                                <strong>Customer:</strong> <?= htmlspecialchars($ord['customer_name']) ?>
                                (<?= htmlspecialchars($ord['customer_email']) ?>)
                            </p>
                            <p style="font-size:1.5rem;color:#4a352d;margin-bottom:0.4rem;">
                                <strong>Address:</strong> <?= htmlspecialchars($ord['shipping_address']) ?>
                            </p>
                            <p style="font-size:1.4rem;color:#6e554b;margin-bottom:1.2rem;">
                                <strong>Date:</strong> <?= htmlspecialchars($ord['created_at']) ?>
                                | <strong>Subtotal:</strong> $<?= number_format((float)$ord['subtotal'], 2) ?>
                                | <strong>Discount:</strong> -$<?= number_format((float)$ord['discount_amount'], 2) ?>
                                <?= $ord['promo_code'] ? ' (' . htmlspecialchars($ord['promo_code']) . ')' : '' ?>
                            </p>

                            <div style="background:#ffffff;padding:1.2rem 1.5rem;border-radius:1rem;border:0.1rem solid #eadad2;">
                                <strong style="font-size:1.5rem;color:#4a352d;">Purchased Items:</strong>
                                <?php if (empty($items)): ?>
                                    <p style="font-size:1.4rem;color:#6e554b;margin-top:0.4rem;">No line items recorded.</p>
                                <?php else: ?>
                                    <?php foreach ($items as $it): ?>
                                        <p style="font-size:1.5rem;color:#4a352d;margin-top:0.5rem;">
                                            &bull; <?= htmlspecialchars($it['product_name']) ?> &times; <?= (int)$it['quantity'] ?>
                                            @ $<?= number_format((float)$it['unit_price'], 2) ?> each
                                        </p>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php elseif ($tab === 'products'): ?>
                <?php if ($editingProduct): ?>
                    <?php $currentEditCat = strtolower(trim($editingProduct['category'] ?? 'house sofa')); ?>
                    <!-- Edit Existing Shop Item -->
                    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1.2rem;">
                        <h3 style="font-size:2.2rem;color:#4a352d;margin:0;">edit item #<?= (int)$editingProduct['id'] ?></h3>
                        <a href="admin.php?tab=products" style="<?= $adminBtnBase ?>background:#6e554b;">cancel edit</a>
                    </div>
                    <form method="POST" enctype="multipart/form-data" style="background:#faf7f6;padding:2rem;border-radius:1.5rem;border:0.1rem solid #d8c2b8;max-width:65rem;margin-bottom:2.5rem;">
                        <input type="hidden" name="admin_action" value="update_product">
                        <input type="hidden" name="product_id" value="<?= (int)$editingProduct['id'] ?>">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">item name</p>
                        <input type="text" name="product_name" value="<?= htmlspecialchars($editingProduct['name']) ?>" required
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">price ($)</p>
                        <input type="number" name="product_price" step="0.01" min="0" value="<?= htmlspecialchars((string)$editingProduct['price']) ?>" required
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">category</p>
                        <select name="product_category"
                                style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">
                            <?php foreach ($productCategories as $catKey => $catLabel): ?>
                                <option value="<?= htmlspecialchars($catKey) ?>" <?= $currentEditCat === $catKey ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($catLabel) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">current picture</p>
                        <div style="margin-bottom:1rem;">
                            <img src="<?= htmlspecialchars($editingProduct['image']) ?>" alt="" style="height:10rem;border-radius:1rem;border:0.1rem solid #caab9f;">
                        </div>

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">choose new picture</p>
                        <input type="file" name="product_image_file" accept="image/*"
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">description</p>
                        <textarea name="product_description" rows="3" placeholder="Optional item details..."
                                  style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.4rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;"><?= htmlspecialchars($editingProduct['description'] ?? '') ?></textarea>

                        <button type="submit" style="<?= $adminBtnBase ?>">save item changes</button>
                    </form>
                <?php else: ?>
                    <!-- Add New Shop Item -->
                    <h3 style="font-size:2.2rem;color:#4a352d;margin-bottom:1.2rem;">post an item to sell</h3>
                    <form method="POST" enctype="multipart/form-data" style="background:#faf7f6;padding:2rem;border-radius:1.5rem;border:0.1rem solid #d8c2b8;max-width:65rem;margin-bottom:2.5rem;">
                        <input type="hidden" name="admin_action" value="add_product">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">item name</p>
                        <input type="text" name="product_name" placeholder="e.g. Velvet Lounge Sofa" required
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">price ($)</p>
                        <input type="number" name="product_price" step="0.01" min="0" placeholder="e.g. 249.00" required
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">category</p>
                        <select name="product_category"
                                style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">
                            <?php foreach ($productCategories as $catKey => $catLabel): ?>
                                <option value="<?= htmlspecialchars($catKey) ?>"><?= htmlspecialchars($catLabel) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">choose picture from laptop</p>
                        <input type="file" name="product_image_file" accept="image/*"
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">description</p>
                        <textarea name="product_description" rows="3" placeholder="Optional item details..."
                                  style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.4rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;"></textarea>

                        <button type="submit" style="<?= $adminBtnBase ?>">add item to sell</button>
                    </form>
                <?php endif; ?>

                <h3 style="font-size:2.2rem;color:#4a352d;margin-bottom:1.2rem;">store items (<?= count($products) ?>)</h3>
                <?php if (empty($products)): ?>
                    <p style="font-size:1.5rem;color:#5e473e;">No items in the store yet.</p>
                <?php else: ?>
                    <?php foreach ($products as $pr): ?>
                        <div style="background:#faf7f6;padding:1.5rem;border-radius:1.2rem;margin-bottom:1rem;border:0.1rem solid #d8c2b8;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1rem;">
                            <div style="display:flex;align-items:center;gap:1.2rem;">
                                <img src="<?= htmlspecialchars($pr['image']) ?>" alt="" style="width:7rem;height:6rem;object-fit:cover;border-radius:0.8rem;background:#fff;">
                                <div>
                                    <strong style="font-size:1.75rem;color:#4a352d;"><?= htmlspecialchars($pr['name']) ?></strong>
                                    <p style="font-size:1.45rem;color:#6e554b;margin-top:0.2rem;">
                                        $<?= number_format((float)$pr['price'], 2) ?> | Category: <?= htmlspecialchars($pr['category']) ?>
                                    </p>
                                </div>
                            </div>
                            <div style="display:flex;flex-wrap:wrap;gap:0.8rem;">
                                <a href="admin.php?tab=products&edit_product=<?= (int)$pr['id'] ?>" style="<?= $adminBtnBase ?>">edit</a>
                                <form method="POST" style="margin:0;" onsubmit="return confirm('Delete this item from the store?');">
                                    <input type="hidden" name="admin_action" value="delete_product">
                                    <input type="hidden" name="product_id" value="<?= (int)$pr['id'] ?>">
                                    <button type="submit" style="<?= $adminBtnBase ?>background:#b3261e;">delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php elseif ($tab === 'posts'): ?>
                <?php if ($editingPost): ?>
                    <!-- Edit Existing Blog Post -->
                    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1.2rem;">
                        <h3 style="font-size:2.2rem;color:#4a352d;margin:0;">edit blog post #<?= (int)$editingPost['id'] ?></h3>
                        <a href="admin.php?tab=posts" style="<?= $adminBtnBase ?>background:#6e554b;">cancel edit</a>
                    </div>
                    <form method="POST" enctype="multipart/form-data" style="background:#faf7f6;padding:2rem;border-radius:1.5rem;border:0.1rem solid #d8c2b8;max-width:65rem;margin-bottom:2.5rem;">
                        <input type="hidden" name="admin_action" value="update_post">
                        <input type="hidden" name="post_id" value="<?= (int)$editingPost['id'] ?>">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">post title</p>
                        <input type="text" name="post_title" value="<?= htmlspecialchars($editingPost['title']) ?>" required
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">current picture</p>
                        <div style="margin-bottom:1rem;">
                            <img src="<?= htmlspecialchars($editingPost['image']) ?>" alt="" style="height:10rem;border-radius:1rem;border:0.1rem solid #caab9f;">
                        </div>

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">choose new picture</p>
                        <input type="file" name="post_image_file" accept="image/*"
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">author</p>
                        <input type="text" name="post_author" value="<?= htmlspecialchars($editingPost['author']) ?>"
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">post content</p>
                        <textarea name="post_excerpt" rows="4" required
                                  style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.4rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;"><?= htmlspecialchars($editingPost['excerpt']) ?></textarea>

                        <button type="submit" style="<?= $adminBtnBase ?>">save changes</button>
                    </form>
                <?php else: ?>
                    <!-- Publish New Blog Post -->
                    <h3 style="font-size:2.2rem;color:#4a352d;margin-bottom:1.2rem;">publish a blog post</h3>
                    <form method="POST" enctype="multipart/form-data" style="background:#faf7f6;padding:2rem;border-radius:1.5rem;border:0.1rem solid #d8c2b8;max-width:65rem;margin-bottom:2.5rem;">
                        <input type="hidden" name="admin_action" value="add_post">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">post title</p>
                        <input type="text" name="post_title" placeholder="e.g. How to Style a Cozy Studio" required
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">choose picture from laptop</p>
                        <input type="file" name="post_image_file" accept="image/*"
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">author</p>
                        <input type="text" name="post_author" value="admin"
                               style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.2rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;">

                        <p style="margin-bottom:0.5rem;font-size:1.5rem;color:#4a352d;font-weight:600;">post content</p>
                        <textarea name="post_excerpt" rows="4" placeholder="Write your furniture or room styling post..." required
                                  style="width:100%;padding:1rem 1.2rem;font-size:1.5rem;margin-bottom:1.4rem;border-radius:1rem;background:#ffffff;color:#4a352d;border:0.1rem solid #caab9f;"></textarea>

                        <button type="submit" style="<?= $adminBtnBase ?>">publish post</button>
                    </form>
                <?php endif; ?>

                <h3 style="font-size:2.2rem;color:#4a352d;margin-bottom:1.2rem;">published blog posts (<?= count($posts) ?>)</h3>
                <?php if (empty($posts)): ?>
                    <p style="font-size:1.5rem;color:#5e473e;">No posts yet.</p>
                <?php else: ?>
                    <?php foreach ($posts as $p): ?>
                        <div style="background:#faf7f6;padding:1.5rem;border-radius:1.2rem;margin-bottom:1rem;border:0.1rem solid #d8c2b8;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:1rem;">
                            <div style="display:flex;align-items:center;gap:1.2rem;">
                                <img src="<?= htmlspecialchars($p['image']) ?>" alt="" style="width:7rem;height:5.5rem;object-fit:cover;border-radius:0.8rem;">
                                <div>
                                    <strong style="font-size:1.75rem;color:#4a352d;"><?= htmlspecialchars($p['title']) ?></strong>
                                    <p style="font-size:1.4rem;color:#6e554b;margin-top:0.2rem;">by <?= htmlspecialchars($p['author']) ?> | <?= htmlspecialchars($p['created_at']) ?></p>
                                </div>
                            </div>
                            <div style="display:flex;flex-wrap:wrap;gap:0.8rem;">
                                <a href="admin.php?tab=posts&edit_post=<?= (int)$p['id'] ?>" style="<?= $adminBtnBase ?>">edit</a>
                                <form method="POST" style="margin:0;" onsubmit="return confirm('Delete this blog post?');">
                                    <input type="hidden" name="admin_action" value="delete_post">
                                    <input type="hidden" name="post_id" value="<?= (int)$p['id'] ?>">
                                    <button type="submit" style="<?= $adminBtnBase ?>background:#b3261e;">delete</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php elseif ($tab === 'messages'): ?>
                <!-- Contact Messages -->
                <h3 style="font-size:2.2rem;color:#4a352d;margin-bottom:1.2rem;">contact messages (<?= count($messages) ?>)</h3>
                <?php if (empty($messages)): ?>
                    <p style="font-size:1.5rem;color:#5e473e;">No messages yet.</p>
                <?php else: ?>
                    <?php foreach ($messages as $msg): ?>
                        <div style="background:#faf7f6;padding:1.6rem;border-radius:1.2rem;margin-bottom:1rem;border:0.1rem solid #d8c2b8;">
                            <p style="font-size:1.55rem;color:#4a352d;margin-bottom:0.3rem;">
                                <strong><?= htmlspecialchars($msg['name']) ?></strong> (<?= htmlspecialchars($msg['email']) ?>)
                                <?= $msg['phone'] ? ' | ' . htmlspecialchars($msg['phone']) : '' ?>
                            </p>
                            <p style="font-size:1.35rem;color:#6e554b;margin-bottom:0.8rem;"><?= htmlspecialchars($msg['created_at']) ?></p>
                            <p style="font-size:1.5rem;color:#4a352d;"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            <?php elseif ($tab === 'subscribers'): ?>
                <!-- Newsletter Subscribers -->
                <h3 style="font-size:2.2rem;color:#4a352d;margin-bottom:1.2rem;">newsletter subscribers (<?= count($subscribers) ?>)</h3>
                <?php if (empty($subscribers)): ?>
                    <p style="font-size:1.5rem;color:#5e473e;">No subscribers yet.</p>
                <?php else: ?>
                    <div style="background:#faf7f6;padding:1.6rem 2rem;border-radius:1.2rem;border:0.1rem solid #d8c2b8;">
                        <ul style="font-size:1.55rem;color:#4a352d;padding-left:2rem;margin:0;">
                            <?php foreach ($subscribers as $sub): ?>
                                <li style="margin-bottom:0.5rem;">
                                    <?= htmlspecialchars($sub['email']) ?> <span style="color:#6e554b;font-size:1.4rem;">(<?= htmlspecialchars($sub['subscribed_at']) ?>)</span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<?php require_once __DIR__ . '/components/footer.php'; ?>