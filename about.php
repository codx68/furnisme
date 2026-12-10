<?php
$pageTitle = 'About - FurnishMe';
require_once __DIR__ . '/components/header.php';
?>

<section class="heading">
    <h3>our shop</h3>
    <p><a href="index.php">home</a> / <span>about</span></p>
</section>

<section class="about">
    <div class="image">
        <img src="image/about-img.jpg" alt="">
    </div>

    <div class="content">
        <span>welcome to our shop</span>
        <h3>we make your home more astonishing</h3>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid fugit labore facere non autem soluta
            tempora natus, sequi obcaecati esse officia aspernatur impedit dignissimos ut porro praesentium
            similique numquam magnam.</p>
        <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Numquam sequi illo cum expedita, eius
            laboriosam? Blanditiis quisquam, iure nisi, ex amet odit obcaecati eaque voluptatibus porro repudiandae
            sit libero debitis!</p>
        <a href="shop.php" class="btn">explore shop</a>
    </div>
</section>

<section class="services">
    <h1 class="title"> <span>our services</span> <a href="shop.php">view all &gt;&gt;</a></h1>

    <div class="box-container">
        <div class="box">
            <img src="image/serv-1.png" alt="">
            <h3>product selling</h3>
            <p>Quality chairs, sofas, tables, and wardrobes built for everyday comfort and durability.</p>
            <a href="shop.php" class="btn">read more</a>
        </div>

        <div class="box">
            <img src="image/serv-2.png" alt="">
            <h3>room planning</h3>
            <p>Use our interactive room picker to match pieces to your exact room type and budget.</p>
            <a href="room_picker.php" class="btn">try now</a>
        </div>

        <div class="box">
            <img src="image/serv-3.png" alt="">
            <h3>24 / 7 support</h3>
            <p>Questions about delivery or custom sizing? Reach out anytime through our contact page.</p>
            <a href="contact.php" class="btn">contact us</a>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/components/footer.php'; ?>