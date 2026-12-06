<?php
/**
 * Akneeshwaram Content Management System
 * Unified Admin Dashboard & Security Gate
 */

define('AKN_CMS', true);
require_once __DIR__ . '/../api/config.php';
require_once __DIR__ . '/../api/db.php';
require_once __DIR__ . '/../api/auth.php';

// Security Headers
header("X-Robots-Tag: noindex, nofollow, noarchive");
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

Auth::startSession();
$currentUser = Auth::getCurrentUser();
$csrfToken = Auth::getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Akneeshwaram CMS Admin Portal</title>
  <meta name="robots" content="noindex, nofollow, noarchive">
  <!-- Tailwind CSS CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Lucide Icons -->
  <script src="https://unpkg.com/lucide@0.462.0/dist/umd/lucide.min.js"></script>
  <!-- Quill Rich Text Editor -->
  <link href="https://cdn.quilljs.com/1.3.7/quill.snow.css" rel="stylesheet">
  <script src="https://cdn.quilljs.com/1.3.7/quill.min.js"></script>
  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            brand: {
              50: '#fef2f2',
              100: '#fee2e2',
              500: '#ef4444',
              600: '#dc2626',
              700: '#ce112d', // Akneeshwaram primary ruby
              800: '#991b1b',
              900: '#7f1d1d',
            },
            accent: {
              gold: '#f1c40f',
              slate: '#0f172a'
            }
          },
          fontFamily: {
            sans: ['Inter', 'sans-serif'],
          }
        }
      }
    }
  </script>
  <style>
    body { font-family: 'Inter', sans-serif; }
    .ql-editor { min-height: 200px; font-size: 15px; }
    .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
  </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen flex flex-col">

  <!-- ========================================================= -->
  <!-- 1. LOGIN SCREEN (Rendered if not authenticated)           -->
  <!-- ========================================================= -->
  <div id="login-view" class="<?php echo $currentUser ? 'hidden' : ''; ?> min-h-screen flex items-center justify-center p-4 bg-gradient-to-br from-slate-950 via-slate-900 to-brand-900">
    <div class="w-full max-w-md bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl p-8 border border-white/20">
      <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-brand-700 text-white shadow-lg mb-4">
          <i data-lucide="shield-check" class="w-8 h-8 text-accent-gold"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Akneeshwaram CMS</h1>
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-widest mt-1">Management Portal</p>
      </div>

      <div id="login-error" class="hidden mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm flex items-center gap-3">
        <i data-lucide="alert-circle" class="w-5 h-5 flex-shrink-0"></i>
        <span id="login-error-text">Invalid login credentials</span>
      </div>

      <form id="login-form" class="space-y-5" onsubmit="handleLogin(event)">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
        
        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Username or Email</label>
          <div class="relative">
            <i data-lucide="user" class="w-5 h-5 text-slate-400 absolute left-3.5 top-3.5"></i>
            <input type="text" id="login-username" required autocomplete="username"
              class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-brand-700 focus:border-brand-700 text-sm outline-none transition"
              placeholder="Enter admin username">
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Password</label>
          <div class="relative">
            <i data-lucide="lock" class="w-5 h-5 text-slate-400 absolute left-3.5 top-3.5"></i>
            <input type="password" id="login-password" required autocomplete="current-password"
              class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 focus:ring-2 focus:ring-brand-700 focus:border-brand-700 text-sm outline-none transition"
              placeholder="Enter password">
          </div>
        </div>

        <div id="totp-group" class="hidden">
          <label class="block text-xs font-bold uppercase tracking-wider text-brand-700 mb-2">Google Authenticator (2FA) Code</label>
          <div class="relative">
            <i data-lucide="key" class="w-5 h-5 text-brand-600 absolute left-3.5 top-3.5"></i>
            <input type="text" id="login-totp" maxlength="6" inputmode="numeric" pattern="[0-9]*"
              class="w-full pl-11 pr-4 py-3 rounded-xl border border-brand-300 bg-brand-50/50 focus:ring-2 focus:ring-brand-700 text-sm outline-none tracking-widest font-mono text-center"
              placeholder="6-digit code">
          </div>
        </div>

        <button type="submit" id="login-btn"
          class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-brand-700 to-brand-800 text-white font-bold text-sm shadow-lg shadow-brand-700/30 hover:shadow-brand-700/50 hover:brightness-110 active:scale-[0.98] transition flex items-center justify-center gap-2">
          <span>Authenticate & Access</span>
          <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </button>
      </form>

      <div class="mt-8 pt-6 border-t border-slate-100 text-center">
        <p class="text-xs text-slate-400">Akneeshwaram Foundation &copy; 2026. Authorized personnel only.</p>
      </div>
    </div>
  </div>


  <!-- ========================================================= -->
  <!-- 2. MAIN CMS APPLICATION VIEW                              -->
  <!-- ========================================================= -->
  <div id="app-view" class="<?php echo !$currentUser ? 'hidden' : ''; ?> flex-1 flex flex-col lg:flex-row h-screen overflow-hidden">
    
    <!-- Sidebar / Navigation -->
    <aside id="sidebar" class="w-full lg:w-72 bg-slate-950 text-slate-200 flex flex-col flex-shrink-0 border-r border-slate-800 transition-all duration-300 z-40">
      <!-- Sidebar Header -->
      <div class="p-5 flex items-center justify-between border-b border-slate-800/80">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-brand-700 flex items-center justify-center text-white shadow-md shadow-brand-700/40">
            <span class="font-extrabold text-lg text-accent-gold">A</span>
          </div>
          <div>
            <h2 class="font-bold text-sm tracking-wide text-white">AKNEESHWARAM</h2>
            <p class="text-[10px] text-slate-400 uppercase tracking-widest">Admin Dashboard</p>
          </div>
        </div>
        <button onclick="toggleMobileSidebar()" class="lg:hidden text-slate-400 hover:text-white p-1">
          <i data-lucide="x" class="w-6 h-6"></i>
        </button>
      </div>

      <!-- Navigation Menu Links -->
      <nav class="flex-1 overflow-y-auto custom-scrollbar p-3 space-y-1 text-sm font-medium">
        <button onclick="switchTab('dashboard')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="dashboard">
          <i data-lucide="layout-dashboard" class="w-4 h-4 text-brand-500"></i>
          <span>Dashboard Overview</span>
        </button>
        <button onclick="switchTab('blog')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="blog">
          <i data-lucide="file-text" class="w-4 h-4 text-amber-400"></i>
          <span>Blog & News Posts</span>
        </button>
        <button onclick="switchTab('programs')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="programs">
          <i data-lucide="briefcase" class="w-4 h-4 text-emerald-400"></i>
          <span>Programs & Initiatives</span>
        </button>
        <button onclick="switchTab('gallery')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="gallery">
          <i data-lucide="image" class="w-4 h-4 text-blue-400"></i>
          <span>Gallery & Media</span>
        </button>
        <button onclick="switchTab('stats')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="stats">
          <i data-lucide="trending-up" class="w-4 h-4 text-cyan-400"></i>
          <span>Impact Numbers</span>
        </button>
        <button onclick="switchTab('team')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="team">
          <i data-lucide="users" class="w-4 h-4 text-purple-400"></i>
          <span>Team & Trustees</span>
        </button>
        <button onclick="switchTab('documents')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="documents">
          <i data-lucide="folder-archive" class="w-4 h-4 text-indigo-400"></i>
          <span>Transparency Documents</span>
        </button>
        <button onclick="switchTab('submissions')" class="tab-btn w-full flex items-center justify-between px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="submissions">
          <div class="flex items-center gap-3">
            <i data-lucide="mail" class="w-4 h-4 text-rose-400"></i>
            <span>Form Inquiries</span>
          </div>
          <span id="unread-inquiries-badge" class="hidden px-2 py-0.5 text-[10px] font-bold rounded-full bg-brand-700 text-white">0</span>
        </button>
        <button onclick="switchTab('subscribers')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="subscribers">
          <i data-lucide="send" class="w-4 h-4 text-teal-400"></i>
          <span>Newsletter Subscribers</span>
        </button>
        <button onclick="switchTab('donations')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="donations">
          <i data-lucide="heart" class="w-4 h-4 text-pink-400"></i>
          <span>Donations & Slips</span>
        </button>

        <div class="pt-3 pb-1">
          <div class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-widest">Site Customization</div>
        </div>

        <button onclick="switchTab('settings')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="settings">
          <i data-lucide="sliders" class="w-4 h-4 text-orange-400"></i>
          <span>Page Text & Sections</span>
        </button>
        <button onclick="switchTab('seo')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="seo">
          <i data-lucide="search" class="w-4 h-4 text-lime-400"></i>
          <span>SEO & Social Sharing</span>
        </button>
        <button onclick="switchTab('users')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="users">
          <i data-lucide="shield" class="w-4 h-4 text-sky-400"></i>
          <span>Security, 2FA & Roles</span>
        </button>
        <button onclick="switchTab('backup')" class="tab-btn w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition text-slate-300 hover:bg-slate-900 hover:text-white" data-tab="backup">
          <i data-lucide="download-cloud" class="w-4 h-4 text-violet-400"></i>
          <span>Backup & Disaster Recovery</span>
        </button>
      </nav>

      <!-- Sidebar Footer -->
      <div class="p-4 border-t border-slate-800/80 bg-slate-950/60 flex items-center justify-between">
        <div class="flex items-center gap-3 overflow-hidden">
          <div class="w-8 h-8 rounded-full bg-slate-800 text-slate-200 flex items-center justify-center font-bold text-xs">
            <span id="user-avatar-initial"><?php echo strtoupper(substr($currentUser['username'] ?? 'A', 0, 1)); ?></span>
          </div>
          <div class="truncate">
            <p id="user-display-name" class="text-xs font-semibold text-white truncate"><?php echo htmlspecialchars($currentUser['username'] ?? 'Admin'); ?></p>
            <p id="user-display-role" class="text-[10px] text-slate-400 uppercase tracking-wider"><?php echo htmlspecialchars($currentUser['role'] ?? 'admin'); ?></p>
          </div>
        </div>
        <button onclick="handleLogout()" title="Logout" class="p-2 text-slate-400 hover:text-red-400 hover:bg-slate-900 rounded-lg transition">
          <i data-lucide="log-out" class="w-4 h-4"></i>
        </button>
      </div>
    </aside>

    <!-- Main Content Area -->
    <main class="flex-1 flex flex-col bg-slate-100 overflow-hidden">
      
      <!-- Top Action Bar -->
      <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-8 flex-shrink-0">
        <div class="flex items-center gap-3">
          <button onclick="toggleMobileSidebar()" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
            <i data-lucide="menu" class="w-5 h-5"></i>
          </button>
          <h1 id="tab-title" class="text-lg sm:text-xl font-extrabold text-slate-900">Dashboard Overview</h1>
        </div>

        <div class="flex items-center gap-3">
          <a href="/" target="_blank" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
            <span>View Public Site</span>
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
          </a>
          <button onclick="rebuildLiveCache()" id="rebuild-cache-btn" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 text-xs font-semibold shadow-sm transition">
            <i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i>
            <span class="hidden sm:inline">Sync Live</span>
          </button>
        </div>
      </header>

      <!-- Scrollable Tab Content View -->
      <div id="tab-content" class="flex-1 overflow-y-auto p-4 sm:p-8 custom-scrollbar">
        
        <!-- ================= DASHBOARD TAB ================= -->
        <section id="tab-pane-dashboard" class="tab-pane space-y-8">
          <!-- Overview Counter Cards -->
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="file-text" class="w-6 h-6"></i>
              </div>
              <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Blog Posts</p>
                <h3 id="stat-count-blogs" class="text-2xl font-extrabold text-slate-900">0</h3>
              </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <i data-lucide="briefcase" class="w-6 h-6"></i>
              </div>
              <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Programs</p>
                <h3 id="stat-count-programs" class="text-2xl font-extrabold text-slate-900">0</h3>
              </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center">
                <i data-lucide="mail" class="w-6 h-6"></i>
              </div>
              <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Inquiries</p>
                <h3 id="stat-count-inquiries" class="text-2xl font-extrabold text-slate-900">0</h3>
              </div>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
              <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                <i data-lucide="image" class="w-6 h-6"></i>
              </div>
              <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Gallery Items</p>
                <h3 id="stat-count-gallery" class="text-2xl font-extrabold text-slate-900">0</h3>
              </div>
            </div>
          </div>

          <!-- Quick Actions Panel -->
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
            <h2 class="text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
              <i data-lucide="zap" class="w-5 h-5 text-brand-700"></i>
              <span>Quick Actions</span>
            </h2>
            <div class="flex flex-wrap gap-3">
              <button onclick="openBlogModal()" class="px-4 py-2.5 rounded-xl bg-brand-700 text-white hover:bg-brand-800 text-xs font-bold shadow-md shadow-brand-700/20 flex items-center gap-2">
                <i data-lucide="plus-circle" class="w-4 h-4"></i>
                <span>Publish New Blog Post</span>
              </button>
              <button onclick="switchTab('settings')" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white hover:bg-slate-800 text-xs font-bold flex items-center gap-2">
                <i data-lucide="edit-3" class="w-4 h-4"></i>
                <span>Edit Site Texts & Banner</span>
              </button>
              <button onclick="switchTab('gallery')" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold flex items-center gap-2">
                <i data-lucide="upload" class="w-4 h-4"></i>
                <span>Upload Photos</span>
              </button>
              <button onclick="downloadBackup()" class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 text-xs font-bold flex items-center gap-2">
                <i data-lucide="download-cloud" class="w-4 h-4"></i>
                <span>Download Backup (.zip)</span>
              </button>
            </div>
          </div>

          <!-- Recent Inquiries Table -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="inbox" class="w-4 h-4 text-slate-500"></i>
                <span>Recent Form Inquiries</span>
              </h3>
              <button onclick="switchTab('submissions')" class="text-xs font-bold text-brand-700 hover:underline">View All</button>
            </div>
            <div class="overflow-x-auto">
              <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-400 border-b border-slate-100">
                  <tr>
                    <th class="py-3 px-5">Name</th>
                    <th class="py-3 px-5">Email</th>
                    <th class="py-3 px-5">Subject</th>
                    <th class="py-3 px-5">Date</th>
                    <th class="py-3 px-5">Status</th>
                  </tr>
                </thead>
                <tbody id="dashboard-recent-inquiries-body" class="divide-y divide-slate-100">
                  <tr>
                    <td colspan="5" class="py-6 text-center text-slate-400">Loading recent inquiries...</td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </section>


        <!-- ================= BLOG TAB ================= -->
        <section id="tab-pane-blog" class="tab-pane hidden space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Blog Posts & Event Reports</h2>
              <p class="text-xs text-slate-500">Manage, edit, draft, and schedule all news articles and seminar reports.</p>
            </div>
            <button onclick="openBlogModal()" class="px-4 py-2.5 rounded-xl bg-brand-700 text-white hover:bg-brand-800 text-xs font-bold shadow-md shadow-brand-700/20 flex items-center gap-2 self-start">
              <i data-lucide="plus-circle" class="w-4 h-4"></i>
              <span>Create New Post</span>
            </button>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
              <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-400 border-b border-slate-100">
                  <tr>
                    <th class="py-3.5 px-5">Image</th>
                    <th class="py-3.5 px-5">Title</th>
                    <th class="py-3.5 px-5">Category</th>
                    <th class="py-3.5 px-5">Date</th>
                    <th class="py-3.5 px-5">Status</th>
                    <th class="py-3.5 px-5 text-right">Actions</th>
                  </tr>
                </thead>
                <tbody id="blog-table-body" class="divide-y divide-slate-100">
                  <!-- Dynamically populated -->
                </tbody>
              </table>
            </div>
          </div>
        </section>


        <!-- ================= PROGRAMS TAB ================= -->
        <section id="tab-pane-programs" class="tab-pane hidden space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Programs & Initiatives</h2>
              <p class="text-xs text-slate-500">Add, edit, and reorder community initiatives and educational seminars.</p>
            </div>
            <button onclick="openProgramModal()" class="px-4 py-2.5 rounded-xl bg-brand-700 text-white hover:bg-brand-800 text-xs font-bold shadow-md shadow-brand-700/20 flex items-center gap-2 self-start">
              <i data-lucide="plus-circle" class="w-4 h-4"></i>
              <span>Add New Program</span>
            </button>
          </div>

          <div id="programs-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Dynamically populated -->
          </div>
        </section>


        <!-- ================= GALLERY TAB ================= -->
        <section id="tab-pane-gallery" class="tab-pane hidden space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Gallery & Media Manager</h2>
              <p class="text-xs text-slate-500">Upload photos, set layout spans (wide/tall/normal), add alt text, and embed videos.</p>
            </div>
            <button onclick="openGalleryUploadModal()" class="px-4 py-2.5 rounded-xl bg-brand-700 text-white hover:bg-brand-800 text-xs font-bold shadow-md shadow-brand-700/20 flex items-center gap-2 self-start">
              <i data-lucide="upload" class="w-4 h-4"></i>
              <span>Upload Photo / Media</span>
            </button>
          </div>

          <div id="gallery-items-grid" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            <!-- Dynamically populated -->
          </div>
        </section>


        <!-- ================= IMPACT STATS TAB ================= -->
        <section id="tab-pane-stats" class="tab-pane hidden space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Impact Numbers & Statistics</h2>
              <p class="text-xs text-slate-500">Edit key counters shown on the homepage and projects page without code.</p>
            </div>
            <button onclick="openStatModal()" class="px-4 py-2.5 rounded-xl bg-brand-700 text-white hover:bg-brand-800 text-xs font-bold shadow-md shadow-brand-700/20 flex items-center gap-2 self-start">
              <i data-lucide="plus-circle" class="w-4 h-4"></i>
              <span>Add Metric</span>
            </button>
          </div>

          <div id="stats-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Dynamically populated -->
          </div>
        </section>


        <!-- ================= TEAM MEMBERS TAB ================= -->
        <section id="tab-pane-team" class="tab-pane hidden space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Team, Trustees & Leadership</h2>
              <p class="text-xs text-slate-500">Manage trustees and leadership profiles displayed on the About page.</p>
            </div>
            <button onclick="openTeamModal()" class="px-4 py-2.5 rounded-xl bg-brand-700 text-white hover:bg-brand-800 text-xs font-bold shadow-md shadow-brand-700/20 flex items-center gap-2 self-start">
              <i data-lucide="user-plus" class="w-4 h-4"></i>
              <span>Add Team Member</span>
            </button>
          </div>

          <div id="team-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Dynamically populated -->
          </div>
        </section>


        <!-- ================= DOCUMENTS TAB ================= -->
        <section id="tab-pane-documents" class="tab-pane hidden space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Transparency Documents & Reports</h2>
              <p class="text-xs text-slate-500">Upload PDF annual reports, audited financial statements, and registration certificates.</p>
            </div>
            <button onclick="openDocumentModal()" class="px-4 py-2.5 rounded-xl bg-brand-700 text-white hover:bg-brand-800 text-xs font-bold shadow-md shadow-brand-700/20 flex items-center gap-2 self-start">
              <i data-lucide="file-up" class="w-4 h-4"></i>
              <span>Upload PDF Document</span>
            </button>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
              <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-400 border-b border-slate-100">
                <tr>
                  <th class="py-3.5 px-5">Document Title</th>
                  <th class="py-3.5 px-5">Category</th>
                  <th class="py-3.5 px-5">Year</th>
                  <th class="py-3.5 px-5">Size</th>
                  <th class="py-3.5 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody id="documents-table-body" class="divide-y divide-slate-100">
                <!-- Dynamically populated -->
              </tbody>
            </table>
          </div>
        </section>


        <!-- ================= FORM INQUIRIES TAB ================= -->
        <section id="tab-pane-submissions" class="tab-pane hidden space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Contact & Volunteer Inquiries</h2>
              <p class="text-xs text-slate-500">View visitor messages, mark as read, and export entire history to CSV.</p>
            </div>
            <a href="/api/?action=export_submissions_csv" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white hover:bg-slate-800 text-xs font-bold shadow-sm flex items-center gap-2 self-start">
              <i data-lucide="download" class="w-4 h-4"></i>
              <span>Export Inquiries to CSV</span>
            </a>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
              <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-400 border-b border-slate-100">
                <tr>
                  <th class="py-3.5 px-5">Type</th>
                  <th class="py-3.5 px-5">Sender</th>
                  <th class="py-3.5 px-5">Subject</th>
                  <th class="py-3.5 px-5">Date</th>
                  <th class="py-3.5 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody id="submissions-table-body" class="divide-y divide-slate-100">
                <!-- Dynamically populated -->
              </tbody>
            </table>
          </div>
        </section>


        <!-- ================= NEWSLETTER SUBSCRIBERS TAB ================= -->
        <section id="tab-pane-subscribers" class="tab-pane hidden space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Newsletter Subscribers</h2>
              <p class="text-xs text-slate-500">Keep track of community subscribers for bulletins and press releases.</p>
            </div>
            <a href="/api/?action=export_subscribers_csv" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white hover:bg-slate-800 text-xs font-bold shadow-sm flex items-center gap-2 self-start">
              <i data-lucide="download" class="w-4 h-4"></i>
              <span>Export Subscribers to CSV</span>
            </a>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
              <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-400 border-b border-slate-100">
                <tr>
                  <th class="py-3.5 px-5">Subscriber Email</th>
                  <th class="py-3.5 px-5">Date Subscribed</th>
                  <th class="py-3.5 px-5">Status</th>
                </tr>
              </thead>
              <tbody id="subscribers-table-body" class="divide-y divide-slate-100">
                <!-- Dynamically populated -->
              </tbody>
            </table>
          </div>
        </section>


        <!-- ================= DONATIONS TAB ================= -->
        <section id="tab-pane-donations" class="tab-pane hidden space-y-6">
          <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
              <h2 class="text-lg font-bold text-slate-900">Donations & Contribution Verification</h2>
              <p class="text-xs text-slate-500">Monitor bank transfer slips, donor details, and export to CSV.</p>
            </div>
            <a href="/api/?action=export_donations_csv" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white hover:bg-slate-800 text-xs font-bold shadow-sm flex items-center gap-2 self-start">
              <i data-lucide="download" class="w-4 h-4"></i>
              <span>Export Donations to CSV</span>
            </a>
          </div>

          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <table class="w-full text-left text-sm text-slate-600">
              <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-400 border-b border-slate-100">
                <tr>
                  <th class="py-3.5 px-5">Reference</th>
                  <th class="py-3.5 px-5">Donor Name</th>
                  <th class="py-3.5 px-5">Amount</th>
                  <th class="py-3.5 px-5">Method</th>
                  <th class="py-3.5 px-5">Status</th>
                  <th class="py-3.5 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody id="donations-table-body" class="divide-y divide-slate-100">
                <!-- Dynamically populated -->
              </tbody>
            </table>
          </div>
        </section>


        <!-- ================= SITE SETTINGS & TEXTS TAB ================= -->
        <section id="tab-pane-settings" class="tab-pane hidden space-y-8">
          <div>
            <h2 class="text-lg font-bold text-slate-900">Sitewide Texts & Layout Controls</h2>
            <p class="text-xs text-slate-500">Every heading, tagline, mission statement, and announcement bar is editable here with zero code.</p>
          </div>

          <form id="settings-form" onsubmit="saveSiteSettings(event)" class="space-y-8">
            
            <!-- Sitewide Announcement Banner -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
              <div class="flex items-center justify-between">
                <div>
                  <h3 class="font-bold text-slate-900 flex items-center gap-2">
                    <i data-lucide="megaphone" class="w-4 h-4 text-brand-700"></i>
                    <span>Sitewide Announcement Banner</span>
                  </h3>
                  <p class="text-xs text-slate-500">Display an urgent notice or appeal bar across the very top of all pages.</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" id="setting-banner-enabled" class="sr-only peer">
                  <div class="w-11 h-6 bg-slate-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-brand-700"></div>
                </label>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Banner Text</label>
                  <input type="text" id="setting-banner-text" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Button / Link URL</label>
                  <input type="text" id="setting-banner-link" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
              </div>
            </div>

            <!-- Taglines & Mission Statement -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="type" class="w-4 h-4 text-brand-700"></i>
                <span>Hero Taglines & Mission Statement</span>
              </h3>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Tamil Tagline</label>
                  <input type="text" id="setting-tagline-ta" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Sinhala Tagline</label>
                  <input type="text" id="setting-tagline-si" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">English Tagline</label>
                  <input type="text" id="setting-tagline-en" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
              </div>

              <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Mission Heading</label>
                <input type="text" id="setting-mission-title" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
              </div>

              <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Mission Statement Text</label>
                <textarea id="setting-mission-text" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700"></textarea>
              </div>
            </div>

            <!-- Founder Note & Quote -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="quote" class="w-4 h-4 text-brand-700"></i>
                <span>Founder's Note & Leadership</span>
              </h3>

              <div>
                <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Founder's Quote</label>
                <textarea id="setting-founder-quote" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700"></textarea>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Founder Name</label>
                  <input type="text" id="setting-founder-name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Founder Title</label>
                  <input type="text" id="setting-founder-title" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
              </div>
            </div>

            <!-- Contact & Office Details -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
              <h3 class="font-bold text-slate-900 flex items-center gap-2">
                <i data-lucide="phone" class="w-4 h-4 text-brand-700"></i>
                <span>Contact Details & Hours</span>
              </h3>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Official Email</label>
                  <input type="email" id="setting-contact-email" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Phone Number</label>
                  <input type="text" id="setting-contact-phone" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Office Address</label>
                  <input type="text" id="setting-contact-address" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
                <div>
                  <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Office Hours</label>
                  <input type="text" id="setting-contact-hours" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
                </div>
              </div>
            </div>

            <button type="submit" class="px-6 py-3.5 rounded-xl bg-brand-700 text-white font-bold text-sm shadow-lg shadow-brand-700/30 hover:bg-brand-800 transition flex items-center gap-2">
              <i data-lucide="save" class="w-4 h-4"></i>
              <span>Save & Publish All Changes</span>
            </button>
          </form>
        </section>


        <!-- ================= SEO & SOCIAL SHARING TAB ================= -->
        <section id="tab-pane-seo" class="tab-pane hidden space-y-6">
          <div>
            <h2 class="text-lg font-bold text-slate-900">SEO & Social Sharing Metadata</h2>
            <p class="text-xs text-slate-500">Configure global search engine rankings, meta descriptions, and Open Graph share previews.</p>
          </div>

          <form id="seo-form" onsubmit="saveSeoSettings(event)" class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-5">
            <div>
              <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Default Meta Title</label>
              <input type="text" id="setting-seo-title" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
            </div>

            <div>
              <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Default Meta Description</label>
              <textarea id="setting-seo-desc" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700"></textarea>
            </div>

            <div>
              <label class="block text-xs font-bold uppercase text-slate-600 mb-1">SEO Keywords (comma separated)</label>
              <input type="text" id="setting-seo-keywords" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
            </div>

            <div>
              <label class="block text-xs font-bold uppercase text-slate-600 mb-1">Open Graph / Social Share Image URL</label>
              <input type="text" id="setting-seo-og" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
            </div>

            <button type="submit" class="px-6 py-3 rounded-xl bg-brand-700 text-white font-bold text-sm shadow-md shadow-brand-700/20 hover:bg-brand-800 transition flex items-center gap-2">
              <i data-lucide="save" class="w-4 h-4"></i>
              <span>Save SEO Settings</span>
            </button>
          </form>
        </section>


        <!-- ================= SECURITY, 2FA & USERS TAB ================= -->
        <section id="tab-pane-users" class="tab-pane hidden space-y-8">
          <div>
            <h2 class="text-lg font-bold text-slate-900">Security, 2FA & User Roles</h2>
            <p class="text-xs text-slate-500">Manage administrative accounts, Two-Factor Authentication, and the secret admin URL.</p>
          </div>

          <!-- Secret Admin Slug Change -->
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900 flex items-center gap-2">
              <i data-lucide="key" class="w-4 h-4 text-brand-700"></i>
              <span>Secret Admin URL Configuration</span>
            </h3>
            <p class="text-xs text-slate-500">
              Your secret admin login URL avoids automated hacker bots. You can change this path anytime without touching server code.
            </p>
            <div class="flex flex-col sm:flex-row items-center gap-3">
              <div class="flex items-center w-full sm:w-auto bg-slate-50 border border-slate-200 rounded-xl px-3 py-2 text-xs text-slate-500 font-mono">
                https://akneeswaram.org/
                <input type="text" id="setting-secret-slug" class="bg-transparent text-slate-900 font-bold outline-none ml-1 w-56 font-mono" placeholder="admin-portal-change-me">
                /
              </div>
              <button onclick="updateSecretAdminSlug()" class="px-4 py-2.5 rounded-xl bg-slate-900 text-white hover:bg-slate-800 text-xs font-bold flex items-center gap-2 w-full sm:w-auto justify-center">
                <span>Save New Secret URL</span>
              </button>
            </div>
          </div>

          <!-- 2FA (Two-Factor Authentication) -->
          <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="font-bold text-slate-900 flex items-center gap-2">
              <i data-lucide="shield-alert" class="w-4 h-4 text-emerald-600"></i>
              <span>Two-Factor Authentication (Google Authenticator)</span>
            </h3>
            <div id="2fa-status-box" class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between">
              <div>
                <p class="text-sm font-bold text-slate-800" id="2fa-status-text">Status: Checking...</p>
                <p class="text-xs text-slate-500">Protect your account with standard 6-digit TOTP codes.</p>
              </div>
              <button onclick="toggle2FaSetup()" id="2fa-toggle-btn" class="px-4 py-2 rounded-xl text-xs font-bold bg-brand-700 text-white hover:bg-brand-800">
                Setup 2FA
              </button>
            </div>

            <!-- Setup 2FA Modal / Drawer inside panel -->
            <div id="2fa-setup-card" class="hidden p-5 rounded-xl bg-emerald-50/70 border border-emerald-200 space-y-4">
              <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-800">Scan with Google Authenticator or Authy</h4>
              <p class="text-xs text-slate-600">Open your authenticator app, tap (+) to add account, and enter this secret key:</p>
              <div class="p-3 bg-white rounded-lg border border-emerald-300 font-mono text-center text-sm font-extrabold text-emerald-900 tracking-widest select-all" id="2fa-secret-code">
                ----------------
              </div>
              <div class="flex items-center gap-3">
                <input type="text" id="2fa-verify-code" maxlength="6" placeholder="Enter 6-digit code" class="px-4 py-2 rounded-xl border border-emerald-300 text-sm text-center font-mono w-44 outline-none">
                <button onclick="confirm2FaCode()" class="px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-bold hover:bg-emerald-800">
                  Verify & Enable
                </button>
              </div>
            </div>
          </div>

          <!-- User Management Table -->
          <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between">
              <h3 class="font-bold text-slate-900">User Accounts</h3>
              <button onclick="openUserModal()" class="px-3.5 py-1.5 rounded-lg bg-slate-900 text-white hover:bg-slate-800 text-xs font-bold flex items-center gap-2">
                <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                <span>Add User</span>
              </button>
            </div>
            <table class="w-full text-left text-sm text-slate-600">
              <thead class="bg-slate-50 text-xs font-bold uppercase text-slate-400 border-b border-slate-100">
                <tr>
                  <th class="py-3.5 px-5">Username</th>
                  <th class="py-3.5 px-5">Email</th>
                  <th class="py-3.5 px-5">Role</th>
                  <th class="py-3.5 px-5">2FA</th>
                  <th class="py-3.5 px-5 text-right">Actions</th>
                </tr>
              </thead>
              <tbody id="users-table-body" class="divide-y divide-slate-100">
                <!-- Dynamically populated -->
              </tbody>
            </table>
          </div>
        </section>


        <!-- ================= BACKUP & RECOVERY TAB ================= -->
        <section id="tab-pane-backup" class="tab-pane hidden space-y-6">
          <div>
            <h2 class="text-lg font-bold text-slate-900">Backup & Disaster Recovery</h2>
            <p class="text-xs text-slate-500">1-click full site backup (MySQL database dump + media uploads) and disaster restore.</p>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Download Backup -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
              <div class="w-12 h-12 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                <i data-lucide="download-cloud" class="w-6 h-6"></i>
              </div>
              <h3 class="font-bold text-slate-900">1-Click Full Backup Download</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Creates a complete, timestamped archive containing all database tables and all uploaded images, PDFs, and media files. Keep safe offsite copies whenever major updates occur.
              </p>
              <button onclick="downloadBackup()" class="w-full py-3 rounded-xl bg-violet-600 text-white font-bold text-xs hover:bg-violet-700 shadow-md shadow-violet-600/20 transition flex items-center justify-center gap-2">
                <i data-lucide="archive" class="w-4 h-4"></i>
                <span>Generate & Download Backup (.zip)</span>
              </button>
            </div>

            <!-- Restore Backup -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
              <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i data-lucide="upload-cloud" class="w-6 h-6"></i>
              </div>
              <h3 class="font-bold text-slate-900">Restore from Backup Archive</h3>
              <p class="text-xs text-slate-500 leading-relaxed">
                Upload a previously downloaded <span class="font-mono">.zip</span> backup archive to instantly restore the entire database schema and all media files.
              </p>
              <form id="restore-form" onsubmit="handleRestoreBackup(event)" class="space-y-3">
                <input type="file" id="restore-file-input" required accept=".zip" class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200">
                <button type="submit" class="w-full py-3 rounded-xl bg-amber-600 text-white font-bold text-xs hover:bg-amber-700 shadow-md shadow-amber-600/20 transition flex items-center justify-center gap-2">
                  <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                  <span>Restore Website Data</span>
                </button>
              </form>
            </div>
          </div>
        </section>

      </div>
    </main>
  </div>


  <!-- ========================================================= -->
  <!-- 3. MODALS (Blog Editor, Program, Team, Media, Users)      -->
  <!-- ========================================================= -->
  
  <!-- Blog Post Editor Modal -->
  <div id="blog-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-4xl w-full border border-slate-200 p-6 sm:p-8 max-h-[92vh] flex flex-col">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <h3 id="blog-modal-title" class="text-lg font-bold text-slate-900">Create / Edit Blog Post</h3>
        <button onclick="closeBlogModal()" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>

      <form id="blog-form" onsubmit="handleSaveBlog(event)" class="flex-1 overflow-y-auto space-y-4 custom-scrollbar pr-2">
        <input type="hidden" id="blog-id" value="0">

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Post Title</label>
            <input type="text" id="blog-title" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="Title in Tamil or English">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Category</label>
            <select id="blog-category" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
              <option value="கல்வி (Education)">கல்வி (Education)</option>
              <option value="விழிப்புணர்வு (Awareness)">விழிப்புணர்வு (Awareness)</option>
              <option value="சமூகம் (Community)">சமூகம் (Community)</option>
              <option value="Health">Health</option>
              <option value="Vision">Vision</option>
              <option value="General">General</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Display Date</label>
            <input type="text" id="blog-date" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="19 செப்டம்பர் 2026">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Reading Time</label>
            <input type="text" id="blog-readtime" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" value="3 min">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Status</label>
            <select id="blog-status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
              <option value="published">Published Live</option>
              <option value="draft">Draft (Hidden)</option>
            </select>
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Featured Image (Front Cover Image)</label>
          <div class="flex gap-2">
            <input type="text" id="blog-featured-image" oninput="updateFeaturedImagePreview(this.value)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="/events/kanniya/kanniya_1.jpg">
            <label class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer flex items-center gap-1.5 shrink-0 transition">
              <i data-lucide="upload" class="w-4 h-4"></i>
              <span>Upload Front</span>
              <input type="file" accept="image/*" class="hidden" onchange="uploadSingleImage(this, 'blog-featured-image')">
            </label>
          </div>
          <div id="blog-featured-preview-container" class="hidden mt-2 flex items-center gap-3 p-2.5 rounded-xl bg-slate-50 border border-slate-200">
            <img id="blog-featured-preview" src="" alt="Featured preview" class="w-16 h-12 object-cover rounded-lg border border-slate-200 shadow-xs">
            <div class="flex-1 min-w-0">
              <p class="text-xs font-semibold text-slate-700 truncate" id="blog-featured-preview-name">Front Image</p>
              <p class="text-[11px] text-slate-400">Main cover photo displayed on blog cards and post header</p>
            </div>
            <button type="button" onclick="clearFeaturedImage()" class="p-1.5 text-slate-400 hover:text-red-600 rounded-lg transition" title="Remove front image">
              <i data-lucide="trash-2" class="w-4 h-4"></i>
            </button>
          </div>
        </div>

        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Excerpt / Brief Summary</label>
          <textarea id="blog-excerpt" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="Short description for preview cards"></textarea>
        </div>

        <div>
          <div class="flex items-center justify-between mb-1">
            <label class="block text-xs font-bold uppercase text-slate-700">Full Post Content (WYSIWYG)</label>
            <span class="text-[11px] text-slate-400">Use the picture icon in the editor toolbar to insert in-body photos</span>
          </div>
          <div id="blog-quill-editor" class="bg-white rounded-xl min-h-[160px]"></div>
        </div>

        <!-- Event Photo Gallery (Other Images) -->
        <div class="space-y-2 pt-3 border-t border-slate-100">
          <div class="flex items-center justify-between">
            <div>
              <label class="block text-xs font-bold uppercase text-slate-700">Event Photo Gallery (Other Images)</label>
              <p class="text-[11px] text-slate-400">Upload multiple photos taken during this event/program. They appear in the interactive photo gallery below the article.</p>
            </div>
            <span id="blog-gallery-count" class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">0 photos</span>
          </div>

          <!-- Action Bar -->
          <div class="flex flex-wrap gap-2 items-center">
            <label class="px-4 py-2 rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold cursor-pointer flex items-center gap-2 shadow-sm transition">
              <i data-lucide="images" class="w-4 h-4"></i>
              <span>Upload Other Images (Multiple)</span>
              <input type="file" multiple accept="image/*" class="hidden" onchange="handleBlogGalleryUpload(this)">
            </label>

            <button type="button" onclick="promptAddGalleryUrl()" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold flex items-center gap-1.5 transition">
              <i data-lucide="link" class="w-3.5 h-3.5"></i>
              <span>Add from URL</span>
            </button>

            <button type="button" onclick="toggleGalleryJsonView()" class="px-3 py-2 rounded-xl text-slate-400 hover:text-slate-600 text-xs font-medium ml-auto flex items-center gap-1 transition">
              <i data-lucide="code" class="w-3.5 h-3.5"></i>
              <span>Edit Raw JSON</span>
            </button>
          </div>

          <!-- Progress Alert -->
          <div id="blog-gallery-progress" class="hidden px-3.5 py-2 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-center gap-2">
            <i data-lucide="loader" class="w-4 h-4 animate-spin text-blue-600"></i>
            <span id="blog-gallery-progress-text">Uploading images...</span>
          </div>

          <!-- Visual Gallery Previews Grid -->
          <div id="blog-gallery-thumbnails" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-6 gap-2.5 p-3 rounded-2xl bg-slate-50 border border-slate-200/80 min-h-[110px] max-h-[260px] overflow-y-auto">
            <!-- Populated dynamically -->
          </div>

          <!-- Raw JSON Textarea (Hidden by default) -->
          <div id="blog-gallery-json-container" class="hidden">
            <textarea id="blog-gallery-json" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono outline-none focus:border-brand-700" placeholder='["/events/kanniya/kanniya_1.jpg", "/events/kanniya/kanniya_2.jpg"]' onchange="syncGalleryFromJsonInput()"></textarea>
          </div>
        </div>

        <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
          <button type="button" onclick="closeBlogModal()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-700 text-white text-xs font-bold hover:bg-brand-800 shadow-md shadow-brand-700/20">Save Blog Post</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Gallery Upload Modal -->
  <div id="gallery-upload-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full border border-slate-200 p-6 sm:p-8 flex flex-col">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <h3 id="gallery-modal-title" class="text-lg font-bold text-slate-900">Upload Gallery Photo</h3>
        <button onclick="closeGalleryModal()" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="gallery-form" onsubmit="handleSaveGallery(event)" class="space-y-4">
        <input type="hidden" id="gallery-id" value="0">
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Select Photo File / URL</label>
          <div class="flex gap-2">
            <input type="text" id="gallery-src" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="/street_drama_01.jpg or upload">
            <label class="px-4 py-2.5 rounded-xl bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold cursor-pointer flex items-center gap-1.5 shrink-0 shadow-md shadow-brand-700/20">
              <i data-lucide="upload" class="w-4 h-4"></i>
              <span>Upload</span>
              <input type="file" accept="image/*" class="hidden" onchange="uploadSingleImage(this, 'gallery-src')">
            </label>
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Alt Text / Caption</label>
          <input type="text" id="gallery-alt" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="e.g. போதைப்பொருள் விழிப்புணர்வு வீதி நாடகம்">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Category</label>
            <select id="gallery-category" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
              <option value="கல்வி (Education)">கல்வி (Education)</option>
              <option value="விழிப்புணர்வு (Awareness)">விழிப்புணர்வு (Awareness)</option>
              <option value="சமூகம் (Community)">சமூகம் (Community)</option>
              <option value="General">General</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Layout Grid Span</label>
            <select id="gallery-span" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
              <option value="normal">Normal (1x1)</option>
              <option value="wide">Wide (2x1)</option>
              <option value="tall">Tall (1x2)</option>
            </select>
          </div>
        </div>
        <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
          <button type="button" onclick="closeGalleryModal()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-700 text-white text-xs font-bold hover:bg-brand-800 shadow-md shadow-brand-700/20">Save Photo</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Program Modal -->
  <div id="program-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full border border-slate-200 p-6 sm:p-8 flex flex-col">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <h3 id="program-modal-title" class="text-lg font-bold text-slate-900">Create / Edit Program</h3>
        <button onclick="closeProgramModal()" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="program-form" onsubmit="handleSaveProgram(event)" class="space-y-4">
        <input type="hidden" id="program-id" value="0">
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Program Title</label>
          <input type="text" id="program-title" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="Program title">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Tag / Category</label>
            <input type="text" id="program-tag" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="கல்வி (Education)">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Status</label>
            <select id="program-status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
              <option value="ongoing">Ongoing</option>
              <option value="completed">Completed</option>
              <option value="upcoming">Upcoming</option>
            </select>
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Location</label>
          <input type="text" id="program-location" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="e.g. R/ EMB Hayes தமிழ் மகா வித்தியாலயம்">
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Image URL</label>
          <div class="flex gap-2">
            <input type="text" id="program-image" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="/seminar_maths_hayes.jpg">
            <label class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer flex items-center gap-1.5 shrink-0">
              <i data-lucide="upload" class="w-4 h-4"></i>
              <span>Upload</span>
              <input type="file" accept="image/*" class="hidden" onchange="uploadSingleImage(this, 'program-image')">
            </label>
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Description</label>
          <textarea id="program-desc" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="Program overview"></textarea>
        </div>
        <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
          <button type="button" onclick="closeProgramModal()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-700 text-white text-xs font-bold hover:bg-brand-800 shadow-md shadow-brand-700/20">Save Program</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Impact Stat Modal -->
  <div id="stat-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full border border-slate-200 p-6 sm:p-8 flex flex-col">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <h3 id="stat-modal-title" class="text-lg font-bold text-slate-900">Create / Edit Impact Stat</h3>
        <button onclick="closeStatModal()" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="stat-form" onsubmit="handleSaveStat(event)" class="space-y-4">
        <input type="hidden" id="stat-id" value="0">
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Metric Key (Unique ID)</label>
          <input type="text" id="stat-key" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="e.g. students, villages">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Label (English)</label>
            <input type="text" id="stat-label-en" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="e.g. Lives Impacted">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Label (Tamil)</label>
            <input type="text" id="stat-label-ta" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="பயனடைந்தோர்">
          </div>
        </div>
        <div class="grid grid-cols-3 gap-3">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Number</label>
            <input type="number" id="stat-value" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="5000">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Prefix</label>
            <input type="text" id="stat-prefix" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Suffix</label>
            <input type="text" id="stat-suffix" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" value="+">
          </div>
        </div>
        <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
          <button type="button" onclick="closeStatModal()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-700 text-white text-xs font-bold hover:bg-brand-800 shadow-md shadow-brand-700/20">Save Stat</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Team Member Modal -->
  <div id="team-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-lg w-full border border-slate-200 p-6 sm:p-8 flex flex-col">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <h3 id="team-modal-title" class="text-lg font-bold text-slate-900">Create / Edit Team Member</h3>
        <button onclick="closeTeamModal()" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="team-form" onsubmit="handleSaveTeam(event)" class="space-y-4">
        <input type="hidden" id="team-id" value="0">
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Full Name</label>
          <input type="text" id="team-name" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="Name">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Role (English)</label>
            <input type="text" id="team-role-en" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="e.g. Director">
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Role (Tamil)</label>
            <input type="text" id="team-role-ta" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="பணிப்பாளர்">
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Photo URL</label>
          <div class="flex gap-2">
            <input type="text" id="team-photo" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="/founder_new.jpg">
            <label class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer flex items-center gap-1.5 shrink-0">
              <i data-lucide="upload" class="w-4 h-4"></i>
              <span>Upload</span>
              <input type="file" accept="image/*" class="hidden" onchange="uploadSingleImage(this, 'team-photo')">
            </label>
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Short Bio</label>
          <textarea id="team-bio" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="Bio description"></textarea>
        </div>
        <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
          <button type="button" onclick="closeTeamModal()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-700 text-white text-xs font-bold hover:bg-brand-800 shadow-md shadow-brand-700/20">Save Member</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Document Modal -->
  <div id="document-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full border border-slate-200 p-6 sm:p-8 flex flex-col">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <h3 id="document-modal-title" class="text-lg font-bold text-slate-900">Add Transparency Document</h3>
        <button onclick="closeDocumentModal()" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="document-form" onsubmit="handleSaveDocument(event)" class="space-y-4">
        <input type="hidden" id="document-id" value="0">
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Document Title</label>
          <input type="text" id="document-title" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="e.g. Annual Audit Report 2025">
        </div>
        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Category</label>
            <select id="document-category" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
              <option value="Audit Report">Audit Report</option>
              <option value="Financial Report">Financial Report</option>
              <option value="Constitution">Constitution</option>
              <option value="Legal">Legal</option>
              <option value="Annual Report">Annual Report</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Year</label>
            <input type="text" id="document-year" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" value="2026">
          </div>
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">PDF File URL</label>
          <input type="text" id="document-file" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="/uploads/documents/report.pdf">
        </div>
        <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
          <button type="button" onclick="closeDocumentModal()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-700 text-white text-xs font-bold hover:bg-brand-800 shadow-md shadow-brand-700/20">Save Document</button>
        </div>
      </form>
    </div>
  </div>

  <!-- User Account Modal -->
  <div id="user-modal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-sm p-4 flex items-center justify-center">
    <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full border border-slate-200 p-6 sm:p-8 flex flex-col">
      <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-4">
        <h3 id="user-modal-title" class="text-lg font-bold text-slate-900">Add / Edit User</h3>
        <button onclick="closeUserModal()" class="p-1 text-slate-400 hover:text-slate-700 rounded-lg">
          <i data-lucide="x" class="w-5 h-5"></i>
        </button>
      </div>
      <form id="user-form" onsubmit="handleSaveUser(event)" class="space-y-4">
        <input type="hidden" id="user-id" value="0">
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Username</label>
          <input type="text" id="user-username" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="username">
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Email Address</label>
          <input type="email" id="user-email" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="user@example.com">
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Password (Leave blank to keep unchanged)</label>
          <input type="password" id="user-password" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700" placeholder="••••••••">
        </div>
        <div>
          <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Role</label>
          <select id="user-role" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:border-brand-700">
            <option value="admin">Administrator (Full Access)</option>
            <option value="editor">Editor (Can edit content)</option>
            <option value="contributor">Contributor (Can submit drafts)</option>
          </select>
        </div>
        <div class="pt-4 flex justify-end gap-3 border-t border-slate-100">
          <button type="button" onclick="closeUserModal()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-50">Cancel</button>
          <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-700 text-white text-xs font-bold hover:bg-brand-800 shadow-md shadow-brand-700/20">Save User</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Toast Notification Container -->
  <div id="toast-container" class="fixed bottom-6 right-6 z-50 space-y-2 pointer-events-none"></div>

  <!-- Client-side Admin Logic -->
  <script>
    // State Store
    let siteData = null;
    let quill = null;
    let currentBlogGallery = [];
    let csrfToken = "<?php echo htmlspecialchars($csrfToken); ?>";
    let currentUser = <?php echo json_encode($currentUser); ?>;

    document.addEventListener('DOMContentLoaded', () => {
      lucide.createIcons();

      // Initialize Quill
      if (document.getElementById('blog-quill-editor')) {
        quill = new Quill('#blog-quill-editor', {
          theme: 'snow',
          modules: {
            toolbar: [
              [{ 'header': [1, 2, 3, false] }],
              ['bold', 'italic', 'underline', 'strike'],
              [{ 'list': 'ordered'}, { 'list': 'bullet' }],
              ['blockquote', 'code-block'],
              ['link', 'image', 'video'],
              ['clean']
            ]
          }
        });

        // Intercept Quill image click to upload file directly to server & insert clean WebP URL
        quill.getModule('toolbar').addHandler('image', () => {
          const fileInput = document.createElement('input');
          fileInput.setAttribute('type', 'file');
          fileInput.setAttribute('accept', 'image/*');
          fileInput.click();
          fileInput.onchange = async () => {
            if (!fileInput.files || !fileInput.files[0]) return;
            const file = fileInput.files[0];
            const fd = new FormData();
            fd.append('file', file);
            fd.append('type', 'image');
            try {
              showToast('Uploading image into blog content...', 'info');
              const res = await apiCall('upload_file', fd, true);
              if (res.success && res.url) {
                const range = quill.getSelection(true) || { index: quill.getLength() };
                quill.insertEmbed(range.index, 'image', res.url);
                quill.setSelection(range.index + 1);
                showToast('Image inserted into content!', 'success');
              }
            } catch (err) {
              showToast('Image upload failed: ' + err.message, 'error');
            }
          };
        });
      }

      if (currentUser) {
        loadSiteContent();
      }
    });

    // -------------------------------------------------------------
    // API HELPERS
    // -------------------------------------------------------------
    // API CALL HELPER
    // -------------------------------------------------------------
    async function apiCall(action, data = null, isFormData = false) {
      let actionName = action;
      let extraQuery = '';
      if (action.includes('?')) {
        const parts = action.split('?');
        actionName = parts[0];
        extraQuery = '&' + parts[1];
      }
      const url = `/api/?action=${encodeURIComponent(actionName)}${extraQuery}`;
      const headers = { 'X-CSRF-TOKEN': csrfToken };

      let body = data;
      if (data && !isFormData) {
        if (typeof data === 'object' && !(data instanceof FormData)) {
          data.csrf_token = csrfToken;
        }
        headers['Content-Type'] = 'application/x-www-form-urlencoded';
        body = new URLSearchParams(data).toString();
      } else if (data && isFormData && data instanceof FormData) {
        data.append('csrf_token', csrfToken);
      }

      const res = await fetch(url, {
        method: data ? 'POST' : 'GET',
        headers,
        body
      });

      const json = await res.json();
      if (!res.ok) {
        throw new Error(json.error || 'API call failed');
      }
      return json;
    }

    // -------------------------------------------------------------
    // AUTHENTICATION
    // -------------------------------------------------------------
    async function handleLogin(e) {
      e.preventDefault();
      const errBox = document.getElementById('login-error');
      const errText = document.getElementById('login-error-text');
      errBox.classList.add('hidden');

      const username = document.getElementById('login-username').value.trim();
      const password = document.getElementById('login-password').value;
      const totpCode = document.getElementById('login-totp').value.trim();

      try {
        const res = await apiCall('login', { username, password, totp_code: totpCode });
        if (res.require_2fa) {
          document.getElementById('totp-group').classList.remove('hidden');
          showToast('Please enter your 6-digit 2FA code', 'info');
          return;
        }

        if (res.success) {
          currentUser = res.user;
          csrfToken = res.csrf_token;
          document.getElementById('login-view').classList.add('hidden');
          document.getElementById('app-view').classList.remove('hidden');
          document.getElementById('user-display-name').textContent = currentUser.username;
          document.getElementById('user-display-role').textContent = currentUser.role;
          document.getElementById('user-avatar-initial').textContent = currentUser.username.charAt(0).toUpperCase();
          loadSiteContent();
          showToast('Welcome back, ' + currentUser.username + '!', 'success');
        }
      } catch (err) {
        errBox.classList.remove('hidden');
        errText.textContent = err.message;
      }
    }

    async function handleLogout() {
      try {
        await apiCall('logout', {});
        window.location.reload();
      } catch (err) {
        window.location.reload();
      }
    }

    // -------------------------------------------------------------
    // DATA LOADING & TAB SWITCHING
    // -------------------------------------------------------------
    async function loadSiteContent() {
      try {
        siteData = await apiCall('get_content');
        renderDashboard();
        renderBlogTable();
        renderPrograms();
        renderGallery();
        renderStats();
        renderTeam();
        renderDocuments();
        loadSubmissions();
        loadSubscribers();
        loadDonations();
        populateSettingsForm();
        loadUsers();
      } catch (err) {
        showToast('Error loading content: ' + err.message, 'error');
      }
    }

    function switchTab(tabId) {
      document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('hidden'));
      document.querySelectorAll('.tab-btn').forEach(b => {
        b.classList.remove('bg-slate-900', 'text-white');
        b.classList.add('text-slate-300');
      });

      const pane = document.getElementById(`tab-pane-${tabId}`);
      if (pane) pane.classList.remove('hidden');

      const btn = document.querySelector(`.tab-btn[data-tab="${tabId}"]`);
      if (btn) {
        btn.classList.add('bg-slate-900', 'text-white');
        btn.classList.remove('text-slate-300');
      }

      const titles = {
        dashboard: 'Dashboard Overview',
        blog: 'Blog Posts & Event Reports',
        programs: 'Programs & Initiatives',
        gallery: 'Gallery & Media Manager',
        stats: 'Impact Numbers & Statistics',
        team: 'Team & Leadership',
        documents: 'Transparency Documents',
        submissions: 'Contact & Volunteer Inquiries',
        subscribers: 'Newsletter Subscribers',
        donations: 'Donations & Contribution Slips',
        settings: 'Sitewide Texts & Layout Controls',
        seo: 'SEO & Social Sharing Metadata',
        users: 'Security, 2FA & User Roles',
        backup: 'Backup & Disaster Recovery'
      };
      document.getElementById('tab-title').textContent = titles[tabId] || 'Admin Portal';
      lucide.createIcons();
    }

    function toggleMobileSidebar() {
      const sidebar = document.getElementById('sidebar');
      sidebar.classList.toggle('hidden');
    }

    // -------------------------------------------------------------
    // RENDER MODULES
    // -------------------------------------------------------------
    function renderDashboard() {
      if (!siteData) return;
      document.getElementById('stat-count-blogs').textContent = siteData.blogPosts ? siteData.blogPosts.length : 0;
      document.getElementById('stat-count-programs').textContent = siteData.programs ? siteData.programs.length : 0;
      document.getElementById('stat-count-gallery').textContent = siteData.gallery ? siteData.gallery.length : 0;
    }

    function renderBlogTable() {
      const tbody = document.getElementById('blog-table-body');
      if (!tbody || !siteData.blogPosts) return;

      if (siteData.blogPosts.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="py-6 text-center text-slate-400">No blog posts found. Click "Create New Post" to start.</td></tr>';
        return;
      }

      tbody.innerHTML = siteData.blogPosts.map(p => `
        <tr class="hover:bg-slate-50 transition">
          <td class="py-3 px-5">
            <img src="${p.image || '/hero_bg_2.jpg'}" class="w-12 h-9 object-cover rounded-lg shadow-sm border border-slate-200">
          </td>
          <td class="py-3 px-5 font-semibold text-slate-800 max-w-xs truncate">${p.title}</td>
          <td class="py-3 px-5"><span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">${p.category}</span></td>
          <td class="py-3 px-5 text-xs text-slate-500">${p.date || 'Recent'}</td>
          <td class="py-3 px-5">
            <span class="px-2.5 py-1 rounded-full text-xs font-bold ${p.status === 'published' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}">
              ${p.status || 'published'}
            </span>
          </td>
          <td class="py-3 px-5 text-right space-x-2">
            <button onclick="editBlog(${p.id})" class="p-1.5 text-slate-500 hover:text-brand-700 transition" title="Edit"><i data-lucide="edit-2" class="w-4 h-4"></i></button>
            <button onclick="deleteBlog(${p.id})" class="p-1.5 text-slate-500 hover:text-red-600 transition" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
          </td>
        </tr>
      `).join('');
      lucide.createIcons();
    }

    // -------------------------------------------------------------
    // BLOG GALLERY & FEATURED IMAGE HELPERS
    // -------------------------------------------------------------
    function updateFeaturedImagePreview(url) {
      const container = document.getElementById('blog-featured-preview-container');
      const img = document.getElementById('blog-featured-preview');
      const name = document.getElementById('blog-featured-preview-name');
      if (!container || !img) return;

      if (url && url.trim()) {
        img.src = url.trim();
        if (name) name.textContent = url.split('/').pop() || 'Front Image';
        container.classList.remove('hidden');
      } else {
        container.classList.add('hidden');
      }
    }

    function clearFeaturedImage() {
      document.getElementById('blog-featured-image').value = '';
      updateFeaturedImagePreview('');
    }

    function setBlogGallery(gallery) {
      if (Array.isArray(gallery)) {
        currentBlogGallery = [...gallery];
      } else if (typeof gallery === 'string' && gallery.trim().startsWith('[')) {
        try {
          currentBlogGallery = JSON.parse(gallery);
        } catch(e) {
          currentBlogGallery = [];
        }
      } else if (typeof gallery === 'string' && gallery.trim().length > 0) {
        currentBlogGallery = gallery.split(',').map(s => s.trim()).filter(Boolean);
      } else {
        currentBlogGallery = [];
      }
      syncGalleryState();
    }

    function syncGalleryState() {
      const jsonEl = document.getElementById('blog-gallery-json');
      if (jsonEl) {
        jsonEl.value = JSON.stringify(currentBlogGallery);
      }
      const countEl = document.getElementById('blog-gallery-count');
      if (countEl) {
        countEl.textContent = `${currentBlogGallery.length} photo${currentBlogGallery.length === 1 ? '' : 's'}`;
      }
      renderBlogGalleryThumbnails();
    }

    function renderBlogGalleryThumbnails() {
      const container = document.getElementById('blog-gallery-thumbnails');
      if (!container) return;

      if (currentBlogGallery.length === 0) {
        container.innerHTML = `
          <div class="col-span-full py-6 text-center text-slate-400 text-xs">
            <i data-lucide="images" class="w-8 h-8 mx-auto mb-1 text-slate-300"></i>
            No event photos uploaded yet. Click <strong>Upload Other Images</strong> to select event photos.
          </div>
        `;
        lucide.createIcons();
        return;
      }

      container.innerHTML = currentBlogGallery.map((url, idx) => `
        <div class="group relative aspect-[4/3] rounded-xl overflow-hidden bg-slate-200 border border-slate-300 shadow-xs">
          <img src="${url}" alt="Photo ${idx+1}" class="w-full h-full object-cover">
          <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center gap-1">
            <button type="button" onclick="removeBlogGalleryPhoto(${idx})" class="p-1.5 rounded-lg bg-red-600 text-white hover:bg-red-700 transition" title="Delete photo">
              <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
            </button>
          </div>
          <span class="absolute bottom-1 right-1 px-1.5 py-0.5 rounded bg-black/60 text-[9px] text-white font-bold pointer-events-none">
            ${idx + 1}
          </span>
        </div>
      `).join('');
      lucide.createIcons();
    }

    function removeBlogGalleryPhoto(index) {
      currentBlogGallery.splice(index, 1);
      syncGalleryState();
    }

    function promptAddGalleryUrl() {
      const url = prompt('Enter image URL or path (e.g. /uploads/images/... or https://...):');
      if (url && url.trim()) {
        currentBlogGallery.push(url.trim());
        syncGalleryState();
      }
    }

    function toggleGalleryJsonView() {
      const c = document.getElementById('blog-gallery-json-container');
      if (c) c.classList.toggle('hidden');
    }

    function syncGalleryFromJsonInput() {
      const val = document.getElementById('blog-gallery-json').value;
      setBlogGallery(val);
    }

    async function handleBlogGalleryUpload(input) {
      if (!input.files || input.files.length === 0) return;
      const files = Array.from(input.files);
      const total = files.length;
      const progressDiv = document.getElementById('blog-gallery-progress');
      const progressText = document.getElementById('blog-gallery-progress-text');

      if (progressDiv) progressDiv.classList.remove('hidden');

      let completed = 0;
      for (let i = 0; i < total; i++) {
        const file = files[i];
        if (progressText) {
          progressText.textContent = `Uploading photo ${i + 1} of ${total} (${file.name})...`;
        }
        const fd = new FormData();
        fd.append('file', file);
        fd.append('type', 'image');

        try {
          const res = await apiCall('upload_file', fd, true);
          if (res.success && res.url) {
            currentBlogGallery.push(res.url);
            syncGalleryState();
            completed++;
          }
        } catch (err) {
          showToast(`Error uploading ${file.name}: ${err.message}`, 'error');
        }
      }

      if (progressDiv) progressDiv.classList.add('hidden');
      input.value = '';
      if (completed > 0) {
        showToast(`Uploaded and added ${completed} event photos to gallery!`, 'success');
      }
    }

    function openBlogModal(post = null) {
      document.getElementById('blog-modal').classList.remove('hidden');
      document.getElementById('blog-modal-title').textContent = post ? 'Edit Blog Post' : 'Create New Blog Post';
      document.getElementById('blog-id').value = post ? post.id : '0';
      document.getElementById('blog-title').value = post ? post.title : '';
      document.getElementById('blog-category').value = post ? post.category : 'கல்வி (Education)';
      document.getElementById('blog-date').value = post ? post.date : '';
      document.getElementById('blog-readtime').value = post ? post.readTime : '3 min';
      document.getElementById('blog-status').value = post ? (post.status || 'published') : 'published';
      
      const featImg = post ? (post.image || post.featured_image || '') : '';
      document.getElementById('blog-featured-image').value = featImg;
      updateFeaturedImagePreview(featImg);

      document.getElementById('blog-excerpt').value = post ? post.excerpt : '';
      setBlogGallery(post && post.gallery ? post.gallery : []);

      if (quill) {
        quill.root.innerHTML = post ? (post.content || '') : '';
      }
      lucide.createIcons();
    }

    function closeBlogModal() {
      document.getElementById('blog-modal').classList.add('hidden');
    }

    function editBlog(id) {
      const post = siteData.blogPosts.find(p => String(p.id) === String(id));
      if (post) openBlogModal(post);
    }

    async function deleteBlog(id) {
      if (!confirm('Are you sure you want to permanently delete this blog post?')) return;
      try {
        await apiCall('delete_blog_post', { id });
        showToast('Blog post deleted', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    async function handleSaveBlog(e) {
      e.preventDefault();
      const id = document.getElementById('blog-id').value;
      const title = document.getElementById('blog-title').value.trim();
      const category = document.getElementById('blog-category').value;
      const date = document.getElementById('blog-date').value.trim();
      const read_time = document.getElementById('blog-readtime').value.trim();
      const status = document.getElementById('blog-status').value;
      const featured_image = document.getElementById('blog-featured-image').value.trim();
      const excerpt = document.getElementById('blog-excerpt').value.trim();
      const gallery_json = JSON.stringify(currentBlogGallery);
      const content_html = quill ? quill.root.innerHTML : '';

      try {
        await apiCall('save_blog_post', {
          id, title, category, date, read_time, status, featured_image, excerpt, gallery_json, content_html
        });
        closeBlogModal();
        showToast('Blog post saved successfully!', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // -------------------------------------------------------------
    // PROGRAMS MODULE
    // -------------------------------------------------------------
    function renderPrograms() {
      const grid = document.getElementById('programs-grid');
      if (!grid || !siteData.programs) return;

      grid.innerHTML = siteData.programs.map(p => `
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
          <img src="${p.image || '/hero_bg_3.jpg'}" class="w-full h-44 object-cover">
          <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
            <div>
              <span class="text-[10px] font-bold uppercase tracking-wider px-2.5 py-1 rounded-full bg-brand-50 text-brand-700">${p.tag || 'General'}</span>
              <h3 class="font-bold text-base text-slate-900 mt-2">${p.title}</h3>
              <p class="text-xs text-slate-500 mt-1 line-clamp-2">${p.description}</p>
            </div>
            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
              <span>Status: <strong class="capitalize text-slate-700">${p.status}</strong></span>
              <button onclick="deleteProgram(${p.id})" class="text-red-500 hover:text-red-700 font-semibold">Delete</button>
            </div>
          </div>
        </div>
      `).join('');
      lucide.createIcons();
    }

    async function deleteProgram(id) {
      if (!confirm('Delete this program?')) return;
      try {
        await apiCall('delete_program', { id });
        showToast('Program deleted', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // -------------------------------------------------------------
    // GALLERY MODULE
    // -------------------------------------------------------------
    function renderGallery() {
      const grid = document.getElementById('gallery-items-grid');
      if (!grid || !siteData.gallery) return;

      grid.innerHTML = siteData.gallery.map(g => `
        <div class="relative group rounded-xl overflow-hidden bg-slate-100 aspect-video shadow-sm border border-slate-200">
          <img src="${g.src}" class="w-full h-full object-cover">
          <div class="absolute inset-0 bg-slate-950/60 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-2">
            <button onclick="deleteGalleryItem(${g.id})" class="p-2 rounded-full bg-red-600 text-white hover:bg-red-700" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
          </div>
          <span class="absolute bottom-1 left-1 text-[9px] font-bold px-1.5 py-0.5 rounded bg-black/60 text-white truncate max-w-[85%]">${g.category || 'Photo'}</span>
        </div>
      `).join('');
      lucide.createIcons();
    }

    async function deleteGalleryItem(id) {
      if (!confirm('Delete this photo from gallery?')) return;
      try {
        await apiCall('delete_gallery_item', { id });
        showToast('Photo removed', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // -------------------------------------------------------------
    // IMPACT NUMBERS MODULE
    // -------------------------------------------------------------
    function renderStats() {
      const grid = document.getElementById('stats-grid');
      if (!grid || !siteData.stats) return;

      grid.innerHTML = siteData.stats.map(s => `
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-3">
          <div class="flex items-center justify-between">
            <span class="text-xs font-bold text-slate-400 uppercase">${s.label_en}</span>
            <button onclick="deleteStat(${s.id})" class="text-slate-300 hover:text-red-500"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
          </div>
          <div class="text-3xl font-extrabold text-slate-900">${s.prefix || ''}${s.value}${s.suffix || '+'}</div>
          <p class="text-xs text-slate-500">${s.label_ta || ''}</p>
        </div>
      `).join('');
      lucide.createIcons();
    }

    async function deleteStat(id) {
      if (!confirm('Delete this metric?')) return;
      try {
        await apiCall('delete_stat', { id });
        showToast('Metric deleted', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // -------------------------------------------------------------
    // TEAM MODULE
    // -------------------------------------------------------------
    function renderTeam() {
      const grid = document.getElementById('team-grid');
      if (!grid || !siteData.team) return;

      grid.innerHTML = siteData.team.map(t => `
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
          <img src="${t.image || '/founder_new.jpg'}" class="w-16 h-16 rounded-full object-cover border-2 border-brand-700">
          <div class="flex-1 min-w-0">
            <h4 class="font-bold text-sm text-slate-900 truncate">${t.name}</h4>
            <p class="text-xs text-brand-700 font-medium truncate">${t.role_en}</p>
            <p class="text-[11px] text-slate-400 truncate">${t.role_ta || ''}</p>
          </div>
          <button onclick="deleteTeamMember(${t.id})" class="text-slate-400 hover:text-red-500"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
        </div>
      `).join('');
      lucide.createIcons();
    }

    async function deleteTeamMember(id) {
      if (!confirm('Delete this team member?')) return;
      try {
        await apiCall('delete_team_member', { id });
        showToast('Member deleted', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // -------------------------------------------------------------
    // DOCUMENTS MODULE
    // -------------------------------------------------------------
    function renderDocuments() {
      const tbody = document.getElementById('documents-table-body');
      if (!tbody || !siteData.documents) return;

      tbody.innerHTML = siteData.documents.map(d => `
        <tr class="hover:bg-slate-50 transition">
          <td class="py-3 px-5 font-semibold text-slate-800 flex items-center gap-2">
            <i data-lucide="file" class="w-4 h-4 text-red-500"></i>
            <span>${d.title}</span>
          </td>
          <td class="py-3 px-5 text-xs text-slate-500">${d.category}</td>
          <td class="py-3 px-5 text-xs text-slate-500">${d.published_year}</td>
          <td class="py-3 px-5 text-xs font-mono text-slate-500">${d.file_size}</td>
          <td class="py-3 px-5 text-right space-x-2">
            <a href="${d.file_path}" target="_blank" class="p-1 text-slate-400 hover:text-slate-700" title="View"><i data-lucide="external-link" class="w-4 h-4"></i></a>
            <button onclick="deleteDocument(${d.id})" class="p-1 text-slate-400 hover:text-red-500" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
          </td>
        </tr>
      `).join('');
      lucide.createIcons();
    }

    async function deleteDocument(id) {
      if (!confirm('Delete this document?')) return;
      try {
        await apiCall('delete_document', { id });
        showToast('Document deleted', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // -------------------------------------------------------------
    // SUBMISSIONS & SUBSCRIBERS
    // -------------------------------------------------------------
    async function loadSubmissions() {
      try {
        const subs = await apiCall('get_submissions');
        const unreadCount = subs.filter(s => s.status === 'unread').length;
        const badge = document.getElementById('unread-inquiries-badge');
        if (unreadCount > 0) {
          badge.textContent = unreadCount;
          badge.classList.remove('hidden');
        } else {
          badge.classList.add('hidden');
        }
        document.getElementById('stat-count-inquiries').textContent = subs.length;

        const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));

        // Dashboard table
        const dBody = document.getElementById('dashboard-recent-inquiries-body');
        if (dBody) {
          dBody.innerHTML = subs.slice(0, 5).map(s => `
            <tr>
              <td class="py-3 px-5 font-semibold text-slate-800">${esc(s.name)}</td>
              <td class="py-3 px-5 text-xs text-slate-500">${esc(s.email)}</td>
              <td class="py-3 px-5 text-xs text-slate-600 truncate max-w-xs">${esc(s.subject || s.message)}</td>
              <td class="py-3 px-5 text-xs text-slate-400">${esc((s.submitted_at || '').substring(0, 10))}</td>
              <td class="py-3 px-5">
                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${s.status === 'unread' ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-600'}">
                  ${esc(s.status)}
                </span>
              </td>
            </tr>
          `).join('') || '<tr><td colspan="5" class="py-4 text-center text-slate-400">No inquiries yet.</td></tr>';
        }

        // Main table
        const sBody = document.getElementById('submissions-table-body');
        if (sBody) {
          sBody.innerHTML = subs.map(s => `
            <tr class="hover:bg-slate-50 transition ${s.status === 'unread' ? 'font-semibold text-slate-900 bg-rose-50/20' : ''}">
              <td class="py-3 px-5 uppercase text-[10px] font-bold tracking-wider text-slate-400">${esc(s.form_type)}</td>
              <td class="py-3 px-5">
                <div>${esc(s.name)}</div>
                <div class="text-xs text-slate-400 font-normal">${esc(s.email)} | ${esc(s.phone || 'No phone')}</div>
              </td>
              <td class="py-3 px-5 max-w-sm text-xs text-slate-600">
                <div class="font-bold text-slate-800">${esc(s.subject)}</div>
                <div class="mt-0.5 text-slate-500">${esc(s.message)}</div>
              </td>
              <td class="py-3 px-5 text-xs text-slate-400">${esc(s.submitted_at)}</td>
              <td class="py-3 px-5 text-right space-x-2">
                ${s.status === 'unread' ? `<button onclick="markSubmissionRead(${Number(s.id)})" class="px-2 py-1 rounded bg-slate-100 hover:bg-slate-200 text-xs text-slate-700">Mark Read</button>` : ''}
                <button onclick="deleteSubmission(${Number(s.id)})" class="p-1 text-slate-400 hover:text-red-500"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
              </td>
            </tr>
          `).join('');
          lucide.createIcons();
        }
      } catch (err) {}
    }

    async function markSubmissionRead(id) {
      await apiCall('mark_submission_read', { id });
      loadSubmissions();
    }

    async function deleteSubmission(id) {
      if (!confirm('Delete this inquiry?')) return;
      await apiCall('delete_submission', { id });
      loadSubmissions();
    }

    async function loadSubscribers() {
      try {
        const subs = await apiCall('get_subscribers');
        const body = document.getElementById('subscribers-table-body');
        if (!body) return;
        const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
        body.innerHTML = subs.map(s => `
          <tr class="hover:bg-slate-50 transition">
            <td class="py-3 px-5 font-semibold text-slate-800">${esc(s.email)}</td>
            <td class="py-3 px-5 text-xs text-slate-500">${esc(s.subscribed_at)}</td>
            <td class="py-3 px-5"><span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-700">Active</span></td>
          </tr>
        `).join('') || '<tr><td colspan="3" class="py-4 text-center text-slate-400">No subscribers yet.</td></tr>';
      } catch (err) {}
    }

    async function loadDonations() {
      try {
        const dons = await apiCall('get_donations');
        const body = document.getElementById('donations-table-body');
        if (!body) return;
        const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (ch) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ch]));
        body.innerHTML = dons.map(d => `
          <tr class="hover:bg-slate-50 transition">
            <td class="py-3 px-5 font-mono text-xs font-bold text-brand-700">${esc(d.transaction_ref)}</td>
            <td class="py-3 px-5">
              <div class="font-bold text-slate-800">${esc(d.donor_name)}</div>
              <div class="text-xs text-slate-400">${esc(d.donor_email)}</div>
            </td>
            <td class="py-3 px-5 font-bold text-slate-900">${esc(d.currency)} ${esc(d.amount)}</td>
            <td class="py-3 px-5 text-xs uppercase text-slate-500">${esc(d.payment_method)}</td>
            <td class="py-3 px-5">
              <span class="px-2.5 py-0.5 rounded-full text-xs font-bold ${d.status === 'completed' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'}">
                ${esc(d.status)}
              </span>
            </td>
            <td class="py-3 px-5 text-right">
              ${d.status === 'pending' ? `<button onclick="updateDonationStatus(${Number(d.id)}, 'completed')" class="px-2.5 py-1 rounded-lg bg-emerald-600 text-white text-xs font-bold">Approve</button>` : ''}
            </td>
          </tr>
        `).join('') || '<tr><td colspan="6" class="py-4 text-center text-slate-400">No donation transactions yet.</td></tr>';
      } catch (err) {}
    }

    async function updateDonationStatus(id, status) {
      await apiCall('update_donation_status', { id, status });
      loadDonations();
      showToast('Donation status updated', 'success');
    }

    // -------------------------------------------------------------
    // SETTINGS FORM POPULATION & SAVE
    // -------------------------------------------------------------
    function populateSettingsForm() {
      if (!siteData || !siteData.settings) return;
      const s = siteData.settings;

      if (s.announcement_banner) {
        document.getElementById('setting-banner-enabled').checked = Boolean(s.announcement_banner.enabled);
        document.getElementById('setting-banner-text').value = s.announcement_banner.text || '';
        document.getElementById('setting-banner-link').value = s.announcement_banner.link || '';
      }

      if (s.taglines && s.taglines.length >= 3) {
        document.getElementById('setting-tagline-ta').value = s.taglines[0].text || '';
        document.getElementById('setting-tagline-si').value = s.taglines[1].text || '';
        document.getElementById('setting-tagline-en').value = s.taglines[2].text || '';
      }

      document.getElementById('setting-mission-title').value = s.mission_title || '';
      document.getElementById('setting-mission-text').value = s.mission_text || '';
      document.getElementById('setting-founder-quote').value = s.founder_quote || '';
      document.getElementById('setting-founder-name').value = s.founder_name || '';
      document.getElementById('setting-founder-title').value = s.founder_title || '';

      if (s.contact_details) {
        document.getElementById('setting-contact-email').value = s.contact_details.email || '';
        document.getElementById('setting-contact-phone').value = s.contact_details.phone || '';
        document.getElementById('setting-contact-address').value = s.contact_details.address || '';
        document.getElementById('setting-contact-hours').value = s.contact_details.office_hours || '';
      }

      if (s.seo_defaults) {
        document.getElementById('setting-seo-title').value = s.seo_defaults.meta_title || '';
        document.getElementById('setting-seo-desc').value = s.seo_defaults.meta_description || '';
        document.getElementById('setting-seo-keywords').value = s.seo_defaults.keywords || '';
        document.getElementById('setting-seo-og').value = s.seo_defaults.og_image || '';
      }

      if (s.secret_admin_slug) {
        document.getElementById('setting-secret-slug').value = s.secret_admin_slug;
      }
    }

    async function saveSiteSettings(e) {
      e.preventDefault();
      const updatedSettings = {
        announcement_banner: {
          enabled: document.getElementById('setting-banner-enabled').checked,
          text: document.getElementById('setting-banner-text').value.trim(),
          link: document.getElementById('setting-banner-link').value.trim(),
          bg_color: '#ce112d',
          text_color: '#ffffff'
        },
        taglines: [
          { text: document.getElementById('setting-tagline-ta').value.trim(), lang: 'Tamil' },
          { text: document.getElementById('setting-tagline-si').value.trim(), lang: 'Sinhala' },
          { text: document.getElementById('setting-tagline-en').value.trim(), lang: 'English' }
        ],
        mission_title: document.getElementById('setting-mission-title').value.trim(),
        mission_text: document.getElementById('setting-mission-text').value.trim(),
        founder_quote: document.getElementById('setting-founder-quote').value.trim(),
        founder_name: document.getElementById('setting-founder-name').value.trim(),
        founder_title: document.getElementById('setting-founder-title').value.trim(),
        contact_details: {
          email: document.getElementById('setting-contact-email').value.trim(),
          phone: document.getElementById('setting-contact-phone').value.trim(),
          address: document.getElementById('setting-contact-address').value.trim(),
          office_hours: document.getElementById('setting-contact-hours').value.trim(),
          map_url: 'https://maps.google.com'
        }
      };

      try {
        await apiCall('save_settings', { settings: JSON.stringify(updatedSettings) });
        showToast('All site texts and banner saved successfully!', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    async function saveSeoSettings(e) {
      e.preventDefault();
      const seo = {
        meta_title: document.getElementById('setting-seo-title').value.trim(),
        meta_description: document.getElementById('setting-seo-desc').value.trim(),
        keywords: document.getElementById('setting-seo-keywords').value.trim(),
        og_image: document.getElementById('setting-seo-og').value.trim()
      };
      try {
        await apiCall('save_settings', { settings: JSON.stringify({ seo_defaults: seo }) });
        showToast('SEO settings saved successfully!', 'success');
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    async function updateSecretAdminSlug() {
      const slug = document.getElementById('setting-secret-slug').value.trim();
      if (!slug) return alert('Slug cannot be empty');
      if (!confirm(`Are you sure you want to change your secret admin URL to: https://akneeswaram.org/${slug}/ ?\n\nBookmark your new URL immediately!`)) return;

      try {
        await apiCall('save_settings', { settings: JSON.stringify({ secret_admin_slug: slug }) });
        alert(`Secret admin URL successfully updated to:\nhttps://akneeswaram.org/${slug}/\n\nPlease bookmark this URL.`);
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // -------------------------------------------------------------
    // MEDIA UPLOAD HELPER
    // -------------------------------------------------------------
    async function uploadSingleImage(input, targetInputId) {
      if (!input.files || !input.files[0]) return;
      const file = input.files[0];
      const fd = new FormData();
      fd.append('file', file);
      fd.append('type', 'image');

      try {
        showToast('Uploading & optimizing image (WebP)...', 'info');
        const res = await apiCall('upload_file', fd, true);
        if (res.success) {
          document.getElementById(targetInputId).value = res.url;
          if (targetInputId === 'blog-featured-image') {
            updateFeaturedImagePreview(res.url);
          }
          showToast('Image uploaded successfully!', 'success');
        }
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // -------------------------------------------------------------
    // BACKUP & LIVE SYNC
    // -------------------------------------------------------------
    function downloadBackup() {
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '/api/?action=download_backup';
      const tokenInput = document.createElement('input');
      tokenInput.type = 'hidden';
      tokenInput.name = 'csrf_token';
      tokenInput.value = csrfToken;
      form.appendChild(tokenInput);
      document.body.appendChild(form);
      form.submit();
      form.remove();
    }

    async function rebuildLiveCache() {
      const btn = document.getElementById('rebuild-cache-btn');
      btn.disabled = true;
      btn.innerHTML = '<i data-lucide="loader" class="w-3.5 h-3.5 animate-spin"></i> Syncing...';
      try {
        await apiCall('get_content');
        showToast('Live cache & sitemap.xml rebuilt!', 'success');
      } catch (err) {
        showToast(err.message, 'error');
      } finally {
        btn.disabled = false;
        btn.innerHTML = '<i data-lucide="refresh-cw" class="w-3.5 h-3.5"></i> <span class="hidden sm:inline">Sync Live</span>';
        lucide.createIcons();
      }
    }

    // -------------------------------------------------------------
    // MODAL OPEN / CLOSE & SAVE HANDLERS
    // -------------------------------------------------------------
    // 1. Gallery Modal Handlers
    function openGalleryUploadModal(item = null) {
      document.getElementById('gallery-upload-modal').classList.remove('hidden');
      document.getElementById('gallery-modal-title').textContent = item ? 'Edit Gallery Photo' : 'Upload Gallery Photo';
      document.getElementById('gallery-id').value = item ? item.id : '0';
      document.getElementById('gallery-src').value = item ? item.src : '';
      document.getElementById('gallery-alt').value = item ? (item.alt || '') : '';
      document.getElementById('gallery-category').value = item ? (item.category || 'கல்வி (Education)') : 'கல்வி (Education)';
      document.getElementById('gallery-span').value = item ? (item.span || 'normal') : 'normal';
      lucide.createIcons();
    }

    function closeGalleryModal() {
      document.getElementById('gallery-upload-modal').classList.add('hidden');
    }

    async function handleSaveGallery(e) {
      e.preventDefault();
      const id = document.getElementById('gallery-id').value;
      const src = document.getElementById('gallery-src').value.trim();
      const alt = document.getElementById('gallery-alt').value.trim();
      const category = document.getElementById('gallery-category').value;
      const span = document.getElementById('gallery-span').value;

      try {
        await apiCall('save_gallery_item', { id, src, alt, category, span, type: 'image' });
        closeGalleryModal();
        showToast('Photo saved to gallery!', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // 2. Program Modal Handlers
    function openProgramModal(prog = null) {
      document.getElementById('program-modal').classList.remove('hidden');
      document.getElementById('program-modal-title').textContent = prog ? 'Edit Program' : 'Create New Program';
      document.getElementById('program-id').value = prog ? prog.id : '0';
      document.getElementById('program-title').value = prog ? prog.title : '';
      document.getElementById('program-tag').value = prog ? (prog.tag || 'General') : 'General';
      document.getElementById('program-status').value = prog ? (prog.status || 'ongoing') : 'ongoing';
      document.getElementById('program-location').value = prog ? (prog.location || '') : '';
      document.getElementById('program-image').value = prog ? (prog.image || '') : '';
      document.getElementById('program-desc').value = prog ? (prog.description || '') : '';
      lucide.createIcons();
    }

    function closeProgramModal() {
      document.getElementById('program-modal').classList.add('hidden');
    }

    function editProgram(id) {
      const p = siteData.programs.find(x => x.id === id);
      if (p) openProgramModal(p);
    }

    async function handleSaveProgram(e) {
      e.preventDefault();
      const id = document.getElementById('program-id').value;
      const title = document.getElementById('program-title').value.trim();
      const tag = document.getElementById('program-tag').value.trim();
      const status = document.getElementById('program-status').value;
      const location = document.getElementById('program-location').value.trim();
      const image = document.getElementById('program-image').value.trim();
      const description = document.getElementById('program-desc').value.trim();

      try {
        await apiCall('save_program', { id, title, tag, status, location, image, description });
        closeProgramModal();
        showToast('Program saved successfully!', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // 3. Impact Stat Modal Handlers
    function openStatModal(stat = null) {
      document.getElementById('stat-modal').classList.remove('hidden');
      document.getElementById('stat-modal-title').textContent = stat ? 'Edit Impact Stat' : 'Create Impact Stat';
      document.getElementById('stat-id').value = stat ? stat.id : '0';
      document.getElementById('stat-key').value = stat ? stat.metric_key : '';
      document.getElementById('stat-label-en').value = stat ? stat.label_en : '';
      document.getElementById('stat-label-ta').value = stat ? (stat.label_ta || '') : '';
      document.getElementById('stat-value').value = stat ? stat.value : '0';
      document.getElementById('stat-prefix').value = stat ? (stat.prefix || '') : '';
      document.getElementById('stat-suffix').value = stat ? (stat.suffix || '+') : '+';
      lucide.createIcons();
    }

    function closeStatModal() {
      document.getElementById('stat-modal').classList.add('hidden');
    }

    function editStat(id) {
      const s = siteData.stats.find(x => x.id === id);
      if (s) openStatModal(s);
    }

    async function handleSaveStat(e) {
      e.preventDefault();
      const id = document.getElementById('stat-id').value;
      const metric_key = document.getElementById('stat-key').value.trim();
      const label_en = document.getElementById('stat-label-en').value.trim();
      const label_ta = document.getElementById('stat-label-ta').value.trim();
      const value = document.getElementById('stat-value').value;
      const prefix = document.getElementById('stat-prefix').value.trim();
      const suffix = document.getElementById('stat-suffix').value.trim();

      try {
        await apiCall('save_stat', { id, metric_key, label_en, label_ta, value, prefix, suffix });
        closeStatModal();
        showToast('Impact stat updated!', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // 4. Team Modal Handlers
    function openTeamModal(member = null) {
      document.getElementById('team-modal').classList.remove('hidden');
      document.getElementById('team-modal-title').textContent = member ? 'Edit Team Member' : 'Add Team Member';
      document.getElementById('team-id').value = member ? member.id : '0';
      document.getElementById('team-name').value = member ? member.name : '';
      document.getElementById('team-role-en').value = member ? member.role_en : '';
      document.getElementById('team-role-ta').value = member ? (member.role_ta || '') : '';
      document.getElementById('team-photo').value = member ? (member.image || '') : '';
      document.getElementById('team-bio').value = member ? (member.bio_ta || member.bio_en || '') : '';
      lucide.createIcons();
    }

    function closeTeamModal() {
      document.getElementById('team-modal').classList.add('hidden');
    }

    function editTeamMember(id) {
      const t = siteData.team.find(x => x.id === id);
      if (t) openTeamModal(t);
    }

    async function handleSaveTeam(e) {
      e.preventDefault();
      const id = document.getElementById('team-id').value;
      const name = document.getElementById('team-name').value.trim();
      const role_en = document.getElementById('team-role-en').value.trim();
      const role_ta = document.getElementById('team-role-ta').value.trim();
      const photo = document.getElementById('team-photo').value.trim();
      const bio_ta = document.getElementById('team-bio').value.trim();

      try {
        await apiCall('save_team_member', { id, name, role_en, role_ta, photo, bio_ta });
        closeTeamModal();
        showToast('Team member saved!', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // 5. Document Modal Handlers
    function openDocumentModal() {
      document.getElementById('document-modal').classList.remove('hidden');
      document.getElementById('document-id').value = '0';
      document.getElementById('document-title').value = '';
      document.getElementById('document-category').value = 'Annual Report';
      document.getElementById('document-year').value = new Date().getFullYear().toString();
      document.getElementById('document-file').value = '';
      lucide.createIcons();
    }

    function closeDocumentModal() {
      document.getElementById('document-modal').classList.add('hidden');
    }

    async function handleSaveDocument(e) {
      e.preventDefault();
      const id = document.getElementById('document-id').value;
      const title = document.getElementById('document-title').value.trim();
      const category = document.getElementById('document-category').value;
      const published_year = document.getElementById('document-year').value.trim();
      const file_path = document.getElementById('document-file').value.trim();

      try {
        await apiCall('save_document', { id, title, category, published_year, file_path });
        closeDocumentModal();
        showToast('Document saved!', 'success');
        loadSiteContent();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // 6. User Management Handlers
    function openUserModal() {
      document.getElementById('user-modal').classList.remove('hidden');
      document.getElementById('user-id').value = '0';
      document.getElementById('user-username').value = '';
      document.getElementById('user-email').value = '';
      document.getElementById('user-password').value = '';
      document.getElementById('user-role').value = 'editor';
      lucide.createIcons();
    }

    function closeUserModal() {
      document.getElementById('user-modal').classList.add('hidden');
    }

    async function handleSaveUser(e) {
      e.preventDefault();
      const id = document.getElementById('user-id').value;
      const username = document.getElementById('user-username').value.trim();
      const email = document.getElementById('user-email').value.trim();
      const password = document.getElementById('user-password').value;
      const role = document.getElementById('user-role').value;

      try {
        await apiCall('save_user', { id, username, email, password, role });
        closeUserModal();
        showToast('User account saved!', 'success');
        loadUsers();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    async function loadUsers() {
      const tbody = document.getElementById('users-table-body');
      if (!tbody) return;
      try {
        const users = await apiCall('get_users');
        tbody.innerHTML = users.map(u => `
          <tr class="hover:bg-slate-50 transition">
            <td class="py-3 px-5 font-bold text-slate-800">${u.username}</td>
            <td class="py-3 px-5 text-xs text-slate-500">${u.email}</td>
            <td class="py-3 px-5"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 uppercase">${u.role}</span></td>
            <td class="py-3 px-5"><span class="text-xs ${u.two_factor_enabled ? 'text-emerald-600 font-bold' : 'text-slate-400'}">${u.two_factor_enabled ? 'Active' : 'Disabled'}</span></td>
            <td class="py-3 px-5 text-right">
              ${u.id !== 1 ? `<button onclick="deleteUser(${u.id})" class="text-slate-400 hover:text-red-500" title="Delete"><i data-lucide="trash-2" class="w-4 h-4"></i></button>` : '<span class="text-xs text-slate-300">Root</span>'}
            </td>
          </tr>
        `).join('');
        lucide.createIcons();
      } catch (err) {
        // ignore if not authorized
      }
    }

    async function deleteUser(id) {
      if (!confirm('Are you sure you want to delete this user?')) return;
      try {
        await apiCall('delete_user', { id });
        showToast('User deleted', 'success');
        loadUsers();
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // 7. Two-Factor Authentication Handlers
    async function toggle2FaSetup() {
      const card = document.getElementById('2fa-setup-card');
      if (!card.classList.contains('hidden')) {
        card.classList.add('hidden');
        return;
      }
      try {
        const res = await apiCall('setup_2fa');
        if (res.secret) {
          document.getElementById('2fa-secret-code').textContent = res.secret;
          card.classList.remove('hidden');
        }
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    async function confirm2FaCode() {
      const code = document.getElementById('2fa-verify-code').value.trim();
      if (!code) return alert('Please enter 6-digit code');
      try {
        const res = await apiCall('verify_2fa', { code });
        if (res.success) {
          showToast('Two-Factor Authentication enabled!', 'success');
          document.getElementById('2fa-setup-card').classList.add('hidden');
          document.getElementById('2fa-status-text').textContent = 'Status: Active (Protected)';
          document.getElementById('2fa-toggle-btn').textContent = '2FA Active';
        }
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // 8. Restore Backup Handler
    async function handleRestoreBackup(e) {
      e.preventDefault();
      const input = document.getElementById('restore-file-input');
      if (!input.files || !input.files[0]) return;
      if (!confirm('WARNING: Restoring will overwrite current database and uploads. Continue?')) return;

      const fd = new FormData();
      fd.append('backup_zip', input.files[0]);

      try {
        showToast('Restoring backup archive...', 'info');
        const res = await apiCall('restore_backup', fd, true);
        if (res.success) {
          showToast('Restore completed successfully!', 'success');
          loadSiteContent();
        }
      } catch (err) {
        showToast(err.message, 'error');
      }
    }

    // -------------------------------------------------------------
    // TOAST NOTIFIER
    // -------------------------------------------------------------
    function showToast(message, type = 'success') {
      const container = document.getElementById('toast-container');
      const toast = document.createElement('div');
      const colors = {
        success: 'bg-emerald-700 text-white border-emerald-800',
        error: 'bg-red-700 text-white border-red-800',
        info: 'bg-slate-900 text-white border-slate-800'
      };

      toast.className = `pointer-events-auto px-5 py-3 rounded-2xl shadow-xl text-xs font-semibold flex items-center gap-3 border ${colors[type] || colors.info} transform transition duration-300 translate-y-2 opacity-0`;
      toast.innerHTML = `<span>${message}</span>`;
      container.appendChild(toast);

      setTimeout(() => {
        toast.classList.remove('translate-y-2', 'opacity-0');
      }, 10);

      setTimeout(() => {
        toast.classList.add('opacity-0', 'translate-y-2');
        setTimeout(() => toast.remove(), 300);
      }, 4000);
    }
  </script>
</body>
</html>
