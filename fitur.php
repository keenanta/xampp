<?php
// Helper Functions
function getFolderSize($path)
{
    $totalSize = 0;
    try {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($files as $file) {
            if ($file->isFile()) {
                $totalSize += $file->getSize();
            }
        }
    } catch (Exception $e) {
        // Ignore unreadable system/restricted folders
    }
    return $totalSize;
}

function countPhpFiles($path)
{
    $phpCount = 0;
    try {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($path, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($files as $file) {
            if ($file->isFile() && strtolower(pathinfo($file->getFilename(), PATHINFO_EXTENSION)) === 'php') {
                $phpCount++;
            }
        }
    } catch (Exception $e) {
        // Ignore unreadable folders
    }
    return $phpCount;
}

function formatSize($size)
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    for ($i = 0; $size >= 1024 && $i < 4; $i++) {
        $size /= 1024;
    }
    return round($size, 2) . ' ' . $units[$i];
}

// Single-pass scan for htdocs directory
$htdocsPath = $_SERVER['DOCUMENT_ROOT'];
$dirExists = is_dir($htdocsPath);
$foldersData = [];
$totalFolders = 0;
$totalSize = 0;
$totalPhpFiles = 0;

if ($dirExists) {
    $items = scandir($htdocsPath);
    $rawFolders = [];
    foreach ($items as $item) {
        if ($item !== '.' && $item !== '..') {
            $itemPath = $htdocsPath . DIRECTORY_SEPARATOR . $item;
            if (is_dir($itemPath)) {
                $rawFolders[] = $item;
            }
        }
    }
    sort($rawFolders, SORT_NATURAL | SORT_FLAG_CASE);

    foreach ($rawFolders as $folder) {
        $folderPath = $htdocsPath . DIRECTORY_SEPARATOR . $folder;
        $fSize = getFolderSize($folderPath);
        $fPhp = countPhpFiles($folderPath);
        $subItems = @scandir($folderPath);
        $itemCount = $subItems ? max(0, count($subItems) - 2) : 0;
        $lastMod = @filemtime($folderPath) ?: time();

        $totalFolders++;
        $totalSize += $fSize;
        $totalPhpFiles += $fPhp;

        $foldersData[] = [
            'name' => $folder,
            'path' => $folderPath,
            'size' => $fSize,
            'sizeFormatted' => formatSize($fSize),
            'phpCount' => $fPhp,
            'itemCount' => $itemCount,
            'modified' => date('Y-m-d H:i', $lastMod),
            'timestamp' => $lastMod,
            'url' => '/' . rawurlencode($folder) . '/'
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>XAMPP - Folder Explorer</title>
    <link href="/dashboard/images/favicon.png" rel="icon" type="image/png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    },
                    colors: {
                        xampp: {
                            50: '#fff7ed',
                            100: '#ffedd5',
                            500: '#fb7a24',
                            600: '#ea580c',
                            700: '#c2410c',
                        }
                    }
                }
            }
        }
    </script>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body class="bg-slate-50 text-slate-800 dark:bg-slate-950 dark:text-slate-200 min-h-screen flex flex-col font-sans antialiased transition-colors duration-200">

    <!-- Top Navigation -->
    <header class="sticky top-0 z-40 bg-white/85 dark:bg-slate-900/85 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand -->
                <div class="flex items-center gap-3">
                    <a href="/dashboard/" class="flex items-center gap-2.5 group">
                        <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-xampp-500 to-amber-600 flex items-center justify-center text-white shadow-sm group-hover:shadow transition">
                            <i class="fas fa-server text-sm"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-base tracking-tight text-slate-900 dark:text-white leading-none">Apache Friends</span>
                            <span class="text-[11px] font-mono text-xampp-600 dark:text-xampp-500 font-medium mt-0.5">XAMPP Explorer</span>
                        </div>
                    </a>
                </div>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-1">
                    <a href="/dashboard/" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Dashboard</a>
                    <a href="fitur.php" class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-xampp-50 dark:bg-xampp-500/10 text-xampp-600 dark:text-xampp-500">Folder Explorer</a>
                    <a href="/dashboard/howto.html" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">HOW-TO Guides</a>
                    <a href="/phpmyadmin/" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition flex items-center gap-1.5">
                        phpMyAdmin <i class="fas fa-database text-[11px] opacity-60"></i>
                    </a>
                    <a href="/dashboard/faq.html" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">FAQs</a>
                </nav>

                <!-- Actions -->
                <div class="flex items-center gap-2">
                    <!-- Auto-Refresh Toggle -->
                    <button id="refreshToggle" onclick="toggleAutoRefresh()" title="Toggle 30s Auto-Refresh" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:border-xampp-500 transition">
                        <span id="refreshDot" class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span id="refreshLabel">Auto 30s</span>
                    </button>

                    <!-- Manual Reload -->
                    <button onclick="window.location.reload()" title="Refresh Now" class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <i class="fas fa-rotate-right text-sm"></i>
                    </button>

                    <!-- Theme Toggle -->
                    <button onclick="toggleTheme()" title="Toggle Dark/Light Mode" class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                        <i class="fas fa-sun hidden dark:inline text-amber-400"></i>
                        <i class="fas fa-moon inline dark:hidden text-slate-600"></i>
                    </button>

                    <!-- Mobile Menu Button -->
                    <button onclick="document.getElementById('mobileMenu').classList.toggle('hidden')" class="md:hidden p-2 rounded-lg text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Nav -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 px-4 py-3 space-y-1">
            <a href="/dashboard/" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">Dashboard</a>
            <a href="fitur.php" class="block px-3 py-2 rounded-lg text-sm font-semibold bg-xampp-50 dark:bg-xampp-500/10 text-xampp-600 dark:text-xampp-500">Folder Explorer</a>
            <a href="/dashboard/howto.html" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">HOW-TO Guides</a>
            <a href="/phpmyadmin/" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">phpMyAdmin</a>
            <a href="/dashboard/faq.html" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">FAQs</a>
        </div>
    </header>

    <!-- Hero Banner -->
    <section class="relative overflow-hidden bg-slate-900 dark:bg-slate-900/60 border-b border-slate-800">
        <div class="absolute inset-0 bg-[radial-gradient(#fb7a24_1px,transparent_1px)] [background-size:20px_20px] opacity-10"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 relative">
            <!-- Breadcrumb -->
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-mono text-slate-400 mb-4">
                <a href="/dashboard/" class="hover:text-xampp-500 transition flex items-center gap-1.5">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <span>/</span>
                <span class="text-slate-200">Folder Explorer</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-xampp-500/10 border border-xampp-500/20 text-xampp-500 text-xs font-mono mb-3">
                        <i class="fas fa-folder-tree"></i>
                        <span><?php echo htmlspecialchars($htdocsPath); ?></span>
                    </div>
                    <h1 class="text-2xl sm:text-4xl font-bold text-white tracking-tight">
                        Local Projects &amp; <span class="text-xampp-500">Folder Explorer</span>
                    </h1>
                    <p class="mt-2 text-slate-400 text-sm sm:text-base max-w-2xl">
                        Browse, inspect, and launch local web applications stored inside your <code class="text-slate-200 bg-slate-800 px-1.5 py-0.5 rounded font-mono text-xs">htdocs</code> root directory.
                    </p>
                </div>

                <!-- Search Input -->
                <div class="w-full lg:w-80">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                        <input type="text" id="folderSearch" placeholder="Filter folders..." autocomplete="off"
                            class="w-full pl-10 pr-10 py-2.5 rounded-xl bg-slate-800/90 border border-slate-700 text-white placeholder-slate-400 text-sm focus:outline-none focus:border-xampp-500 focus:ring-1 focus:ring-xampp-500 transition">
                        <kbd class="absolute right-3 top-1/2 -translate-y-1/2 px-1.5 py-0.5 text-[10px] font-mono text-slate-400 bg-slate-700/80 rounded border border-slate-600">/</kbd>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Stats Overview -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div class="bg-white dark:bg-slate-900 rounded-xl p-5 border border-slate-200 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Folders</span>
                    <div class="w-8 h-8 rounded-lg bg-xampp-50 dark:bg-xampp-500/10 text-xampp-600 dark:text-xampp-500 flex items-center justify-center">
                        <i class="fas fa-folder text-sm"></i>
                    </div>
                </div>
                <div class="mt-3 text-2xl sm:text-3xl font-bold font-mono text-slate-900 dark:text-white">
                    <?php echo $totalFolders; ?>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-xl p-5 border border-slate-200 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Total Size</span>
                    <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                        <i class="fas fa-hard-drive text-sm"></i>
                    </div>
                </div>
                <div class="mt-3 text-2xl sm:text-3xl font-bold font-mono text-slate-900 dark:text-white">
                    <?php echo formatSize($totalSize); ?>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-xl p-5 border border-slate-200 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">PHP Files</span>
                    <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                        <i class="fab fa-php text-base"></i>
                    </div>
                </div>
                <div class="mt-3 text-2xl sm:text-3xl font-bold font-mono text-slate-900 dark:text-white">
                    <?php echo number_format($totalPhpFiles); ?>
                </div>
            </div>

            <div class="bg-white dark:bg-slate-900 rounded-xl p-5 border border-slate-200 dark:border-slate-800 shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Last Scanned</span>
                    <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                        <i class="fas fa-clock text-sm"></i>
                    </div>
                </div>
                <div class="mt-3 text-xl sm:text-2xl font-bold font-mono text-slate-900 dark:text-white">
                    <?php echo date('Y-m-d'); ?>
                </div>
            </div>
        </div>

        <!-- Toolbar: Sort & View Switcher -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
            <div class="flex items-center gap-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                    <i class="fas fa-folder-open text-xampp-500"></i>
                    Directories in <span class="font-mono text-sm px-2 py-0.5 rounded bg-slate-200/70 dark:bg-slate-800 text-slate-700 dark:text-slate-300">htdocs</span>
                </h2>
                <span id="visibleCount" class="text-xs font-mono px-2 py-0.5 rounded-full bg-xampp-100 dark:bg-xampp-500/20 text-xampp-700 dark:text-xampp-400 font-semibold">
                    <?php echo $totalFolders; ?>
                </span>
            </div>

            <div class="flex items-center gap-2">
                <!-- Sort Dropdown -->
                <select id="sortSelect" onchange="sortFolders()" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-slate-700 dark:text-slate-300 focus:outline-none focus:border-xampp-500">
                    <option value="name-asc">Name (A → Z)</option>
                    <option value="name-desc">Name (Z → A)</option>
                    <option value="size-desc">Size (Largest)</option>
                    <option value="php-desc">PHP Files (Most)</option>
                    <option value="recent">Recently Modified</option>
                </select>

                <!-- View Toggle -->
                <div class="inline-flex rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-0.5">
                    <button id="btnGridView" onclick="setView('grid')" title="Grid View" class="px-2.5 py-1 rounded-md text-xs font-medium bg-xampp-500 text-white transition">
                        <i class="fas fa-grid-2"></i><i class="fas fa-th-large"></i>
                    </button>
                    <button id="btnListView" onclick="setView('list')" title="List View" class="px-2.5 py-1 rounded-md text-xs font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Folders Container -->
        <?php if (!$dirExists): ?>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-red-50 dark:bg-red-500/10 text-red-500 flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fas fa-triangle-exclamation"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">Directory Not Found</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">The <code class="font-mono">htdocs</code> directory could not be accessed.</p>
            </div>
        <?php elseif (count($foldersData) === 0): ?>
            <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 flex items-center justify-center mx-auto mb-4 text-2xl">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h3 class="text-lg font-bold text-slate-900 dark:text-white">No Folders Found</h3>
                <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">There are no project folders in the <code class="font-mono">htdocs</code> directory yet.</p>
            </div>
        <?php else: ?>
            <div id="foldersContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($foldersData as $folder): ?>
                    <div class="folder-card group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-xampp-500/60 dark:hover:border-xampp-500/50 p-5 shadow-sm hover:shadow-md transition-all duration-200 flex flex-col justify-between"
                        data-name="<?php echo htmlspecialchars(strtolower($folder['name'])); ?>"
                        data-size="<?php echo $folder['size']; ?>"
                        data-php="<?php echo $folder['phpCount']; ?>"
                        data-time="<?php echo $folder['timestamp']; ?>">

                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3.5 min-w-0">
                                <div class="w-11 h-11 rounded-xl bg-amber-50 dark:bg-amber-500/10 text-amber-500 flex items-center justify-center shrink-0 group-hover:scale-105 transition-transform">
                                    <i class="fas fa-folder text-xl"></i>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-slate-900 dark:text-white truncate text-base group-hover:text-xampp-600 dark:group-hover:text-xampp-500 transition">
                                        <?php echo htmlspecialchars($folder['name']); ?>
                                    </h3>
                                    <p class="text-xs font-mono text-slate-400 truncate mt-0.5" title="<?php echo htmlspecialchars($folder['path']); ?>">
                                        /<?php echo htmlspecialchars($folder['name']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Metadata Pills -->
                        <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-slate-100 dark:border-slate-800/80 text-xs text-slate-500 dark:text-slate-400 font-mono">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800">
                                <i class="fas fa-layer-group text-[10px] text-slate-400"></i>
                                <?php echo $folder['itemCount']; ?> items
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800">
                                <i class="fas fa-weight-hanging text-[10px] text-slate-400"></i>
                                <?php echo $folder['sizeFormatted']; ?>
                            </span>
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">
                                <i class="fab fa-php text-xs"></i>
                                <?php echo $folder['phpCount']; ?>
                            </span>
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center gap-2 mt-4">
                            <a href="<?php echo htmlspecialchars($folder['url']); ?>" target="_blank"
                                class="flex-1 inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-lg bg-xampp-500 hover:bg-xampp-600 text-white text-xs font-semibold shadow-sm transition">
                                <span>Open Project</span>
                                <i class="fas fa-arrow-up-right-from-square text-[11px]"></i>
                            </a>
                            <button type="button"
                                onclick='showFolderInfo(<?php echo json_encode($folder, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>)'
                                class="px-3 py-2 rounded-lg border border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-800 text-slate-600 dark:text-slate-300 text-xs font-medium transition"
                                title="Folder Details">
                                <i class="fas fa-circle-info"></i>
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Empty Search Result -->
            <div id="noSearchResults" class="hidden bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-12 text-center">
                <i class="fas fa-magnifying-glass text-3xl text-slate-300 dark:text-slate-700 mb-3"></i>
                <h3 class="text-base font-bold text-slate-900 dark:text-white">No matching folders</h3>
                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Try adjusting your search query.</p>
            </div>
        <?php endif; ?>
    </main>

    <!-- Folder Info Modal -->
    <div id="folderInfoModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl max-w-md w-full shadow-2xl overflow-hidden animate-fade-in">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-xampp-50 dark:bg-xampp-500/10 text-xampp-500 flex items-center justify-center">
                        <i class="fas fa-folder-open text-sm"></i>
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white text-base">Folder Information</h3>
                </div>
                <button onclick="closeFolderModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 p-1">
                    <i class="fas fa-xmark text-lg"></i>
                </button>
            </div>

            <div id="folderInfoContent" class="p-6 space-y-3 text-sm">
                <!-- Populated dynamically -->
            </div>

            <div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-2">
                <button onclick="closeFolderModal()" class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-600 dark:text-slate-300 hover:bg-slate-200/70 dark:hover:bg-slate-700 transition">
                    Close
                </button>
                <a id="modalOpenBtn" href="#" target="_blank" class="px-4 py-2 rounded-lg text-xs font-semibold bg-xampp-500 hover:bg-xampp-600 text-white transition inline-flex items-center gap-1.5">
                    Open in Browser <i class="fas fa-external-link-alt text-[10px]"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 dark:text-slate-400">
            <div class="flex items-center gap-2">
                <span class="font-semibold text-slate-700 dark:text-slate-300">XAMPP Folder Explorer</span>
                <span>&bull;</span>
                <span>KVLAR TEAM Design &copy; <?= date('Y') ?></span>
            </div>
            <div class="flex items-center gap-5">
                <a href="/dashboard/" class="hover:text-xampp-500 transition">Dashboard</a>
                <a href="/dashboard/howto.html" class="hover:text-xampp-500 transition">HOW-TO Guides</a>
                <a href="/phpmyadmin/" class="hover:text-xampp-500 transition">phpMyAdmin</a>
                <a href="/dashboard/faq.html" class="hover:text-xampp-500 transition">FAQs</a>
            </div>
        </div>
    </footer>

    <script>
        // Theme Toggle
        function toggleTheme() {
            const html = document.documentElement;
            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                html.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        }

        // Search Filter + '/' Shortcut
        const searchInput = document.getElementById('folderSearch');
        const cards = Array.from(document.querySelectorAll('.folder-card'));
        const visibleCountEl = document.getElementById('visibleCount');
        const noResultsEl = document.getElementById('noSearchResults');
        const containerEl = document.getElementById('foldersContainer');

        document.addEventListener('keydown', (e) => {
            if (e.key === '/' && document.activeElement !== searchInput) {
                e.preventDefault();
                searchInput?.focus();
            } else if (e.key === 'Escape') {
                closeFolderModal();
            }
        });

        searchInput?.addEventListener('input', (e) => {
            const q = e.target.value.toLowerCase().trim();
            let count = 0;

            cards.forEach(card => {
                const name = card.dataset.name;
                const match = name.includes(q);
                card.classList.toggle('hidden', !match);
                if (match) count++;
            });

            if (visibleCountEl) visibleCountEl.textContent = count;
            if (noResultsEl && containerEl) {
                noResultsEl.classList.toggle('hidden', count > 0);
                containerEl.classList.toggle('hidden', count === 0);
            }
        });

        // Sort Folders
        function sortFolders() {
            if (!containerEl) return;
            const mode = document.getElementById('sortSelect').value;
            const sorted = [...cards].sort((a, b) => {
                if (mode === 'name-asc') return a.dataset.name.localeCompare(b.dataset.name);
                if (mode === 'name-desc') return b.dataset.name.localeCompare(a.dataset.name);
                if (mode === 'size-desc') return Number(b.dataset.size) - Number(a.dataset.size);
                if (mode === 'php-desc') return Number(b.dataset.php) - Number(a.dataset.php);
                if (mode === 'recent') return Number(b.dataset.time) - Number(a.dataset.time);
                return 0;
            });
            sorted.forEach(card => containerEl.appendChild(card));
        }

        // Grid / List View Switcher
        function setView(view) {
            if (!containerEl) return;
            const btnGrid = document.getElementById('btnGridView');
            const btnList = document.getElementById('btnListView');

            if (view === 'grid') {
                containerEl.className = 'grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4';
                btnGrid.className = 'px-2.5 py-1 rounded-md text-xs font-medium bg-xampp-500 text-white transition';
                btnList.className = 'px-2.5 py-1 rounded-md text-xs font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition';
            } else {
                containerEl.className = 'grid grid-cols-1 gap-3';
                btnList.className = 'px-2.5 py-1 rounded-md text-xs font-medium bg-xampp-500 text-white transition';
                btnGrid.className = 'px-2.5 py-1 rounded-md text-xs font-medium text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white transition';
            }
        }

        // Modal Info
        function showFolderInfo(data) {
            const modal = document.getElementById('folderInfoModal');
            const content = document.getElementById('folderInfoContent');
            const openBtn = document.getElementById('modalOpenBtn');

            const fullUrl = `${window.location.origin}${data.url}`;
            openBtn.href = data.url;

            content.innerHTML = `
                <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-100 dark:border-slate-800 space-y-2.5">
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500 dark:text-slate-400 text-xs">Folder Name</span>
                        <span class="font-semibold text-slate-900 dark:text-white font-mono text-xs">${data.name}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500 dark:text-slate-400 text-xs">Local URL</span>
                        <a href="${data.url}" target="_blank" class="text-xampp-600 dark:text-xampp-500 hover:underline font-mono text-xs truncate">${fullUrl}</a>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500 dark:text-slate-400 text-xs">Contents</span>
                        <span class="font-mono text-xs text-slate-700 dark:text-slate-300">${data.itemCount} items (${data.phpCount} PHP files)</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500 dark:text-slate-400 text-xs">Total Size</span>
                        <span class="font-mono text-xs text-slate-700 dark:text-slate-300">${data.sizeFormatted}</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span class="text-slate-500 dark:text-slate-400 text-xs">Last Modified</span>
                        <span class="font-mono text-xs text-slate-700 dark:text-slate-300">${data.modified}</span>
                    </div>
                </div>
                <div>
                    <span class="text-slate-500 dark:text-slate-400 text-xs block mb-1">System Path</span>
                    <div class="flex items-center gap-2 p-2.5 rounded-lg bg-slate-100 dark:bg-slate-950 border border-slate-200 dark:border-slate-800 font-mono text-xs text-slate-700 dark:text-slate-300 break-all">
                        <span class="flex-1">${data.path}</span>
                    </div>
                </div>
            `;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeFolderModal() {
            const modal = document.getElementById('folderInfoModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('folderInfoModal')?.addEventListener('click', (e) => {
            if (e.target.id === 'folderInfoModal') closeFolderModal();
        });

        // Auto-refresh (30s) with pause/resume control
        let autoRefreshEnabled = localStorage.getItem('autoRefresh') !== 'false';
        let refreshTimer = null;

        function applyAutoRefreshState() {
            const dot = document.getElementById('refreshDot');
            const label = document.getElementById('refreshLabel');
            clearInterval(refreshTimer);

            if (autoRefreshEnabled) {
                dot?.classList.replace('bg-slate-400', 'bg-emerald-500');
                dot?.classList.add('animate-pulse');
                if (label) label.textContent = 'Auto 30s';
                refreshTimer = setInterval(() => window.location.reload(), 30000);
            } else {
                dot?.classList.replace('bg-emerald-500', 'bg-slate-400');
                dot?.classList.remove('animate-pulse');
                if (label) label.textContent = 'Paused';
            }
        }

        function toggleAutoRefresh() {
            autoRefreshEnabled = !autoRefreshEnabled;
            localStorage.setItem('autoRefresh', autoRefreshEnabled);
            applyAutoRefreshState();
        }

        applyAutoRefreshState();
    </script>
</body>

</html>