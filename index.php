<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Speedy Laundry CDN</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
<body class="min-h-screen flex flex-col">
    <!-- Dark gradient background matching frontend -->
    <div class="absolute inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900 to-slate-800"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/30 to-transparent"></div>
        <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-primary/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-0 w-1/3 h-1/3 bg-primary/5 rounded-full blur-[100px]"></div>
    </div>

    <main class="flex-1 flex flex-col items-center justify-center px-4 py-16">
        <div class="max-w-lg w-full text-center">
            <!-- Logo -->
            <img src="assets/logo.svg" alt="Speedy Laundry" class="h-16 md:h-20 mx-auto mb-8" />

            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md px-4 py-2 rounded-full border border-white/10 mb-6">
                <span class="text-primary font-semibold">Media Storage</span>
            </div>

            <!-- Content -->
            <h1 class="text-2xl md:text-3xl font-bold text-white tracking-tight mb-4">
                Speedy <span class="text-primary">Laundry</span> CDN
            </h1>
            <p class="text-white/70 text-base md:text-lg mb-8">
                Fast, reliable content delivery for Speedy Laundry assets — images, media &amp; static files.
            </p>

            <!-- Glass info card -->
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/10 p-6 text-left">
                <h2 class="text-white font-semibold mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 bg-primary rounded-full"></span>
                    Content Delivery Network
                </h2>
                <p class="text-white/80 text-sm leading-relaxed">
                    This CDN serves optimized images and media for the Speedy Laundry website, ensuring fast load times and consistent branding across all platforms.
                </p>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="mt-auto py-6 px-4 border-t border-white/10">
        <div class="max-w-lg mx-auto text-center space-y-2">
            <p class="text-white/50 text-sm font-medium tracking-wider">CDN</p>
            <p class="text-white/40 text-xs">Speedy Laundry · Content Delivery Network</p>
            <a href="https://ayushsolanki.site" target="_blank" rel="noopener noreferrer" class="inline-block text-white/50 text-xs hover:text-primary transition-colors mt-3">
                Made By Ayush Solanki
            </a>
        </div>
    </footer>
</body>
</html>
