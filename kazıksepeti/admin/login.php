<?php
session_start();
require_once '../config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$username]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Hatalı kullanıcı adı veya şifre!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Girişi - KazıkSepeti</title>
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
</head>

<body class="bg-background text-white h-screen flex items-center justify-center">
    <div class="bg-surface p-8 rounded-xl border border-gray-800 shadow-2xl w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center text-primary">Admin Paneli</h2>
        <?php if (isset($error)): ?>
            <div class="bg-red-500/10 text-red-500 p-3 rounded mb-4 text-sm text-center font-bold">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-sm font-medium mb-1">Kullanıcı Adı</label>
                <input type="text" name="username" required
                    class="w-full bg-background border border-gray-700 rounded px-3 py-2 focus:outline-none focus:border-primary">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Şifre</label>
                <input type="password" name="password" required
                    class="w-full bg-background border border-gray-700 rounded px-3 py-2 focus:outline-none focus:border-primary">
            </div>
            <button type="submit"
                class="w-full bg-primary hover:bg-red-600 text-white font-bold py-2 rounded transition">Giriş
                Yap</button>
        </form>
        <div class="mt-4 text-center text-xs text-gray-500">
            Varsayılan: admin / password
        </div>
    </div>
</body>

</html>