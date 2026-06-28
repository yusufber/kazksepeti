<?php
require_once 'config.php';
include 'includes/header.php';

// Onaylı ürünleri çek
$stmt = $pdo->query("SELECT * FROM products WHERE status = 'approved' ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<div class="bg-gradient-to-b from-surface to-background py-16 text-center px-4">
    <h1 class="text-4xl md:text-5xl font-extrabold mb-4">
        Türkiye'deki <span class="text-primary">Fahiş Fiyatları</span> İfşa Et
    </h1>
    <p class="text-gray-400 max-w-2xl mx-auto text-lg mb-8">
        Yurt dışı ve Türkiye arasındaki uçurum fiyat farklarını ortaya çıkarıyoruz.
        Gördüğün kazığı paylaş, herkes bilsin.
    </p>
    <a href="add-product.php"
        class="inline-block bg-white text-background hover:bg-gray-200 font-bold px-8 py-3 rounded-full transition">
        <i class="fa-solid fa-bullhorn mr-2"></i> Bir Ürün İfşa Et
    </a>
</div>

<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-2xl font-bold border-l-4 border-primary pl-3">Son Eklenenler</h2>
        <div class="text-sm text-gray-400">
            Toplam <strong>
                <?php echo count($products); ?>
            </strong> kazık listeleniyor
        </div>
    </div>

    <?php if (count($products) > 0): ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($products as $product):
                $diff = $product['price_tr'] - $product['price_world'];
                $percentage = ($product['price_world'] > 0) ? round(($diff / $product['price_world']) * 100) : 0;
                ?>
                <div
                    class="bg-surface rounded-xl overflow-hidden border border-gray-800 hover:border-gray-700 transition group shadow-lg">
                    <div class="relative h-56 bg-white p-4 flex items-center justify-center">
                        <span
                            class="absolute top-3 right-3 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full z-10 animate-pulse">
                            %
                            <?php echo $percentage; ?> daha pahalı
                        </span>
                        <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                            alt="<?php echo htmlspecialchars($product['title']); ?>"
                            class="max-h-full max-w-full object-contain transition group-hover:scale-105">
                    </div>

                    <div class="p-5">
                        <div class="flex justify-between items-start mb-2">
                            <span
                                class="bg-gray-800 text-gray-300 text-xs px-2 py-1 rounded uppercase tracking-wider font-semibold">
                                <?php echo htmlspecialchars($product['category']); ?>
                            </span>
                            <span class="text-gray-500 text-xs flex items-center gap-1">
                                <i class="fa-regular fa-clock"></i>
                                <?php echo date('d.m.Y', strtotime($product['created_at'])); ?>
                            </span>
                        </div>

                        <h3 class="text-lg font-bold mb-4 line-clamp-2 h-14"
                            title="<?php echo htmlspecialchars($product['title']); ?>">
                            <?php echo htmlspecialchars($product['title']); ?>
                        </h3>

                        <div class="space-y-3 mb-5">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-400 flex items-center gap-2"><img
                                        src="https://upload.wikimedia.org/wikipedia/commons/b/b4/Flag_of_Turkey.svg"
                                        class="w-4 h-3 object-cover rounded-sm"> Türkiye</span>
                                <span class="font-bold text-lg">
                                    <?php echo number_format($product['price_tr'], 2); ?> ₺
                                </span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-400 flex items-center gap-2"><i
                                        class="fa-solid fa-globe text-blue-400 w-4 text-center"></i> Yurt Dışı</span>
                                <span class="font-bold text-green-400 text-lg">
                                    <?php echo number_format($product['price_world'], 2); ?> ₺
                                </span>
                            </div>
                        </div>

                        <div class="bg-red-500/10 border border-red-500/20 rounded-lg p-3 text-center mb-4">
                            <div class="text-xs text-red-300 mb-1">Düzülen Kazık Miktarı</div>
                            <div class="text-xl font-black text-red-500">+
                                <?php echo number_format($diff, 2); ?> ₺
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo htmlspecialchars($product['link_tr']); ?>" target="_blank"
                                class="block text-center bg-gray-800 hover:bg-gray-700 text-xs py-2 rounded transition">
                                TR Fiyatı <i class="fa-solid fa-arrow-up-right-from-square ml-1"></i>
                            </a>
                            <a href="<?php echo htmlspecialchars($product['link_world']); ?>" target="_blank"
                                class="block text-center bg-gray-800 hover:bg-gray-700 text-xs py-2 rounded transition">
                                Dünya Fiyatı <i class="fa-solid fa-arrow-up-right-from-square ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-20 bg-surface rounded-xl border border-dashed border-gray-700">
            <i class="fa-solid fa-ghost text-6xl text-gray-600 mb-4"></i>
            <h3 class="text-xl font-bold text-gray-300">Henüz hiç kazık ifşa edilmemiş.</h3>
            <p class="text-gray-500 mt-2">İlk ifşayı sen yap ve tarihe geç!</p>
            <a href="add-product.php" class="inline-block mt-4 text-primary hover:underline">Hemen İfşa Et &rarr;</a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>