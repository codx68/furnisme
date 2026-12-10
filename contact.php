<?php
$pageTitle = 'Contact - FurnishMe';
require_once __DIR__ . '/components/header.php';

$statusMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = preg_replace('/\D+/', '', trim($_POST['phone'] ?? ''));
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name !== '' && filter_var($email, FILTER_VALIDATE_EMAIL) && $message !== '') {
        $stmt = $pdo->prepare(
            "INSERT INTO messages (name, phone, email, message) VALUES (:name, :phone, :email, :message)"
        );
        $stmt->execute([
            'name' => $name,
            'phone' => $phone !== '' ? $phone : null,
            'email' => $email,
            'message' => $message,
        ]);
        $statusMsg = "Thank you! Your message has been saved.";
    } else {
        $statusMsg = "Please enter your name, a valid email address, and a message.";
    }
}
?>

<section class="heading">
    <h3>contact us</h3>
    <p><a href="index.php">home</a> / <span>contact</span></p>
</section>

<div class="contact">
    <form method="POST">
        <h3>get in touch</h3>
        <?php if ($statusMsg): ?>
            <p style="color:#5e473e;font-size:1.6rem;margin-bottom:1rem;font-weight:500;"><?= htmlspecialchars($statusMsg) ?></p>
        <?php endif; ?>
        <span>your name</span>
        <input type="text" name="name" class="box" required>
        <span>your number</span>
        <input type="tel" name="phone" class="box" inputmode="numeric" pattern="[0-9]*"
            oninput="this.value = this.value.replace(/[^0-9]/g, '');">
        <span>your email</span>
        <input type="email" name="email" class="box" required>
        <span>your message</span>
        <textarea name="message" cols="30" rows="10" class="box" required></textarea>
        <input type="submit" value="send message" class="btn">
    </form>

    <iframe class="map"
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d7635.167591506357!2d96.06651810000001!3d16.896471100000003!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c195d9e8dad87d%3A0x27a5d8b44f026ac8!2z4YCQ4YCU4YC64YCW4YCt4YCv4YC44YCU4YCK4YC64YC44YCh4YCt4YCZ4YC64YCb4YCsIOGAoeGAleGAreGAr-GAhOGAuuGAuCjhgYEpIOGAnuGAr-GAtuGAuOGAmOGAruGAuOGAguGAreGAkOGAug!5e0!3m2!1sen!2smm!4v1727112860930!5m2!1sen!2smm"
        allowfullscreen="" loading="lazy"></iframe>
</div>

<?php require_once __DIR__ . '/components/footer.php'; ?>