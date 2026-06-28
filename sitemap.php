<?php
require_once 'config.php';
header("Content-Type: application/xml; charset=utf-8");

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>https://kaziksepeti.dlmtd.cloud/</loc>
        <lastmod>
            <?php echo date('Y-m-d'); ?>
        </lastmod>
        <changefreq>daily</changefreq>
        <priority>1.0</priority>
    </url>
    <url>
        <loc>https://kaziksepeti.dlmtd.cloud/add-product.php</loc>
        <lastmod>
            <?php echo date('Y-m-d'); ?>
        </lastmod>
        <changefreq>monthly</changefreq>
        <priority>0.5</priority>
    </url>

    <?php
    $stmt = $pdo->query("SELECT id, created_at FROM products WHERE status = 'approved' ORDER BY created_at DESC");
    $products = $stmt->fetchAll();

    foreach ($products as $product):
        ?>
        <url>
            <loc>https://kaziksepeti.dlmtd.cloud/product.php?id=
                <?php echo $product['id']; ?>
            </loc>
            <lastmod>
                <?php echo date('Y-m-d', strtotime($product['created_at'])); ?>
            </lastmod>
            <changefreq>weekly</changefreq>
            <priority>0.8</priority>
        </url>
    <?php endforeach; ?>
</urlset>