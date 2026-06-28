<?php
require_once 'auth.php';
require_once '../config.php';

// Bekleyen ürünler
$pending_stmt = $pdo->query("SELECT * FROM products WHERE status = 'pending' ORDER BY created_at DESC");
$pending_products = $pending_stmt->fetchAll();

// Onaylanan ürünler
$approved_stmt = $pdo->query("SELECT * FROM products WHERE status = 'approved' ORDER BY created_at DESC LIMIT 20");
$approved_products = $approved_stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="tr" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - KazıkSepeti</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        background: '#0B0E14',
                        surface: '#151921',
                        primary: '#EF4444'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="bg-background text-white min-h-screen">
    <nav class="bg-surface border-b border-gray-800 px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold text-primary">KazıkSepeti Admin</h1>
        <div class="flex items-center gap-4">
            <a href="../index.php" target="_blank" class="text-gray-400 hover:text-white text-sm">Siteyi Görüntüle <i
                    class="fa-solid fa-external-link-alt ml-1"></i></a>
            <a href="logout.php"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm transition">Çıkış Yap</a>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto p-6">

        <!-- Pending Products -->
        <div class="mb-12">
            <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                <i class="fa-solid fa-hourglass-half text-yellow-500"></i> Bekleyen Onaylar (
                <?php echo count($pending_products); ?>)
            </h2>

            <?php if (count($pending_products) > 0): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($pending_products as $product):
                        $diff = $product['price_tr'] - $product['price_world'];
                        $percentage = ($product['price_world'] > 0) ? round(($diff / $product['price_world']) * 100) : 0;
                        ?>
                        <div class="bg-surface border border-yellow-500/30 rounded-lg p-5 relative shadow-lg">
                            <div class="absolute top-0 right-0 bg-yellow-500 text-black text-xs font-bold px-2 py-1 rounded-bl">
                                BEKLİYOR</div>

                            <div class="flex gap-4 mb-4">
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>"
                                    class="w-20 h-20 object-cover rounded bg-white">
                                <div>
                                    <h3 class="font-bold line-clamp-2">
                                        <?php echo htmlspecialchars($product['title']); ?>
                                    </h3>
                                    <div class="text-xs text-gray-400 mt-1">
                                        <?php echo htmlspecialchars($product['category']); ?>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">
                                        <?php echo $product['email'] ? $product['email'] : 'Anonim'; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-2 text-sm mb-4 bg-background p-2 rounded">
                                <div>TR: <span class="text-red-400 font-bold">
                                        <?php echo number_format($product['price_tr'], 2); ?> ₺
                                    </span></div>
                                <div>Dünya: <span class="text-green-400 font-bold">
                                        <?php echo number_format($product['price_world'], 2); ?> ₺
                                    </span></div>
                                <div class="col-span-2 text-center border-t border-gray-700 pt-1 mt-1">
                                    Fark: <span class="text-yellow-400 font-bold">%
                                        <?php echo $percentage; ?>
                                    </span>
                                </div>
                            </div>

                            <div class="space-y-2 text-xs mb-4">
                                <a href="<?php echo htmlspecialchars($product['link_tr']); ?>" target="_blank"
                                    class="block truncate text-blue-400 hover:underline">TR Linki</a>
                                <a href="<?php echo htmlspecialchars($product['link_world']); ?>" target="_blank"
                                    class="block truncate text-blue-400 hover:underline">Yurt Dışı Linki</a>
                            </div>

                            <div class="text-sm bg-gray-800 p-2 rounded mb-4 italic text-gray-400">
                                "
                                <?php echo htmlspecialchars($product['note'] ? $product['note'] : 'Not yok.'); ?>"
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <a href="actions.php?action=delete&id=<?php echo $product['id']; ?>"
                                    onclick="return confirm('Silmek istediğine emin misin?')"
                                    class="bg-red-900/50 hover:bg-red-900 text-red-200 py-2 rounded text-center transition">Sil</a>
                                <a href="actions.php?action=approve&id=<?php echo $product['id']; ?>"
                                    class="bg-green-600 hover:bg-green-700 text-white py-2 rounded text-center transition font-bold">Onayla</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-surface p-8 rounded text-center text-gray-500">
                    Bekleyen ürün bulunmuyor.
                </div>
            <?php endif; ?>
        </div>

        <!-- Approved Products (Simple List) -->
        <div>
            <h2 class="text-2xl font-bold mb-4 flex items-center gap-2">
                <i class="fa-solid fa-check-circle text-green-500"></i> Son Onaylananlar
            </h2>
            <div class="bg-surface rounded-lg overflow-hidden border border-gray-800">
                <table class="w-full text-left text-sm text-gray-400">
                    <thead class="bg-gray-800 text-gray-200">
                        <tr>
                            <th class="p-3">ID</th>
                            <th class="p-3">Ürün</th>
                            <th class="p-3">Fiyat (TR)</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">İşlem</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        <?php foreach ($approved_products as $product): ?>
                            <tr class="hover:bg-gray-800/50">
                                <td class="p-3 text-gray-500">#
                                    <?php echo $product['id']; ?>
                                </td>
                                <td class="p-3 font-medium text-white">
                                    <?php echo htmlspecialchars($product['title']); ?>
                                </td>
                                <td class="p-3">
                                    <?php echo number_format($product['price_tr'], 2); ?> ₺
                                </td>
                                <td class="p-3">
                                    <?php echo htmlspecialchars($product['category']); ?>
                                </td>
                                <td class="p-3">
                                    <a href="actions.php?action=delete&id=<?php echo $product['id']; ?>"
                                        onclick="return confirm('Bu yayındaki ürünü silmek istediğine emin misin?')"
                                        class="text-red-400 hover:text-red-300">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</body>

</html>