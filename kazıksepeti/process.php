<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = htmlspecialchars(trim($_POST['title']));
    $price_tr = floatval($_POST['price_tr']);
    $price_world = floatval($_POST['price_world']);
    $link_tr = filter_var($_POST['link_tr'], FILTER_VALIDATE_URL);
    $link_world = filter_var($_POST['link_world'], FILTER_VALIDATE_URL);
    $category = htmlspecialchars(trim($_POST['category']));
    $image_url = filter_var($_POST['image_url'], FILTER_VALIDATE_URL);
    $note = htmlspecialchars(trim($_POST['note']));
    $email = htmlspecialchars(trim($_POST['email']));

    // Basit doğrulama - Eğer resim yoksa placeholder koy
    if (!$image_url) {
        $image_url = "https://placehold.co/400x400/1e293b/FFFFFF/png?text=Gorsel+Yok";
    }

    if ($title && $price_tr && $price_world && $link_tr && $link_world) {
        $stmt = $pdo->prepare("INSERT INTO products (title, price_tr, price_world, link_tr, link_world, category, image_url, note, email, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");

        if ($stmt->execute([$title, $price_tr, $price_world, $link_tr, $link_world, $category, $image_url, $note, $email])) {
            // Başarılı
            echo "<script>alert('Ürün başarıyla gönderildi! Onaylandıktan sonra yayınlanacaktır.'); window.location.href='index.php';</script>";
        } else {
            echo "<script>alert('Bir hata oluştu.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Lütfen zorunlu alanları doldurunuz.'); window.history.back();</script>";
    }
}
?>