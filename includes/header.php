<!DOCTYPE html>
<html lang="tr" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="KazıkSepeti ile Türkiye ve yurt dışı arasındaki fahiş fiyat farklarını keşfedin. İfşa edilen ürünleri inceleyin, hesaplı alışveriş yapın.">
    <meta name="keywords"
        content="kazık sepeti, fahiş fiyat, fiyat karşılaştırma, ucuz elektronik, türkiye pahalılık, ifşa, alışveriş rehberi">
    <meta name="author" content="KazıkSepeti">
    <meta name="robots" content="index, follow">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://kaziksepeti.com/">
    <meta property="og:title" content="KazıkSepeti - Fahiş Fiyatları İfşa Et">
    <meta property="og:description"
        content="Yurt dışı ve Türkiye arasındaki uçurum fiyat farklarını ortaya çıkarıyoruz.">
    <meta property="og:image" content="https://kaziksepeti.com/assets/banner.jpg">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="https://kaziksepeti.com/">
    <meta property="twitter:title" content="KazıkSepeti - Fahiş Fiyatları İfşa Et">
    <meta property="twitter:description"
        content="Yurt dışı ve Türkiye arasındaki uçurum fiyat farklarını ortaya çıkarıyoruz.">
    <meta property="twitter:image" content="https://kaziksepeti.com/assets/banner.jpg">

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebSite",
      "name": "Kazık Sepeti",
      "url": "https://kaziksepeti.com/",
      "potentialAction": {
        "@type": "SearchAction",
        "target": "https://kaziksepeti.com/search?q={search_term_string}",
        "query-input": "required name=search_term_string"
      }
    }
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        background: '#0B0E14',
                        surface: '#151921',
                        primary: '#EF4444',
                        secondary: '#3B82F6'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0B0E14;
            color: white;
        }
    </style>
</head>

<body class="bg-background text-white min-h-screen flex flex-col">
    <nav class="border-b border-gray-800 bg-surface/50 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center">
                    <a href="index.php" class="flex items-center gap-2">
                        <i class="fa-solid fa-cart-arrow-down text-primary text-2xl"></i>
                        <span class="font-bold text-xl tracking-tight">Kazık<span
                                class="text-primary">Sepeti</span></span>
                    </a>
                </div>
                <div class="flex items-center gap-4">
                    <div class="hidden md:flex items-center gap-6 text-sm text-gray-400">
                        <a href="index.php" class="hover:text-white transition">Ana Sayfa</a>
                        <a href="#" class="hover:text-white transition">Hakkında</a>
                    </div>
                    <a href="add-product.php"
                        class="bg-primary hover:bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium transition flex items-center gap-2">
                        <i class="fa-solid fa-plus"></i> Ürün Ekle
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <main class="flex-grow">