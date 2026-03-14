<?php
session_start();
$config = require __DIR__ . '/../config/config.php';

$adminBasePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
$dashboardUrl = ($adminBasePath !== '' ? $adminBasePath : '.') . '/dashboard.php';

if (!empty($_SESSION['admin'])) {
    header('Location: ' . $dashboardUrl);
    exit;
}

if ($_POST) {
    if (
        $_POST['username'] === $config['admin']['username'] &&
        password_verify($_POST['password'], $config['admin']['password'])
    ) {
        $_SESSION['admin'] = true;
        header('Location: ' . $dashboardUrl);
        exit;
    }
    $error = "Invalid login";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CDN Console · Speedy Laundry</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0095da',
                        header: '#004787',
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen flex items-center justify-center relative overflow-hidden px-4">
    <!-- Dark background - Speedy Laundry vibe -->
    <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900 to-slate-800"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/70 via-black/40 to-transparent"></div>
        <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-primary/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-0 w-1/3 h-1/3 bg-primary/5 rounded-full blur-[100px]"></div>
    </div>

    <div class="w-full max-w-[400px] relative z-10">
        <!-- Glass badge -->
        <div class="flex justify-center mb-6">
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full border border-white/10">
                <i class="fas fa-lock text-primary"></i>
                <span class="text-white/90 text-sm font-medium">CDN Console</span>
            </div>
        </div>

        <!-- Logo -->
        <div class="text-center mb-8">
            <img src="../assets/logo.svg" alt="Speedy Laundry" class="h-12 mx-auto mb-4" />
            <h1 class="text-2xl font-bold text-white tracking-tight">
                Speedy<span class="text-primary">Laundry</span>
            </h1>
            <p class="text-white/60 text-sm mt-2">Sign in to CDN admin</p>
        </div>

        <!-- Glass form card -->
        <form method="post" class="bg-white/10 backdrop-blur-xl rounded-3xl border border-white/10 p-6 sm:p-8 shadow-2xl">
            <?php if (isset($error)): ?>
                <div class="mb-6 bg-red-500/20 border border-red-400/30 text-red-200 px-4 py-3 rounded-xl flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3 text-red-400"></i>
                    <span><?= htmlspecialchars($error) ?></span>
                </div>
            <?php endif; ?>

            <div class="space-y-5">
                <div>
                    <label for="username" class="block text-xs font-medium text-white/80 mb-2">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        required
                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/30 transition-all"
                        placeholder="Enter your username"
                        autocomplete="username"
                    >
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-white/80 mb-2">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:border-primary/30 transition-all"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-primary hover:bg-primary/90 text-white py-3 px-4 rounded-xl font-medium transition-all flex items-center justify-center gap-2 focus:outline-none focus:ring-2 focus:ring-primary/50 focus:ring-offset-2 focus:ring-offset-transparent"
                >
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Sign In</span>
                </button>
            </div>
        </form>

        <!-- Footer -->
        <footer class="mt-8 pt-6 border-t border-white/10 text-center space-y-1">
            <p class="text-white/40 text-xs tracking-wider">CDN</p>
            <a href="https://ayushsolanki.site" target="_blank" rel="noopener noreferrer" class="block text-white/50 text-xs hover:text-primary transition-colors">
                Made By Ayush Solanki
            </a>
        </footer>
    </div>
</body>
</html>
