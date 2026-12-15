<!doctype html>
<html lang="en" class="scroll-smooth">

<head>
  <meta charset="utf-8">
  <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Welcome to XAMPP</title>
  <meta name="description" content="XAMPP is an easy to install Apache distribution containing MariaDB, PHP and Perl." />
  <meta name="keywords" content="xampp, apache, php, perl, mariadb, open source distribution" />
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
        <a href="/dashboard/" class="flex items-center gap-2.5 group">
          <div class="w-9 h-9 rounded-lg bg-gradient-to-br from-xampp-500 to-amber-600 flex items-center justify-center text-white shadow-sm group-hover:shadow transition">
            <img src="/dashboard/images/xampp-logo.svg" alt="XAMPP" class="w-5 h-5 brightness-0 invert">
          </div>
          <div class="flex flex-col">
            <span class="font-bold text-base tracking-tight text-slate-900 dark:text-white leading-none">Apache Friends</span>
            <span class="text-[11px] font-mono text-xampp-600 dark:text-xampp-500 font-medium mt-0.5">XAMPP Dashboard</span>
          </div>
        </a>

        <!-- Desktop Nav -->
        <nav class="hidden md:flex items-center gap-1">
          <a href="/dashboard/" class="px-3.5 py-2 rounded-lg text-sm font-semibold bg-xampp-50 dark:bg-xampp-500/10 text-xampp-600 dark:text-xampp-500">Dashboard</a>
          <a href="fitur.php" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Folder Explorer</a>
          <a href="/dashboard/howto.html" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">HOW-TO Guides</a>
          <a href="/dashboard/phpinfo.php" target="_blank" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition flex items-center gap-1.5">
            PHPInfo <i class="fas fa-arrow-up-right-from-square text-[10px] opacity-60"></i>
          </a>
          <a href="/phpmyadmin/" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition flex items-center gap-1.5">
            phpMyAdmin <i class="fas fa-database text-[11px] opacity-60"></i>
          </a>
          <a href="/dashboard/faq.html" class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">FAQs</a>
        </nav>

        <!-- Actions -->
        <div class="flex items-center gap-2">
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
      <a href="/dashboard/" class="block px-3 py-2 rounded-lg text-sm font-semibold bg-xampp-50 dark:bg-xampp-500/10 text-xampp-600 dark:text-xampp-500">Dashboard</a>
      <a href="fitur.php" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">Folder Explorer</a>
      <a href="/dashboard/howto.html" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">HOW-TO Guides</a>
      <a href="/dashboard/phpinfo.php" target="_blank" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">PHPInfo</a>
      <a href="/phpmyadmin/" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">phpMyAdmin</a>
      <a href="/dashboard/faq.html" class="block px-3 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">FAQs</a>
    </div>
  </header>

  <!-- Hero Section -->
  <section class="relative overflow-hidden bg-slate-900 dark:bg-slate-900/60 border-b border-slate-800">
    <div class="absolute inset-0 bg-[radial-gradient(#fb7a24_1px,transparent_1px)] [background-size:20px_20px] opacity-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 relative">
      <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8">
        <div class="max-w-2xl">
          <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-xampp-500/10 border border-xampp-500/20 text-xampp-500 text-xs font-mono mb-4">
            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
            <span>Version 8.2.12 &bull; Local Environment Ready</span>
          </div>

          <div class="flex items-center gap-4">
            <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-2xl bg-gradient-to-br from-xampp-500 to-amber-600 p-3 flex items-center justify-center shadow-lg shadow-xampp-500/20 shrink-0">
              <img src="/dashboard/images/xampp-logo.svg" alt="XAMPP Logo" class="w-full h-full brightness-0 invert">
            </div>
            <div>
              <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-tight">
                XAMPP <span class="text-xampp-500">for Windows</span>
              </h1>
              <p class="text-slate-300 font-mono text-xs sm:text-sm mt-1">
                Apache + MariaDB + PHP + Perl
              </p>
            </div>
          </div>

          <p class="mt-5 text-slate-400 text-sm sm:text-base leading-relaxed">
            You have successfully installed XAMPP on this system! Start building and testing local web applications with Apache, MariaDB, PHP, and Perl. Check the <a href="/dashboard/faq.html" class="text-xampp-500 hover:underline font-medium">FAQs</a> or <a href="/dashboard/howto.html" class="text-xampp-500 hover:underline font-medium">HOW-TO Guides</a> to get started.
          </p>

          <!-- Primary CTA Buttons -->
          <div class="mt-6 flex flex-wrap items-center gap-3">
            <a href="fitur.php" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-xampp-500 hover:bg-xampp-600 text-white text-sm font-semibold shadow-sm transition">
              <i class="fas fa-folder-open"></i>
              <span>Open Folder Explorer</span>
            </a>
            <a href="/phpmyadmin/" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 border border-slate-700 text-white text-sm font-semibold transition">
              <i class="fas fa-database text-xampp-500"></i>
              <span>phpMyAdmin</span>
            </a>
          </div>
        </div>

        <!-- Security Notice Card -->
        <div class="lg:max-w-sm w-full bg-amber-500/10 border border-amber-500/25 rounded-2xl p-5 backdrop-blur-sm">
          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0 mt-0.5">
              <i class="fas fa-shield-halved"></i>
            </div>
            <div>
              <h2 class="text-sm font-bold text-amber-300">Development Environment Note</h2>
              <p class="text-xs text-slate-300/90 mt-1.5 leading-relaxed">
                XAMPP is meant only for local development purposes. Its default configuration prioritizes ease of development over strict security and should not be exposed publicly.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Main Content -->
  <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

    <!-- Services Status -->
    <section>
      <div class="flex items-center justify-between mb-5">
        <div>
          <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
            <i class="fas fa-server text-xampp-500"></i>
            Services Status
          </h2>
          <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Core local stack modules and runtime ports</p>
        </div>
        <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-mono px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/20">
          <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Stack Operational
        </span>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Apache -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-2 mb-3">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-xampp-50 dark:bg-xampp-500/10 text-xampp-600 dark:text-xampp-500 flex items-center justify-center">
                  <i class="fas fa-globe text-lg"></i>
                </div>
                <div>
                  <h3 class="font-bold text-slate-900 dark:text-white text-base">Apache Web Server</h3>
                  <span class="text-xs font-mono text-slate-400">Port 80 / 443</span>
                </div>
              </div>
              <span class="service-badge inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Running
              </span>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              Apache is the world's most used web server software, serving your local projects on port 80.
            </p>
          </div>
          <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <a href="/" class="text-xs font-semibold text-xampp-600 dark:text-xampp-500 hover:underline">Open localhost &rarr;</a>
            <button type="button" onclick="toggleServiceDemo(this)" class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-red-50 dark:bg-slate-800 dark:hover:bg-red-500/10 text-slate-700 hover:text-red-600 dark:text-slate-300 dark:hover:text-red-400 text-xs font-semibold transition">
              Stop Service
            </button>
          </div>
        </div>

        <!-- MariaDB -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-2 mb-3">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                  <i class="fas fa-database text-lg"></i>
                </div>
                <div>
                  <h3 class="font-bold text-slate-900 dark:text-white text-base">MariaDB Database</h3>
                  <span class="text-xs font-mono text-slate-400">Port 3306</span>
                </div>
              </div>
              <span class="service-badge inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Running
              </span>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              MariaDB is a community-developed fork of MySQL, actively listening on port 3306.
            </p>
          </div>
          <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <a href="/phpmyadmin/" class="text-xs font-semibold text-xampp-600 dark:text-xampp-500 hover:underline">Manage DB &rarr;</a>
            <button type="button" onclick="toggleServiceDemo(this)" class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-red-50 dark:bg-slate-800 dark:hover:bg-red-500/10 text-slate-700 hover:text-red-600 dark:text-slate-300 dark:hover:text-red-400 text-xs font-semibold transition">
              Stop Service
            </button>
          </div>
        </div>

        <!-- PHP -->
        <div class="bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 p-5 shadow-sm flex flex-col justify-between">
          <div>
            <div class="flex items-center justify-between gap-2 mb-3">
              <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400 flex items-center justify-center">
                  <i class="fab fa-php text-xl"></i>
                </div>
                <div>
                  <h3 class="font-bold text-slate-900 dark:text-white text-base">PHP Runtime</h3>
                  <span class="text-xs font-mono text-slate-400">PHP 8.2.12</span>
                </div>
              </div>
              <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Active
              </span>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
              PHP is a popular general-purpose scripting language suited to modern web development.
            </p>
          </div>
          <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end">
            <a href="/dashboard/phpinfo.php" target="_blank" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-xampp-500 hover:bg-xampp-600 text-white text-xs font-semibold shadow-sm transition">
              <span>View PHP Info</span>
              <i class="fas fa-arrow-up-right-from-square text-[10px]"></i>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- Quick Access & Project Workspace -->
    <section>
      <div class="mb-5">
        <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
          <i class="fas fa-bolt text-xampp-500"></i>
          Quick Access &amp; Workspace
        </h2>
        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Essential tools, local directory explorer, and documentation</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Folder Explorer (Featured) -->
        <a href="fitur.php" class="group bg-gradient-to-br from-xampp-500 to-amber-600 rounded-xl p-5 text-white shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center mb-4 group-hover:scale-105 transition-transform">
              <i class="fas fa-folder-open text-lg"></i>
            </div>
            <h3 class="font-bold text-base">Folder Explorer</h3>
            <p class="text-xs text-white/90 mt-1.5 leading-relaxed">
              Browse and manage your local project folders inside <code class="font-mono bg-black/15 px-1 rounded">htdocs</code>.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-white/20 flex items-center justify-between text-xs font-semibold">
            <span>Open Explorer</span>
            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </div>
        </a>

        <!-- phpMyAdmin -->
        <a href="/phpmyadmin/" class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-xampp-500/60 dark:hover:border-xampp-500/50 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 flex items-center justify-center mb-4 group-hover:scale-105 transition-transform">
              <i class="fas fa-database text-lg"></i>
            </div>
            <h3 class="font-bold text-slate-900 dark:text-white text-base group-hover:text-xampp-600 dark:group-hover:text-xampp-500 transition">phpMyAdmin</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
              Manage your MariaDB/MySQL databases with this web-based tool.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold text-slate-700 dark:text-slate-300 group-hover:text-xampp-600 dark:group-hover:text-xampp-500">
            <span>Open phpMyAdmin</span>
            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </div>
        </a>

        <!-- Web Root -->
        <a href="/" class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-xampp-500/60 dark:hover:border-xampp-500/50 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-4 group-hover:scale-105 transition-transform">
              <i class="fas fa-code text-lg"></i>
            </div>
            <h3 class="font-bold text-slate-900 dark:text-white text-base group-hover:text-xampp-600 dark:group-hover:text-xampp-500 transition">Web Root</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
              Access the <code class="font-mono">htdocs</code> root folder where you place your web projects.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold text-slate-700 dark:text-slate-300 group-hover:text-xampp-600 dark:group-hover:text-xampp-500">
            <span>Open Localhost</span>
            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </div>
        </a>

        <!-- Documentation -->
        <a href="/dashboard/howto.html" class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-xampp-500/60 dark:hover:border-xampp-500/50 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 flex items-center justify-center mb-4 group-hover:scale-105 transition-transform">
              <i class="fas fa-book text-lg"></i>
            </div>
            <h3 class="font-bold text-slate-900 dark:text-white text-base group-hover:text-xampp-600 dark:group-hover:text-xampp-500 transition">Documentation</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
              Learn how to configure and use XAMPP with comprehensive HOW-TO guides.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold text-slate-700 dark:text-slate-300 group-hover:text-xampp-600 dark:group-hover:text-xampp-500">
            <span>View Guides</span>
            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </div>
        </a>

        <!-- FAQs -->
        <a href="/dashboard/faq.html" class="group bg-white dark:bg-slate-900 rounded-xl border border-slate-200 dark:border-slate-800 hover:border-xampp-500/60 dark:hover:border-xampp-500/50 p-5 shadow-sm hover:shadow-md transition-all flex flex-col justify-between">
          <div>
            <div class="w-10 h-10 rounded-xl bg-purple-50 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400 flex items-center justify-center mb-4 group-hover:scale-105 transition-transform">
              <i class="fas fa-circle-question text-lg"></i>
            </div>
            <h3 class="font-bold text-slate-900 dark:text-white text-base group-hover:text-xampp-600 dark:group-hover:text-xampp-500 transition">FAQs</h3>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1.5 leading-relaxed">
              Find quick answers to common setup and troubleshooting questions.
            </p>
          </div>
          <div class="mt-5 pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold text-slate-700 dark:text-slate-300 group-hover:text-xampp-600 dark:group-hover:text-xampp-500">
            <span>View FAQs</span>
            <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
          </div>
        </a>
      </div>
    </section>

    <!-- Community Section -->
    <section class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 p-6 sm:p-8 shadow-sm">
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="max-w-2xl">
          <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">Join the Apache Friends Community</h2>
          <p class="text-sm text-slate-600 dark:text-slate-400 mt-2 leading-relaxed">
            XAMPP has been around for more than 10 years &ndash; there is a huge community behind it. Get involved by joining our forums, following updates on social media, or contributing on GitHub.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
          <a href="https://community.apachefriends.org" target="_blank" title="Forums" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-xampp-500 text-slate-700 dark:text-slate-300 hover:text-xampp-600 dark:hover:text-xampp-500 text-xs font-semibold transition">
            <i class="fas fa-users"></i>
            <span>Forums</span>
          </a>
          <a href="https://www.facebook.com/we.are.xampp" target="_blank" title="Facebook" class="w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-xampp-500 text-slate-600 dark:text-slate-300 hover:text-xampp-500 flex items-center justify-center transition">
            <i class="fab fa-facebook-f"></i>
          </a>
          <a href="https://twitter.com/apachefriends" target="_blank" title="Twitter" class="w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-xampp-500 text-slate-600 dark:text-slate-300 hover:text-xampp-500 flex items-center justify-center transition">
            <i class="fab fa-twitter"></i>
          </a>
          <a href="https://github.com/apachefriends" target="_blank" title="GitHub" class="w-10 h-10 rounded-xl border border-slate-200 dark:border-slate-700 hover:border-xampp-500 text-slate-600 dark:text-slate-300 hover:text-xampp-500 flex items-center justify-center transition">
            <i class="fab fa-github"></i>
          </a>
        </div>
      </div>
    </section>

  </main>

  <!-- Footer -->
  <footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500 dark:text-slate-400">
      <div class="flex flex-wrap items-center justify-center sm:justify-start gap-x-4 gap-y-1">
        <span>Copyright &copy; 2023, Apache Friends</span>
        <span>&bull;</span>
        <a href="https://www.apachefriends.org/blog.html" class="hover:text-xampp-500 transition">Blog</a>
        <a href="/privacy_policy.html" class="hover:text-xampp-500 transition">Privacy Policy</a>
      </div>

      <div class="flex flex-wrap items-center justify-center sm:justify-end gap-4">
        <a href="http://www.fastly.com/" target="_blank" class="inline-flex items-center gap-2 hover:opacity-80 transition">
          <span>CDN provided by</span>
          <img width="48" src="/dashboard/images/fastly-logo.png" alt="Fastly" class="dark:brightness-0 dark:invert opacity-80">
        </a>
        <span>&bull;</span>
        <span>New Design by <a href="https://kvlarteam.site" target="_blank" class="font-semibold text-slate-700 dark:text-slate-200 hover:text-xampp-500 transition">KVLAR</a></span>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="/dashboard/javascripts/all.js" type="text/javascript"></script>
  <script>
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

    function toggleServiceDemo(btn) {
      const card = btn.closest('.rounded-xl');
      const badge = card.querySelector('.service-badge');
      const isRunning = btn.textContent.trim() === 'Stop Service';

      if (isRunning) {
        badge.className = 'service-badge inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-red-50 dark:bg-red-500/10 text-red-600 dark:text-red-400';
        badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Stopped';
        btn.textContent = 'Start Service';
        btn.className = 'px-3.5 py-1.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold transition';
      } else {
        badge.className = 'service-badge inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400';
        badge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Running';
        btn.textContent = 'Stop Service';
        btn.className = 'px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-red-50 dark:bg-slate-800 dark:hover:bg-red-500/10 text-slate-700 hover:text-red-600 dark:text-slate-300 dark:hover:text-red-400 text-xs font-semibold transition';
      }
    }
  </script>
</body>

</html>