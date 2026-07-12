<!DOCTYPE html>
<html lang="fr" class="h-full bg-slate-50">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CotiPro - Gestion des Cotisations</title>
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- Tailwind CSS -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- FontAwesome Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Plus Jakarta Sans', 'Outfit', 'sans-serif'],
          },
          colors: {
            brand: {
              sidebar: '#090D1A',
              sidebarHover: '#131A30',
              accent: '<?= $user['role'] === 'gerant' ? '#10B981' : ($user['role'] === 'coach' ? '#8B5CF6' : '#3B82F6') ?>',
              accentHover: '<?= $user['role'] === 'gerant' ? '#059669' : ($user['role'] === 'coach' ? '#7C3AED' : '#2563EB') ?>',
            }
          }
        }
      }
    }
  </script>
  <style>
    .sidebar-link.active {
      background-color: <?= $user['role'] === 'gerant' ? 'rgba(16, 185, 129, 0.1)' : ($user['role'] === 'coach' ? 'rgba(139, 92, 246, 0.1)' : 'rgba(59, 130, 246, 0.1)') ?>;
      color: <?= $user['role'] === 'gerant' ? '#10B981' : ($user['role'] === 'coach' ? '#8B5CF6' : '#3B82F6') ?>;
      border-right: 4px solid <?= $user['role'] === 'gerant' ? '#10B981' : ($user['role'] === 'coach' ? '#8B5CF6' : '#3B82F6') ?>;
    }
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
      background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #CBD5E1;
      border-radius: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: #94A3B8;
    }
  </style>
