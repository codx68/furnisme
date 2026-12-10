<?php
$pageTitle = 'Home - FurnishMe';
require_once __DIR__ . '/components/header.php';
?>

<section class="home">
    <div class="slides-container">
        <div class="slide active">
            <div class="content">
                <span>new arrivals</span>
                <h3>flexible chair</h3>
                <p>Ergonomic comfort crafted for modern living rooms and home workspaces.</p>
                <a href="shop.php" class="btn">shop now</a>
            </div>
            <div class="image">
                <img src="image/home-img-1.png" alt="Flexible chair">
            </div>
        </div>

        <div class="slide">
            <div class="content">
                <span>room planner</span>
                <h3>curated spaces</h3>
                <p>Match sofas, desks, and storage to your room type and budget in seconds.</p>
                <a href="room_picker.php" class="btn">try room picker</a>
            </div>
            <div class="image">
                <img src="image/home-img-2.png" alt="Curated spaces">
            </div>
        </div>
    </div>

    <div id="slide-next" onclick="next()" class="ri-arrow-right-line"></div>
    <div id="slide-prev" onclick="prev()" class="ri-arrow-left-line"></div>
</section>

<section class="banner-container">
    <div class="banner">
        <img src="image/banner-1.jpg" alt="">
        <div class="content">
            <span>limited offer</span>
            <h3>use code CODX68</h3>
            <a href="shop.php" class="btn">shop now</a>
        </div>
    </div>

    <div class="banner">
        <img src="image/banner-2.jpg" alt="">
        <div class="content">
            <span>room style</span>
            <h3>match your room</h3>
            <a href="room_picker.php" class="btn">explore</a>
        </div>
    </div>

    <div class="banner">
        <img src="image/banner-3.jpg" alt="">
        <div class="content">
            <span>new collection</span>
            <h3>modern living</h3>
            <a href="shop.php" class="btn">shop now</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/components/footer.php'; ?>