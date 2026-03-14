<?php
require_once __DIR__ . '/../lib/Auth.php';
Auth::checkAdmin();

$config = require __DIR__ . '/../config/config.php';

$toUpperExt = static function (string $ext): string {
    return strtoupper($ext);
};
$supportedImages = array_map($toUpperExt, $config['allowed']['image'] ?? []);
$supportedVideos = array_map($toUpperExt, $config['allowed']['video'] ?? []);
$maxSizeMb = (int) round(($config['max_size'] ?? 0) / 1024 / 1024);

$imageAccept = '.' . implode(',.', $config['allowed']['image'] ?? []);
$videoAccept = '.' . implode(',.', $config['allowed']['video'] ?? []);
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
    <style>
        .tab-content { display: none; }
        .tab-content.active { display: block; }
        .fade-in { animation: fadeIn 0.3s ease-in; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .hover-scale { transition: transform 0.2s; }
        .hover-scale:hover { transform: scale(1.02); }
    </style>
</head>
<body class="min-h-screen relative">
    <!-- Dark gradient background -->
    <div class="fixed inset-0 -z-10">
        <div class="absolute inset-0 bg-gradient-to-br from-slate-900 via-slate-900 to-slate-800"></div>
        <div class="absolute inset-0 bg-gradient-to-r from-black/60 via-black/30 to-transparent"></div>
        <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-primary/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-0 left-0 w-1/3 h-1/3 bg-primary/5 rounded-full blur-[100px]"></div>
    </div>

    <!-- Header -->
    <header class="bg-white/5 backdrop-blur-xl border-b border-white/10 sticky top-0 z-40">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <img src="../assets/logo.svg" alt="Speedy Laundry" class="h-8" />
                    <h1 class="text-xl font-bold text-white">CDN Console</h1>
                </div>
                <a href="logout.php" class="bg-red-500/80 hover:bg-red-500 px-4 py-2 rounded-xl text-sm font-medium transition-colors flex items-center gap-2 text-white">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto px-6 py-8">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/10 p-6 hover-scale">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/60 text-sm">Total Images</p>
                        <p class="text-2xl font-bold text-white" id="imageCount">-</p>
                    </div>
                    <div class="bg-primary/20 p-3 rounded-xl">
                        <i class="fas fa-image text-primary text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/10 p-6 hover-scale">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/60 text-sm">Total Videos</p>
                        <p class="text-2xl font-bold text-white" id="videoCount">-</p>
                    </div>
                    <div class="bg-primary/20 p-3 rounded-xl">
                        <i class="fas fa-video text-primary text-xl"></i>
                    </div>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/10 p-6 hover-scale">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-white/60 text-sm">Storage Used</p>
                        <p class="text-2xl font-bold text-white" id="storageUsed">-</p>
                    </div>
                    <div class="bg-primary/20 p-3 rounded-xl">
                        <i class="fas fa-hdd text-primary text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="bg-white/10 backdrop-blur-xl rounded-2xl border border-white/10 mb-6 overflow-hidden">
            <div class="border-b border-white/10">
                <nav class="flex space-x-8 px-6" aria-label="Tabs">
                    <button onclick="showTab('upload')" class="tab-btn py-4 px-1 border-b-2 border-primary font-medium text-sm text-primary" data-tab="upload">
                        <i class="fas fa-upload mr-2"></i>Upload Files
                    </button>
                    <button onclick="showTab('images')" class="tab-btn py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/60 hover:text-white/90 hover:border-white/30" data-tab="images">
                        <i class="fas fa-images mr-2"></i>Images
                    </button>
                    <button onclick="showTab('videos')" class="tab-btn py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/60 hover:text-white/90 hover:border-white/30" data-tab="videos">
                        <i class="fas fa-film mr-2"></i>Videos
                    </button>
                    <button onclick="showTab('api')" class="tab-btn py-4 px-1 border-b-2 border-transparent font-medium text-sm text-white/60 hover:text-white/90 hover:border-white/30" data-tab="api">
                        <i class="fas fa-code mr-2"></i>API Docs
                    </button>
                </nav>
            </div>

            <!-- Upload Tab -->
            <div id="upload" class="tab-content active p-6">
                <div class="max-w-2xl mx-auto">
                    <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                        <i class="fas fa-cloud-upload-alt mr-3 text-primary"></i>
                        Upload New File
                    </h2>
                    
                    <form id="uploadForm" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-2">File Type</label>
                            <div class="flex space-x-4">
                                <button type="button" id="imageTypeBtn" class="file-type-btn flex-1 flex items-center justify-center space-x-2 px-4 py-2 border border-primary rounded-xl text-primary bg-primary/10 font-medium hover:bg-primary/20 transition-colors" data-type="image">
                                    <i class="fas fa-image"></i>
                                    <span>Image</span>
                                </button>
                                <button type="button" id="videoTypeBtn" class="file-type-btn flex-1 flex items-center justify-center space-x-2 px-4 py-2 border border-white/20 rounded-xl text-white/70 hover:bg-white/5 transition-colors" data-type="video">
                                    <i class="fas fa-video"></i>
                                    <span>Video</span>
                                </button>
                                <input type="hidden" id="fileType" name="type" value="image">
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-white/80 mb-2">Choose File</label>
                            <div class="relative">
                                <input type="file" id="fileInput" name="file" required 
                                       accept="<?= htmlspecialchars($imageAccept) ?>"
                                       class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white placeholder-white/40 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary/20 file:text-primary hover:file:bg-primary/30 focus:ring-2 focus:ring-primary/50 focus:border-primary/30">
                            </div>
                            <p class="mt-2 text-sm text-white/50">
                                Supported: Images (<?= htmlspecialchars(implode(', ', $supportedImages)) ?>) |
                                Videos (<?= htmlspecialchars(implode(', ', $supportedVideos)) ?>) |
                                Max size: <?= $maxSizeMb ?>MB
                            </p>
                        </div>
                        
                        <button type="submit" class="w-full bg-primary text-white py-3 px-6 rounded-xl font-medium hover:bg-primary/90 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-upload"></i>
                            <span>Upload File</span>
                        </button>
                    </form>
                    
                    <div id="uploadResult" class="mt-6"></div>
                </div>
            </div>

            <!-- Images Tab -->
            <div id="images" class="tab-content p-6">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-images mr-3 text-primary"></i>
                    Image Gallery
                </h2>
                <div id="imagesList" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="col-span-full text-center py-12 text-white/50">
                        <i class="fas fa-spinner fa-spin text-4xl mb-4"></i>
                        <p>Loading images...</p>
                    </div>
                </div>
            </div>

            <!-- Videos Tab -->
            <div id="videos" class="tab-content p-6">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-film mr-3 text-primary"></i>
                    Video Library
                </h2>
                <div id="videosList" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="col-span-full text-center py-12 text-white/50">
                        <i class="fas fa-spinner fa-spin text-4xl mb-4"></i>
                        <p>Loading videos...</p>
                    </div>
                </div>
            </div>

            <!-- API Documentation Tab -->
            <div id="api" class="tab-content p-6">
                <h2 class="text-xl font-semibold text-white mb-6 flex items-center">
                    <i class="fas fa-code mr-3 text-primary"></i>
                    API Documentation
                </h2>
                
                <!-- Authentication -->
                <div class="bg-primary/10 border border-primary/20 rounded-xl p-6 mb-6">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <i class="fas fa-key mr-2 text-primary"></i>
                        Authentication
                    </h3>
                    <div class="bg-white/5 rounded-xl p-4 border border-white/10">
                        <p class="text-sm text-white/80 mb-2">All API requests must include this header:</p>
                        <code class="block bg-slate-900/80 text-primary p-3 rounded-lg text-sm font-mono">
                            Authorization: Bearer <?= htmlspecialchars($config['auth_token']) ?>
                        </code>
                        <button onclick="copyToClipboard(document.getElementById('authToken').value)" class="mt-3 bg-primary text-white px-4 py-2 rounded-lg text-sm hover:bg-primary/90 transition-colors">
                            <i class="fas fa-copy mr-2"></i>Copy Token
                        </button>
                        <input type="hidden" id="authToken" value="Bearer <?= htmlspecialchars($config['auth_token'], ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>

                <!-- API Endpoints -->
                <div class="space-y-6">
                    <!-- Upload Endpoint -->
                    <div class="bg-white/5 rounded-xl border border-white/10">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-white flex items-center">
                                    <span class="bg-primary/20 text-primary px-2 py-1 rounded text-xs font-medium mr-3">POST</span>
                                    Upload File
                                </h3>
                                <code class="text-sm bg-white/10 text-white/90 px-3 py-1 rounded-lg">/api/upload.php</code>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-medium text-white/80 mb-2">Request Body (multipart/form-data):</h4>
                                    <div class="bg-white/5 rounded-lg p-3 text-sm text-white/70">
                                        <div class="mb-2"><strong>file</strong>: File to upload</div>
                                        <div><strong>type</strong>: "image" or "video"</div>
                                    </div>
                                </div>
                                
                                <div>
                                    <h4 class="font-medium text-white/80 mb-2">Response:</h4>
                                    <pre class="bg-slate-900/80 text-primary p-3 rounded-lg text-sm overflow-x-auto"><code>{
  "success": true,
  "url": "http://localhost/files-storage/uploads/images/filename.jpg"
}</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- List Files Endpoint -->
                    <div class="bg-white/5 rounded-xl border border-white/10">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-white flex items-center">
                                    <span class="bg-primary/20 text-primary px-2 py-1 rounded text-xs font-medium mr-3">GET</span>
                                    List Files
                                </h3>
                                <code class="text-sm bg-white/10 text-white/90 px-3 py-1 rounded-lg">/api/list.php</code>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-medium text-white/80 mb-2">Query Parameters:</h4>
                                    <div class="bg-white/5 rounded-lg p-3 text-sm text-white/70">
                                        <div><strong>type</strong>: "image" or "video" (required)</div>
                                    </div>
                                </div>
                                
                                <div>
                                    <h4 class="font-medium text-white/80 mb-2">Response:</h4>
                                    <pre class="bg-slate-900/80 text-primary p-3 rounded-lg text-sm overflow-x-auto"><code>{
  "files": [
    {
      "name": "filename.jpg",
      "url": "http://localhost/files-storage/uploads/images/filename.jpg",
      "size": 1024000,
      "modified": 1641234567
    }
  ]
}</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Auth Check Endpoint -->
                    <div class="bg-white/5 rounded-xl border border-white/10">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-semibold text-white flex items-center">
                                    <span class="bg-primary/20 text-primary px-2 py-1 rounded text-xs font-medium mr-3">GET</span>
                                    Check Authentication
                                </h3>
                                <code class="text-sm bg-white/10 text-white/90 px-3 py-1 rounded-lg">/api/auth.php</code>
                            </div>
                            
                            <div class="space-y-4">
                                <div>
                                    <h4 class="font-medium text-white/80 mb-2">Response:</h4>
                                    <pre class="bg-slate-900/80 text-primary p-3 rounded-lg text-sm overflow-x-auto"><code>{
  "success": true,
  "message": "Authenticated"
}</code></pre>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Code Examples -->
                <div class="mt-8 bg-white/5 rounded-xl border border-white/10 p-6">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <i class="fas fa-laptop-code mr-2 text-primary"></i>
                        Code Examples
                    </h3>
                    
                    <!-- JavaScript Example -->
                    <div class="mb-6">
                        <h4 class="font-medium text-white/80 mb-2">JavaScript (Next.js/React):</h4>
                        <pre class="bg-slate-900/80 text-primary p-4 rounded-lg text-sm overflow-x-auto"><code>// Upload File
const formData = new FormData();
formData.append('file', fileInput.files[0]);
formData.append('type', 'image');

fetch('<?= $config['base_url'] ?>/api/upload.php', {
    method: 'POST',
    headers: {
        'Authorization': 'Bearer <?= $config['auth_token'] ?>'
    },
    body: formData
})
.then(response => response.json())
.then(data => {
    if (data.success) {
        console.log('File URL:', data.url);
    }
});

// List Files
fetch('<?= $config['base_url'] ?>/api/list.php?type=image', {
    headers: {
        'Authorization': 'Bearer <?= $config['auth_token'] ?>'
    }
})
.then(response => response.json())
.then(data => {
    console.log('Files:', data.files);
});</code></pre>
                    </div>

                    <!-- cURL Example -->
                    <div class="mb-6">
                        <h4 class="font-medium text-white/80 mb-2">cURL:</h4>
                        <pre class="bg-slate-900/80 text-primary p-4 rounded-lg text-sm overflow-x-auto"><code># Upload File
curl -X POST "<?= $config['base_url'] ?>/api/upload.php" \
  -H "Authorization: Bearer <?= $config['auth_token'] ?>" \
  -F "file=@/path/to/your/image.jpg" \
  -F "type=image"

# List Files
curl -X GET "<?= $config['base_url'] ?>/api/list.php?type=image" \
  -H "Authorization: Bearer <?= $config['auth_token'] ?>"</code></pre>
                    </div>

                    <!-- PHP Example -->
                    <div>
                        <h4 class="font-medium text-white/80 mb-2">PHP:</h4>
                        <pre class="bg-slate-900/80 text-primary p-4 rounded-lg text-sm overflow-x-auto"><code>// Upload File
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, '<?= $config['base_url'] ?>/api/upload.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
    'file' => new CURLFile('/path/to/image.jpg'),
    'type' => 'image'
]);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer <?= $config['auth_token'] ?>'
]);

