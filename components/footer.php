<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['newsletter_email'])) {
    $subEmail = trim($_POST['newsletter_email']);
    if (filter_var($subEmail, FILTER_VALIDATE_EMAIL)) {
        $subStmt = $pdo->prepare("INSERT IGNORE INTO subscribers (email) VALUES (:email)");
        $subStmt->execute(['email' => $subEmail]);
        echo "<script>alert('Subscribed to FurnishMe newsletter!');</script>";
    }
}
?>

<section class="footer">
    <div class="box-container">
        <div class="box">
            <h3>quick links</h3>
            <a href="index.php"> <i class="ri-arrow-right-line"></i> home</a>
            <a href="shop.php"> <i class="ri-arrow-right-line"></i> shop</a>
            <a href="about.php"> <i class="ri-arrow-right-line"></i> about</a>
            <a href="team.php"> <i class="ri-arrow-right-line"></i> team</a>
            <a href="blog.php"> <i class="ri-arrow-right-line"></i> blog</a>
            <a href="contact.php"> <i class="ri-arrow-right-line"></i> contact</a>
        </div>

        <div class="box">
            <h3>extra links</h3>
            <a href="orders.php"> <i class="ri-arrow-right-line"></i> my order</a>
            <a href="cart.php"> <i class="ri-arrow-right-line"></i> my cart</a>
            <a href="register.php"> <i class="ri-arrow-right-line"></i> my account</a>
            <a href="admin.php"> <i class="ri-arrow-right-line"></i> admin panel</a>
        </div>

        <div class="box">
            <h3>follow us</h3>
            <a href="#"> <i class="ri-facebook-fill"></i> facebook</a>
            <a href="#"> <i class="ri-twitter-fill"></i> twitter</a>
            <a href="#"> <i class="ri-instagram-fill"></i> instagram</a>
            <a href="#"> <i class="ri-linkedin-box-fill"></i> linkedin</a>
            <a href="#"> <i class="ri-pinterest-fill"></i> pinterest</a>
        </div>

        <div class="box">
            <h3>newsletter</h3>
            <p>subscribe for latest updates</p>
            <form method="POST">
                <input type="email" name="newsletter_email" placeholder="enter your email" required>
                <input type="submit" value="subscribe" class="btn">
            </form>
        </div>
    </div>
</section>

<section class="credit">
    coded by Developer Daniel
</section>

<script src="js/script.js"></script>
</body>
</html>