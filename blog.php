<?php
$pageTitle = 'Blog - FurnishMe';
require_once __DIR__ . '/components/header.php';

$stmt = $pdo->query("SELECT * FROM posts ORDER BY created_at DESC, id DESC");
$posts = $stmt->fetchAll();
?>

<section class="heading">
    <h3>our blog</h3>
    <p><a href="index.php">home</a> / <span>blog</span></p>
</section>

<section class="blog">
    <h1 class="title"> <span>our blogs</span> <a href="shop.php">shop items &gt;&gt;</a> </h1>

    <div class="box-container">
        <?php if (empty($posts)): ?>
            <p style="font-size:1.6rem;color:#5e473e;padding:2rem;">No blog posts yet.</p>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="box">
                    <div class="image">
                        <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                    </div>
                    <div class="content">
                        <h3><?= htmlspecialchars($post['title']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($post['excerpt'])) ?></p>
                        <a href="shop.php" class="btn">shop collection</a>
                        <div class="icons">
                            <a href="#"> <i class="fas fa-calendar"></i> <?= htmlspecialchars(date('M d, Y', strtotime($post['created_at']))) ?></a>
                            <a href="#"> <i class="fas fa-user"></i> by <?= htmlspecialchars($post['author']) ?></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/components/footer.php'; ?>