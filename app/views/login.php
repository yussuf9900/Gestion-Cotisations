<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion - CotiPro</title>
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
              dark: '#090D1A',
              card: 'rgba(17, 24, 39, 0.7)',
              emerald: '#10B981',
              accent: '#3B82F6',
              border: 'rgba(255, 255, 255, 0.08)',
              input: 'rgba(15, 23, 42, 0.6)',
            }
          },
          animation: {
            'blob': 'blob 7s infinite',
          },
          keyframes: {
            blob: {
              '0%': { transform: 'translate(0px, 0px) scale(1)' },
              '33%': { transform: 'translate(30px, -50px) scale(1.1)' },
              '66%': { transform: 'translate(-20px, 20px) scale(0.95)' },
              '100%': { transform: 'translate(0px, 0px) scale(1)' },
            }
          }
        }
      }
    }
  </script>
  <style>
    body {
      background-color: #090D1A;
      background-image: 
        radial-gradient(at 0% 0%, rgba(16, 185, 129, 0.15) 0px, transparent 50%),
        radial-gradient(at 100% 100%, rgba(59, 130, 246, 0.15) 0px, transparent 50%);
    }
    .glass-panel {
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid rgba(255, 255, 255, 0.08);
    }
  </style>
</head>
<body class="h-full flex flex-col justify-center py-12 sm:px-6 lg:px-8 relative overflow-hidden select-none">

  <!-- Background Decorative Blobs -->
  <div class="absolute top-1/4 left-1/4 w-72 h-72 bg-emerald-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
  <div class="absolute bottom-1/4 right-1/4 w-80 h-80 bg-blue-600 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>

  <div class="sm:mx-auto sm:w-full sm:max-w-md z-10">
    <div class="flex justify-center items-center gap-3">
      <div class="w-12 h-12 bg-gradient-to-tr from-emerald-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/20">
        <i class="fa-solid fa-vault text-white text-xl"></i>
      </div>
      <span class="text-3xl font-extrabold tracking-tight text-white font-sans">Coti<span class="text-emerald-400">Pro</span></span>
    </div>
    <h2 class="mt-6 text-center text-3xl font-extrabold text-white">Ravi de vous revoir</h2>
    <p class="mt-2 text-center text-sm text-slate-400">
      Accédez à la plateforme de gestion des cotisations de votre classe.
    </p>
  </div>

  <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-lg z-10 px-4">
    <div class="glass-panel bg-brand-card py-8 px-6 shadow-2xl rounded-2xl sm:px-10">
      
      <form id="loginForm" onsubmit="handleLogin(event)" class="space-y-6">
        <!-- Champ Identifiant -->
        <div>
          <label for="identifier" class="block text-sm font-semibold text-slate-300">Matricule ou Adresse Email</label>
          <div class="mt-1.5 relative rounded-md shadow-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
              <i class="fa-solid fa-user-tag"></i>
            </div>
            <input type="text" name="identifier" id="identifier" required 
              placeholder="Ex: COT-2026-0042 ou nom@email.com"
              class="block w-full pl-10 pr-3 py-3 border border-slate-700 rounded-xl bg-brand-input text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition-all duration-200">
          </div>
        </div>

        <!-- Champ Mot de passe -->
        <div>
          <div class="flex justify-between items-center">
            <label for="password" class="block text-sm font-semibold text-slate-300">Mot de passe</label>
            <a href="#" class="text-xs text-emerald-400 hover:text-emerald-300 transition-colors font-medium">Mot de passe oublié ?</a>
          </div>
          <div class="mt-1.5 relative rounded-md shadow-sm">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-500">
              <i class="fa-solid fa-lock"></i>
            </div>
            <input type="password" name="password" id="password" required 
              placeholder="••••••••"
              class="block w-full pl-10 pr-10 py-3 border border-slate-700 rounded-xl bg-brand-input text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-sm transition-all duration-200">
            <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-500 hover:text-slate-300 transition-colors">
              <i id="passwordIcon" class="fa-solid fa-eye"></i>
            </button>
          </div>
        </div>

        <!-- Rôle Sélectionneur (Cartes Interactives) -->
        <div>
          <label class="block text-sm font-semibold text-slate-300 mb-3">Sélectionnez votre rôle</label>
          <div class="grid grid-cols-3 gap-3">
            
            <!-- Apprenant -->
            <label class="relative flex flex-col items-center justify-center p-3 border border-slate-700 rounded-xl bg-slate-900/40 cursor-pointer hover:bg-slate-800/40 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-200 group text-center" id="label-apprenant">
              <input type="radio" name="role" value="apprenant" checked class="sr-only" onclick="updateRoleUI('apprenant')">
              <div class="w-10 h-10 rounded-lg bg-blue-500/10 flex items-center justify-center text-blue-400 mb-2 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-graduation-cap text-lg"></i>
              </div>
              <span class="text-xs font-bold text-slate-300">Apprenant</span>
              <!-- Indicateur de sélection -->
              <div class="absolute top-1.5 right-1.5 w-3 h-3 rounded-full border-2 border-slate-600 flex items-center justify-center bg-transparent" id="indicator-apprenant">
                <div class="w-1 h-1 bg-white rounded-full hidden"></div>
              </div>
            </label>

            <!-- Gérant -->
            <label class="relative flex flex-col items-center justify-center p-3 border border-slate-700 rounded-xl bg-slate-900/40 cursor-pointer hover:bg-slate-800/40 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-200 group text-center" id="label-gerant">
              <input type="radio" name="role" value="gerant" class="sr-only" onclick="updateRoleUI('gerant')">
              <div class="w-10 h-10 rounded-lg bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-2 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-user-tie text-lg"></i>
              </div>
              <span class="text-xs font-bold text-slate-300">Gérant</span>
              <!-- Indicateur de sélection -->
              <div class="absolute top-1.5 right-1.5 w-3 h-3 rounded-full border-2 border-slate-600 flex items-center justify-center bg-transparent" id="indicator-gerant">
                <div class="w-1.5 h-1.5 bg-emerald-400 rounded-full hidden"></div>
              </div>
            </label>

            <!-- Coach -->
            <label class="relative flex flex-col items-center justify-center p-3 border border-slate-700 rounded-xl bg-slate-900/40 cursor-pointer hover:bg-slate-800/40 focus-within:ring-2 focus-within:ring-emerald-500 transition-all duration-200 group text-center" id="label-coach">
              <input type="radio" name="role" value="coach" class="sr-only" onclick="updateRoleUI('coach')">
              <div class="w-10 h-10 rounded-lg bg-purple-500/10 flex items-center justify-center text-purple-400 mb-2 group-hover:scale-110 transition-transform">
                <i class="fa-solid fa-chalkboard-user text-lg"></i>
              </div>
              <span class="text-xs font-bold text-slate-300">Coach</span>
              <!-- Indicateur de sélection -->
              <div class="absolute top-1.5 right-1.5 w-3 h-3 rounded-full border-2 border-slate-600 flex items-center justify-center bg-transparent" id="indicator-coach">
                <div class="w-1.5 h-1.5 bg-purple-400 rounded-full hidden"></div>
              </div>
            </label>

          </div>
        </div>

        <!-- Soumission -->
        <div>
          <button type="submit" 
            class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-xl shadow-lg text-sm font-semibold text-white bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-400 hover:to-emerald-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-slate-900 focus:ring-emerald-500 transition-all duration-200 transform hover:-translate-y-0.5">
            Se connecter
          </button>
        </div>
      </form>

      <!-- Comptes Démo Rapides -->
      <div class="mt-8 border-t border-slate-800 pt-6">
        <span class="block text-center text-xs font-semibold uppercase tracking-wider text-slate-500">Connexion rapide démo</span>
        <div class="mt-4 grid grid-cols-3 gap-2">
          
          <button type="button" onclick="autoFill('apprenant')" 
            class="py-2 px-1 text-center bg-slate-900 hover:bg-slate-800 border border-slate-800 hover:border-slate-700 rounded-lg text-xs font-medium text-blue-400 hover:text-blue-300 transition-all">
            <i class="fa-solid fa-graduation-cap block mb-1 text-sm"></i>
            Apprenant
          </button>

          <button type="button" onclick="autoFill('gerant')" 
            class="py-2 px-1 text-center bg-slate-900 hover:bg-slate-800 border border-slate-800 hover:border-slate-700 rounded-lg text-xs font-medium text-emerald-400 hover:text-emerald-300 transition-all">
            <i class="fa-solid fa-user-tie block mb-1 text-sm"></i>
            Gérant
          </button>

          <button type="button" onclick="autoFill('coach')" 
            class="py-2 px-1 text-center bg-slate-900 hover:bg-slate-800 border border-slate-800 hover:border-slate-700 rounded-lg text-xs font-medium text-purple-400 hover:text-purple-300 transition-all">
            <i class="fa-solid fa-chalkboard-user block mb-1 text-sm"></i>
            Coach
          </button>

        </div>
      </div>

    </div>
  </div>

  <script>
    // Initialisation
    window.addEventListener('DOMContentLoaded', () => {
      updateRoleUI('apprenant');
    });

    function togglePasswordVisibility() {
      const passwordInput = document.getElementById('password');
      const passwordIcon = document.getElementById('passwordIcon');
      if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        passwordIcon.classList.remove('fa-eye');
        passwordIcon.classList.add('fa-eye-slash');
      } else {
        passwordInput.type = 'password';
        passwordIcon.classList.remove('fa-eye-slash');
        passwordIcon.classList.add('fa-eye');
      }
    }

    function updateRoleUI(selectedRole) {
      const roles = ['apprenant', 'gerant', 'coach'];
      
      roles.forEach(role => {
        const label = document.getElementById(`label-${role}`);
        const indicator = document.getElementById(`indicator-${role}`);
        
        if (role === selectedRole) {
          // Activer la carte sélectionnée
          label.classList.add('border-emerald-500', 'bg-emerald-950/20');
          label.classList.remove('border-slate-700', 'bg-slate-900/40');
          
          indicator.classList.add('border-emerald-500', 'bg-emerald-500');
          indicator.classList.remove('border-slate-600', 'bg-transparent');
          indicator.firstElementChild.classList.remove('hidden');
        } else {
          // Désactiver les autres
          label.classList.remove('border-emerald-500', 'bg-emerald-950/20');
          label.classList.add('border-slate-700', 'bg-slate-900/40');
          
          indicator.classList.remove('border-emerald-500', 'bg-emerald-500');
          indicator.classList.add('border-slate-600', 'bg-transparent');
          indicator.firstElementChild.classList.add('hidden');
        }
      });
    }

    function autoFill(role) {
      const identifierInput = document.getElementById('identifier');
      const passwordInput = document.getElementById('password');
      const radioInput = document.querySelector(`input[name="role"][value="${role}"]`);
      
      if (role === 'gerant') {
        identifierInput.value = 'GER-2026-0001';
        passwordInput.value = 'gerant123';
      } else if (role === 'coach') {
        identifierInput.value = 'COA-2026-0002';
        passwordInput.value = 'coach123';
      } else {
        identifierInput.value = 'APP-2026-0142';
        passwordInput.value = 'apprenant123';
      }
      
      if (radioInput) {
        radioInput.checked = true;
        updateRoleUI(role);
      }
    }

    function handleLogin(event) {
      event.preventDefault();
      
      // Récupérer le rôle sélectionné
      const role = document.querySelector('input[name="role"]:checked').value;
      
      // Simulation de connexion et redirection
      if (role === 'gerant') {
        window.location.href = 'gerant.html';
      } else if (role === 'coach') {
        window.location.href = 'coach.html';
      } else {
        window.location.href = 'apprenant.html';
      }
    }
  </script>
</body>
</html>