</head>
<body class="h-full flex overflow-hidden">

  <!-- Mobile Sidebar Overlay -->
  <div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/40 z-20 hidden backdrop-blur-sm lg:hidden"></div>

  <!-- Sidebar -->
  <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-brand-sidebar text-slate-400 flex flex-col z-30 transform -translate-x-full lg:translate-x-0 lg:static transition-transform duration-300 ease-in-out border-r border-slate-800">
    <!-- Sidebar Header -->
    <div class="h-16 flex items-center px-6 gap-3 border-b border-slate-800">
      <div class="w-9 h-9 bg-gradient-to-tr from-emerald-500 to-blue-600 rounded-lg flex items-center justify-center">
        <i class="fa-solid fa-vault text-white text-base"></i>
      </div>
      <div class="flex flex-col">
        <span class="text-base font-bold tracking-tight text-white leading-none">Coti<span class="text-emerald-400">Pro</span></span>
        <span class="text-[9px] text-slate-500 font-semibold tracking-wide mt-1">Sonatel Academy</span>
      </div>
      <span class="ml-auto text-[10px] bg-white/10 text-slate-300 border border-white/20 px-1.5 py-0.5 rounded font-extrabold uppercase">
        <?= htmlspecialchars($user['role'] === 'gerant' ? 'Gérant' : ($user['role'] === 'coach' ? 'Coach' : 'Apprenant')) ?>
      </span>
    </div>

    <!-- Navigation Menu dynamically filtered by Role -->
    <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto custom-scrollbar">
      
      <?php if ($user['role'] === 'gerant'): ?>
        <button onclick="switchTab('dashboard')" id="btn-dashboard" class="sidebar-link active w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-chart-line text-lg"></i>
          <span>Tableau de bord</span>
        </button>
        <button onclick="switchTab('students')" id="btn-students" class="sidebar-link w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-user-graduate text-lg"></i>
          <span>Annuaire</span>
        </button>
        <button onclick="switchTab('payments')" id="btn-payments" class="sidebar-link w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-receipt text-lg"></i>
          <span>Saisir un versement</span>
        </button>
        <button onclick="switchTab('campaigns')" id="btn-campaigns" class="sidebar-link w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-hand-holding-dollar text-lg"></i>
          <span>Campagnes</span>
        </button>

      <?php elseif ($user['role'] === 'coach'): ?>
        <button onclick="switchTab('dashboard')" id="btn-dashboard" class="sidebar-link active w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-chart-pie text-lg"></i>
          <span>Vue d'Audit</span>
        </button>
        <button onclick="switchTab('students')" id="btn-students" class="sidebar-link w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-user-graduate text-lg"></i>
          <span>Annuaire d'Audit</span>
        </button>
        <button onclick="switchTab('ventilations')" id="btn-ventilations" class="sidebar-link w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-receipt text-lg"></i>
          <span>Ventilations Globales</span>
        </button>
        <button onclick="switchTab('campaigns')" id="btn-campaigns" class="sidebar-link w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-hand-holding-dollar text-lg"></i>
          <span>Suivi des Campagnes</span>
        </button>

      <?php elseif ($user['role'] === 'apprenant'): ?>
        <button onclick="switchTab('dashboard')" id="btn-dashboard" class="sidebar-link active w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-chart-pie text-lg"></i>
          <span>Mon Avancement</span>
        </button>
        <button onclick="switchTab('history')" id="btn-history" class="sidebar-link w-full flex items-center gap-3 px-4 py-3 rounded-lg text-sm font-semibold transition-all duration-150 text-left">
          <i class="fa-solid fa-receipt text-lg"></i>
          <span>Historique des paiements</span>
        </button>
      <?php endif; ?>

    </nav>

    <!-- Sidebar Footer -->
    <div class="p-4 border-t border-slate-800 space-y-2">
      <?php if ($user['role'] === 'coach'): ?>
        <div class="flex items-center gap-3 px-4 py-2 text-slate-400 hover:text-white transition-colors cursor-pointer text-sm font-semibold">
          <i class="fa-solid fa-file-contract text-lg"></i>
          <span>Rapports d'Audit</span>
        </div>
      <?php else: ?>
        <div class="flex items-center gap-3 px-4 py-2 text-slate-400 hover:text-white transition-colors cursor-pointer text-sm font-semibold">
          <i class="fa-solid fa-gears text-lg"></i>
          <span>Paramètres</span>
        </div>
      <?php endif; ?>
      
      <a href="<?= BASE_URL ?>/logout" class="flex items-center gap-3 px-4 py-2 text-rose-400 hover:text-rose-300 transition-colors cursor-pointer text-sm font-semibold">
        <i class="fa-solid fa-right-from-bracket text-lg"></i>
        <span>Déconnexion</span>
      </a>
    </div>
  </aside>

  <!-- Main Content Wrapper -->
  <div class="flex-1 flex flex-col overflow-hidden relative">

    <!-- Top Navbar -->
    <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-6 z-10">
      <div class="flex items-center gap-4">
        <!-- Toggle Button for Mobile -->
        <button onclick="toggleSidebar()" class="lg:hidden text-slate-600 hover:text-slate-900 transition-colors">
          <i class="fa-solid fa-bars text-xl"></i>
        </button>
        <h1 id="tabTitle" class="text-xl font-bold text-slate-800">Chargement...</h1>
      </div>

      <!-- User Panel -->
      <div class="flex items-center gap-4">
        
        <?php if ($user['role'] === 'coach'): ?>
          <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold rounded-full">
            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
            Mode Lecture Seule / Audit
          </span>
        <?php elseif ($user['role'] === 'apprenant'): ?>
          <div class="hidden sm:flex items-center gap-3 text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-xl border border-slate-200">
            <span>Classe: <strong class="text-slate-800"><?= htmlspecialchars($student['class'] ?? 'Dev Web Mobile') ?></strong></span>
            <span class="text-slate-300">|</span>
            <span>Matricule: <strong class="text-slate-800"><?= htmlspecialchars($user['matricule']) ?></strong></span>
          </div>
        <?php endif; ?>

        <!-- Profil Info -->
        <div class="flex items-center gap-3">
          <div class="hidden md:block text-right">
            <p class="text-xs font-bold text-slate-900"><?= htmlspecialchars($user['name']) ?></p>
            <p class="text-[10px] font-semibold text-brand-accent uppercase"><?= htmlspecialchars($user['role'] === 'gerant' ? 'Gérant Principal' : ($user['role'] === 'coach' ? 'Coach Superviseur' : 'Apprenant')) ?></p>
          </div>
          <img src="https://images.unsplash.com/photo-<?= $user['role'] === 'gerant' ? '1534528741775-53994a69daeb' : ($user['role'] === 'coach' ? '1472099645785-5658abf4ff4e' : '1507003211169-0a1dd7228f2d') ?>?auto=format&fit=crop&q=80&w=256&h=256" alt="Avatar" class="w-10 h-10 rounded-full border-2 border-brand-accent/20 object-cover">
        </div>
      </div>
    </header>

    <!-- Main Content Area -->
    <main class="flex-1 overflow-y-auto custom-scrollbar p-6 bg-slate-50">
        <?= $content ?>
    </main>
  </div>

  <script>
    function toggleSidebar() {
      const sidebar = document.getElementById('sidebar');
      const overlay = document.getElementById('sidebarOverlay');
      
      if (sidebar.classList.contains('-translate-x-full')) {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
      } else {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
      }
    }

    // Gestion de la préservation de l'onglet via URL
    window.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        const activeTab = urlParams.get('tab');
        if (activeTab) {
            switchTab(activeTab);
        } else {
            // Activer par défaut le premier onglet
            const firstLink = document.querySelector('.sidebar-link');
            if (firstLink) {
                firstLink.click();
            }
        }
    });
  </script>
</body>
</html>
