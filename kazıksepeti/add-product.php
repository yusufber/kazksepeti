<?php include 'includes/header.php'; ?>

<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-surface border border-gray-800 rounded-2xl p-8 shadow-2xl">
        <h1 class="text-3xl font-bold mb-2">Ürün Gönder</h1>
        <p class="text-gray-400 mb-8">Fahiş fiyatlı bir ürün buldun mu? Aşağıdaki formu doldur, biz de ifşa edelim!</p>

        <div class="bg-orange-900/20 border border-orange-500/30 rounded-lg p-4 mb-8">
            <h4 class="text-orange-400 font-bold mb-2 flex items-center gap-2">
                <i class="fa-solid fa-triangle-exclamation"></i> Hangi Ürünleri Göndermeliyim?
            </h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-400">
                <ul class="list-disc list-inside space-y-1">
                    <li class="text-green-400 font-semibold">Özellikle şunları bekliyoruz:</li>
                    <li>Temu, AliExpress vs. sitelerden alınanlar</li>
                    <li>Türkiye'de bulunması zor ürünler</li>
                    <li>Gümrük düzenlemesiyle fiyatı artanlar</li>
                </ul>
                <ul class="list-disc list-inside space-y-1">
                    <li class="text-yellow-500 font-semibold">Düşük öncelikli:</li>
                    <li>iPhone, MacBook gibi standart fiyatlılar</li>
                    <li>Lüks marka fiyat farkları</li>
                </ul>
            </div>
        </div>

        <form action="process.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Ürün Adı *</label>
                <input type="text" name="title" required placeholder="örnek: Arduino Uno R3 veya Silikon Kılıf"
                    class="w-full bg-background border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-primary transition">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">🇹🇷 Türkiye Fiyatı (₺) *</label>
                    <input type="number" step="0.01" name="price_tr" required
                        class="w-full bg-background border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-primary transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">🌍 Yurt Dışı Fiyatı (₺) *</label>
                    <input type="number" step="0.01" name="price_world" required
                        class="w-full bg-background border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-primary transition">
                    <p class="text-xs text-gray-500 mt-1">Yurt dışı fiyatını TL'ye çevirerek girin.</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Türkiye Linki *</label>
                    <input type="url" name="link_tr" required placeholder="https://..."
                        class="w-full bg-background border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-primary transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Yurt Dışı Linki *</label>
                    <input type="url" name="link_world" required placeholder="https://..."
                        class="w-full bg-background border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-primary transition">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Kategori *</label>
                <select name="category" required
                    class="w-full bg-background border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-primary transition appearance-none">
                    <option value="" disabled selected>Kategori seçin...</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Giyim & Aksesuar">Giyim & Aksesuar</option>
                    <option value="Ev & Yaşam">Ev & Yaşam</option>
                    <option value="Hobi & Oyuncak">Hobi & Oyuncak</option>
                    <option value="Diğer">Diğer</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Ürün Görsel Linki</label>
                <input type="url" name="image_url" placeholder="https://..."
                    class="w-full bg-background border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-primary transition">
                <p class="text-xs text-gray-500 mt-1">Görsel yükleme sunucusu olmadığı için direkt resim linki giriniz
                    (Sağ tık -> Resim adresini kopyala).</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">Ek Not (opsiyonel)</label>
                <textarea name="note" rows="3" placeholder="Eklemek istediğiniz bir şey var mı?"
                    class="w-full bg-background border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-primary transition"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">E-posta (opsiyonel)</label>
                <input type="email" name="email" placeholder="ornek@email.com"
                    class="w-full bg-background border border-gray-700 rounded-lg px-4 py-3 text-white focus:outline-none focus:border-primary transition">
                <p class="text-xs text-gray-500 mt-1">Gönderiniz onaylandığında size haber verelim.</p>
            </div>

            <button type="submit"
                class="w-full bg-primary hover:bg-red-600 text-white font-bold py-4 rounded-lg shadow-lg hover:shadow-red-500/20 transition transform hover:-translate-y-1">
                Ürünü Gönder
            </button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>