$response = curl_exec($ch);
$data = json_decode($response, true);

if ($data['success']) {
    echo 'File URL: ' . $data['url'];
}</code></pre>
                    </div>
                </div>

                <!-- Error Handling -->
                <div class="mt-6 bg-red-500/10 border border-red-400/30 rounded-xl p-6">
                    <h3 class="text-lg font-semibold text-red-300 mb-4 flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Error Responses
                    </h3>
                    <div class="space-y-3">
                        <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                            <strong class="text-white/90">401 Unauthorized:</strong>
                            <pre class="bg-slate-900/80 text-red-300 p-2 rounded-lg text-sm mt-2"><code>{"error": "Unauthorized"}</code></pre>
                        </div>
                        <div class="bg-white/5 rounded-lg p-3 border border-white/10">
                            <strong class="text-white/90">400 Bad Request:</strong>
                            <pre class="bg-slate-900/80 text-red-300 p-2 rounded-lg text-sm mt-2"><code>{"error": "File missing"}</code></pre>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function showTab(tabName) {
            // Update tab buttons
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('border-primary', 'text-primary');
                btn.classList.add('border-transparent', 'text-white/60');
            });
            
            document.querySelector(`[data-tab="${tabName}"]`).classList.remove('border-transparent', 'text-white/60');
            document.querySelector(`[data-tab="${tabName}"]`).classList.add('border-primary', 'text-primary');
            
            // Update tab content
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.remove('active');
            });
            document.getElementById(tabName).classList.add('active', 'fade-in');
            
            // Load data if needed
            if (tabName === 'images') loadFiles('image');
            if (tabName === 'videos') loadFiles('video');
        }

        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB', 'GB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }

        function loadFiles(type) {
            const listId = type + 'sList';
            const container = document.getElementById(listId);
            
            container.innerHTML = `
                <div class="col-span-full text-center py-12 text-white/50">
                    <i class="fas fa-spinner fa-spin text-4xl mb-4"></i>
                    <p>Loading ${type}s...</p>
                </div>
            `;
            
            fetch('<?= $config['base_url'] ?>/api/list.php?type=' + type, {
                headers: {
                    'Authorization': 'Bearer <?= $config['auth_token'] ?>'
                }
            })
            .then(response => response.json())
            .then(data => {
                let html = '';
                if (data.files.length === 0) {
                    html = `
                        <div class="col-span-full text-center py-12 text-white/50">
                            <i class="fas fa-folder-open text-4xl mb-4"></i>
                            <p>No ${type}s found.</p>
                        </div>
                    `;
                } else {
                    data.files.forEach(file => {
                        const isImage = type === 'image';
                        const escUrl = file.url.replace(/'/g, "\\'");
                        html += `
                            <div class="bg-white/10 backdrop-blur-xl rounded-xl border border-white/10 overflow-hidden hover-scale">
                                ${isImage ? 
                                    `<img src="${file.url}" alt="${file.name}" class="w-full h-48 object-cover">` :
                                    `<div class="w-full h-48 bg-white/5 flex items-center justify-center">
                                        <i class="fas fa-video text-4xl text-white/30"></i>
                                    </div>`
                                }
                                <div class="p-4">
                                    <h3 class="font-medium text-white truncate mb-2">${file.name}</h3>
                                    <p class="text-sm text-white/50 mb-3">Size: ${formatFileSize(file.size)}</p>
                                    <div class="flex space-x-2">
                                        <a href="${file.url}" target="_blank" class="flex-1 bg-primary text-white text-center py-2 px-3 rounded-lg text-sm hover:bg-primary/90 transition-colors">
                                            <i class="fas fa-external-link-alt mr-1"></i> View
                                        </a>
                                        <button onclick="copyToClipboard('${escUrl}')" class="flex-1 bg-white/10 text-white py-2 px-3 rounded-lg text-sm hover:bg-white/20 transition-colors border border-white/10">
                                            <i class="fas fa-copy mr-1"></i> Copy URL
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                    });
                }
                container.innerHTML = html;
                updateStats();
            })
            .catch(error => {
                container.innerHTML = `
                    <div class="col-span-full text-center py-12 text-red-400">
                        <i class="fas fa-exclamation-triangle text-4xl mb-4"></i>
                        <p>Error loading ${type}s.</p>
                    </div>
                `;
            });
        }

        function copyToClipboard(text) {
            navigator.clipboard.writeText(text).then(() => {
                // Show success message
                const toast = document.createElement('div');
                toast.className = 'fixed bottom-4 right-4 bg-primary text-white px-4 py-2 rounded-xl shadow-lg z-50 fade-in';
                toast.innerHTML = '<i class="fas fa-check mr-2"></i>URL copied to clipboard!';
                document.body.appendChild(toast);
                setTimeout(() => toast.remove(), 3000);
            });
        }

        function updateStats() {
            // Update image count
            fetch('<?= $config['base_url'] ?>/api/list.php?type=image', {
                headers: { 'Authorization': 'Bearer <?= $config['auth_token'] ?>' }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('imageCount').textContent = data.files.length;
                
                // Calculate total image size
                const totalSize = data.files.reduce((sum, file) => sum + file.size, 0);
                document.getElementById('storageUsed').textContent = formatFileSize(totalSize);
            });

            // Update video count
            fetch('<?= $config['base_url'] ?>/api/list.php?type=video', {
                headers: { 'Authorization': 'Bearer <?= $config['auth_token'] ?>' }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('videoCount').textContent = data.files.length;
            });
        }

        // File Type Selection (Badges)
        const fileInput = document.getElementById('fileInput');
        const acceptsByType = {
            image: <?= json_encode($imageAccept) ?>,
            video: <?= json_encode($videoAccept) ?>,
        };

        document.querySelectorAll('.file-type-btn').forEach(button => {
            button.addEventListener('click', function() {
                document.querySelectorAll('.file-type-btn').forEach(btn => {
                    btn.classList.remove('border-primary', 'bg-primary/10', 'text-primary');
                    btn.classList.add('border-white/20', 'text-white/70', 'hover:bg-white/5');
                });
                this.classList.remove('border-white/20', 'text-white/70', 'hover:bg-white/5');
                this.classList.add('border-primary', 'bg-primary/10', 'text-primary');
                document.getElementById('fileType').value = this.dataset.type;
                fileInput.setAttribute('accept', acceptsByType[this.dataset.type] || '');
            });
        });

        // Initialize default selected file type
        document.getElementById('imageTypeBtn').click();

        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData();
            formData.append('file', document.getElementById('fileInput').files[0]);
            formData.append('type', document.getElementById('fileType').value);
            
            const resultDiv = document.getElementById('uploadResult');
            resultDiv.innerHTML = `
                <div class="bg-primary/20 border border-primary/30 text-primary px-4 py-3 rounded-xl flex items-center">
                    <i class="fas fa-spinner fa-spin mr-3"></i>
                    <span>Uploading file...</span>
                </div>
            `;
            
            fetch('<?= $config['base_url'] ?>/api/upload.php', {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer <?= $config['auth_token'] ?>'
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const escUrl = data.url.replace(/'/g, "\\'");
                    resultDiv.innerHTML = `
                        <div class="bg-primary/20 border border-primary/30 text-white px-4 py-3 rounded-xl">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-check-circle mr-3 text-primary"></i>
                                <span class="font-medium">Upload successful!</span>
                            </div>
                            <div class="mt-2">
                                <p class="text-sm text-white/80 mb-2">File URL:</p>
                                <div class="flex items-center space-x-2">
                                    <input type="text" value="${data.url.replace(/"/g, '&quot;')}" readonly class="flex-1 px-3 py-2 bg-white/5 border border-white/10 rounded-lg text-sm text-white">
                                    <button onclick="copyToClipboard('${escUrl}')" class="bg-primary text-white px-3 py-2 rounded-lg text-sm hover:bg-primary/90">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                    document.getElementById('fileInput').value = '';
                    updateStats();
                } else {
                    resultDiv.innerHTML = `
                        <div class="bg-red-500/20 border border-red-400/30 text-red-300 px-4 py-3 rounded-xl flex items-center">
                            <i class="fas fa-exclamation-triangle mr-3"></i>
                            <span>Error: ${(data.error || 'Unknown error').replace(/</g, '&lt;')}</span>
                        </div>
                    `;
                }
            })
            .catch(error => {
                resultDiv.innerHTML = `
                    <div class="bg-red-500/20 border border-red-400/30 text-red-300 px-4 py-3 rounded-xl flex items-center">
                        <i class="fas fa-exclamation-triangle mr-3"></i>
                        <span>Upload failed. Please try again.</span>
                    </div>
                `;
            });
        });

        // Initialize stats on page load
        updateStats();
    </script>

    <!-- Footer -->
    <footer class="py-6 px-4 border-t border-white/10 mt-8">
        <div class="container mx-auto text-center space-y-1">
            <p class="text-white/40 text-sm font-medium tracking-wider">CDN</p>
            <a href="https://ayushsolanki.site" target="_blank" rel="noopener noreferrer" class="inline-block text-white/50 text-xs hover:text-primary transition-colors">
                Made By Ayush Solanki
            </a>
        </div>
    </footer>
</body>
</html>
