<?php
$pageTitle = 'Team - FurnishMe';
require_once __DIR__ . '/components/header.php';
?>

<section class="heading">
    <h3>our team</h3>
    <p><a href="index.php">home</a> / <span>team</span></p>
</section>

<section class="team">
    <h1 class="title"> <span>our team</span> <a href="contact.php">contact us &gt;&gt;</a></h1>

    <div class="box-container">
        <?php for ($i = 1; $i <= 6; $i++): ?>
            <div class="box">
                <div class="share">
                    <a href="https://www.facebook.com/" class="ri-facebook-fill"></a>
                    <a href="https://x.com/" class="ri-twitter-fill"></a>
                    <a href="https://www.pinterest.com/" class="ri-pinterest-fill"></a>
                    <a href="https://www.instagram.com/" class="ri-instagram-fill"></a>
                </div>
                <div class="image">
                    <img src="image/team-<?= $i ?>.jpg" alt="">
                </div>
                <div class="user">
                    <h3>john deo</h3>
                    <span>designer</span>
                </div>
            </div>
        <?php endfor; ?>
    </div>
</section>

<?php require_once __DIR__ . '/components/footer.php'; ?>