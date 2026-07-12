<!-- Espace Coach Superviseur - Rendu Dynamique PHP (Lecture Seule / Audit) -->

<!-- Summary Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
  
  <!-- Indicateur: Total Fonds -->
  <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm border-t-4 border-t-purple-500 relative overflow-hidden">
    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Fonds Récoltés</span>
    <div class="flex items-baseline gap-2 mt-4">
      <span class="text-3xl font-extrabold text-slate-900"><?= number_format($caisse) ?></span>
      <span class="text-sm font-semibold text-slate-500">CFA</span>
    </div>
    <p class="text-xs text-slate-400 mt-2"><span class="text-purple-500 font-semibold"><i class="fa-solid fa-arrow-trend-up"></i> +18.4%</span> vs mois dernier</p>
  </div>

  <!-- Indicateur: Taux de Recouvrement -->
  <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm border-t-4 border-t-emerald-500 relative overflow-hidden">
    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Taux de Recouvrement</span>
    <div class="flex items-baseline gap-2 mt-4">
      <span class="text-3xl font-extrabold text-slate-900"><?= htmlspecialchars($tauxRecouvrement) ?>%</span>
    </div>
    <div class="w-full bg-slate-100 rounded-full h-1.5 mt-3">
      <div class="bg-emerald-500 h-1.5 rounded-full" style="width: <?= htmlspecialchars($tauxRecouvrement) ?>%"></div>
    </div>
  </div>

  <!-- Indicateur: Taux de Retard -->
  <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm border-t-4 border-t-rose-500 relative overflow-hidden">
    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Taux de Retardataires</span>
    <div class="flex items-baseline gap-2 mt-4">
      <span class="text-3xl font-extrabold text-slate-900"><?= htmlspecialchars($tauxRetard) ?>%</span>
    </div>
    <div class="w-full bg-slate-100 rounded-full h-1.5 mt-3">
      <div class="bg-rose-500 h-1.5 rounded-full" style="width: <?= htmlspecialchars($tauxRetard) ?>%"></div>
    </div>
  </div>

  <!-- Indicateur: Campagnes -->
  <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm border-t-4 border-t-blue-500 relative overflow-hidden">
    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Campagnes Globales</span>
    <div class="flex items-baseline gap-2 mt-4">
      <span class="text-3xl font-extrabold text-slate-900"><?= count($campaigns) ?></span>
      <span class="text-sm font-semibold text-slate-500">Initiatives</span>
    </div>
    <p class="text-xs text-slate-400 mt-2">
      <span class="text-blue-500 font-semibold">
        <?= count(array_filter($campaigns, function($c){ return $c['active']; })) ?> Actives
      </span> / 
      <span class="text-slate-500 font-semibold">
        <?= count(array_filter($campaigns, function($c){ return !$c['active']; })) ?> Clôturées
      </span>
    </p>
  </div>

</div>

<!-- ==================== TAB: DASHBOARD ==================== -->
<section id="tab-dashboard-content" class="tab-content space-y-6">
  
  <!-- Charts Section -->
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Recouvrement Hebdomadaire Graph -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 lg:col-span-2 space-y-4">
      <h3 class="text-base font-bold text-slate-800">Évolution de la Collecte Financière (Audit)</h3>
      <div class="h-64 flex items-end justify-between relative border-b border-l border-slate-100 pt-6 px-4">
        <div class="absolute inset-0 flex flex-col justify-between pointer-events-none opacity-40 text-[10px] text-slate-400 select-none">
          <div class="border-b border-slate-100 w-full text-right pb-1">1.5M CFA</div>
          <div class="border-b border-slate-100 w-full text-right pb-1">1.0M CFA</div>
          <div class="border-b border-slate-100 w-full text-right pb-1">500k CFA</div>
          <div></div>
        </div>

        <div class="w-12 flex flex-col items-center gap-2 relative z-10">
          <div class="bg-slate-200 hover:bg-slate-300 w-full rounded-t-lg transition-all" style="height: 80px;" title="Août - 400 000 CFA"></div>
          <span class="text-[10px] font-bold text-slate-500">Août</span>
        </div>
        <div class="w-12 flex flex-col items-center gap-2 relative z-10">
          <div class="bg-slate-200 hover:bg-slate-300 w-full rounded-t-lg transition-all" style="height: 120px;" title="Septembre - 600 000 CFA"></div>
          <span class="text-[10px] font-bold text-slate-500">Sept</span>
        </div>
        <div class="w-12 flex flex-col items-center gap-2 relative z-10">
          <div class="bg-purple-400 hover:bg-purple-500 w-full rounded-t-lg transition-all" style="height: 190px;" title="Octobre - 950 000 CFA"></div>
          <span class="text-[10px] font-bold text-purple-600">Oct</span>
        </div>
        <div class="w-12 flex flex-col items-center gap-2 relative z-10">
          <div class="bg-slate-300 hover:bg-slate-400 w-full rounded-t-lg transition-all" style="height: 230px;" title="Novembre - 1 425 000 CFA"></div>
          <span class="text-[10px] font-bold text-slate-500">Nov (Enc.)</span>
        </div>
      </div>
    </div>

    <!-- Type Distribution Pie Audit -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
      <h3 class="text-base font-bold text-slate-800">Ventilation par Catégorie</h3>
      
      <div class="flex justify-center items-center py-4">
        <svg class="w-36 h-36 transform -rotate-90">
          <circle cx="72" cy="72" r="54" fill="transparent" stroke="#8B5CF6" stroke-width="20" stroke-dasharray="339" stroke-dashoffset="101" />
          <circle cx="72" cy="72" r="54" fill="transparent" stroke="#10B981" stroke-width="20" stroke-dasharray="339" stroke-dashoffset="305" />
          <circle cx="72" cy="72" r="54" fill="transparent" stroke="#3B82F6" stroke-width="20" stroke-dasharray="339" stroke-dashoffset="339" />
        </svg>
      </div>

      <div class="grid grid-cols-1 gap-2 text-xs font-semibold text-slate-600">
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 bg-purple-500 rounded-full"></span>
          <span>Hebdomadaires (70%)</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 bg-emerald-500 rounded-full"></span>
          <span>Cas Sociaux / Décès (20%)</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
          <span>Anniversaires / Autres (10%)</span>
        </div>
      </div>
    </div>

  </div>

  <!-- Audit Alert logs -->
  <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
    <h3 class="text-base font-bold text-slate-800">Alertes Financières (Audit en cours)</h3>
    <div class="divide-y divide-slate-100">
      <div class="py-3 flex justify-between items-center text-xs">
        <span class="font-bold text-slate-800"><i class="fa-solid fa-circle-exclamation text-rose-500 mr-2"></i>Retards non acquittés - Classe Dev Web Mobile</span>
        <span class="text-slate-400">Total : <?= count(array_filter($students, function($s){ return $s['status'] === 'En retard'; })) ?> apprenants</span>
      </div>
      <div class="py-3 flex justify-between items-center text-xs">
        <span class="font-bold text-slate-800"><i class="fa-solid fa-triangle-exclamation text-amber-500 mr-2"></i>Date Limite Dépassée</span>
        <span class="text-slate-400">Semaine clôturée avec cotisations impayées</span>
      </div>
    </div>
  </div>

</section>

<!-- ==================== TAB: STUDENTS ==================== -->
<section id="tab-students-content" class="tab-content hidden space-y-6">
  <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h3 class="text-lg font-bold text-slate-800">Annuaire de la Classe (Lecture Seule)</h3>
        <p class="text-xs text-slate-500 mt-1">Consultez les états financiers et le taux d'avancement de chaque élève.</p>
      </div>
      <div class="relative w-full sm:w-64">
        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
          <i class="fa-solid fa-magnifying-glass text-xs"></i>
        </span>
        <input type="text" id="search-student" oninput="filterStudents()" placeholder="Filtrer par nom..." 
          class="w-full pl-9 pr-3 py-2 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:bg-white text-xs">
      </div>
    </div>

    <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
            <th class="py-4 px-6">Apprenant</th>
            <th class="py-4 px-6">Matricule</th>
            <th class="py-4 px-6">Classe</th>
            <th class="py-4 px-6">Total Cotisé</th>
            <th class="py-4 px-6">Reste à Payer</th>
            <th class="py-4 px-6">Statut</th>
          </tr>
        </thead>
        <tbody id="tbl-students" class="divide-y divide-slate-100 text-sm text-slate-700">
          <?php foreach ($students as $s): 
            $badgeColor = $s['status'] === 'À jour' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-rose-50 text-rose-600 border-rose-100';
          ?>
            <tr class="hover:bg-slate-50 transition-colors">
              <td class="py-4 px-6 font-bold text-slate-800"><?= htmlspecialchars($s['name']) ?></td>
              <td class="py-4 px-6 text-slate-500 font-semibold"><?= htmlspecialchars($s['matricule']) ?></td>
              <td class="py-4 px-6 text-slate-500 font-semibold"><?= htmlspecialchars($s['class']) ?></td>
              <td class="py-4 px-6 text-slate-800 font-bold"><?= number_format($s['paid']) ?> CFA</td>
              <td class="py-4 px-6 text-rose-600 font-bold"><?= number_format($s['due']) ?> CFA</td>
              <td class="py-4 px-6">
                <span class="inline-block text-xs font-semibold px-2.5 py-0.5 rounded-full border <?= $badgeColor ?>"><?= htmlspecialchars($s['status']) ?></span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ==================== TAB: VENTILATIONS ==================== -->
<section id="tab-ventilations-content" class="tab-content hidden space-y-6">
  <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h3 class="text-lg font-bold text-slate-800">Historique Global de Ventilation (Audit)</h3>
        <p class="text-xs text-slate-500 mt-1">Visualisez l'affectation automatique de chaque versement.</p>
      </div>
      <div class="relative w-full sm:w-64">
        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
          <i class="fa-solid fa-magnifying-glass text-xs"></i>
        </span>
        <input type="text" id="search-ventilations" oninput="filterVentilations()" placeholder="Rechercher..." 
          class="w-full pl-9 pr-3 py-2 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:bg-white text-xs">
      </div>
    </div>

    <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
            <th class="py-4 px-6">Date</th>
            <th class="py-4 px-6">Apprenant</th>
            <th class="py-4 px-6">Versement Encaissé</th>
            <th class="py-4 px-6">Ventilation Détaillée</th>
            <th class="py-4 px-6">Mode</th>
            <th class="py-4 px-6 text-right">Rapport</th>
          </tr>
        </thead>
        <tbody id="tbl-ventilations" class="divide-y divide-slate-100 text-sm text-slate-700">
          <?php foreach ($activities as $act): ?>
            <tr class="hover:bg-slate-50 transition-colors">
              <td class="py-4 px-6 text-slate-500 font-semibold"><?= htmlspecialchars($act['date']) ?></td>
              <td class="py-4 px-6 font-bold text-slate-800"><?= htmlspecialchars($act['student']) ?></td>
              <td class="py-4 px-6 text-slate-800 font-bold"><?= number_format($act['amount']) ?> CFA</td>
              <td class="py-4 px-6 font-semibold text-slate-600"><?= htmlspecialchars($act['split']) ?></td>
              <td class="py-4 px-6"><span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-xs font-semibold"><?= htmlspecialchars($act['mode']) ?></span></td>
              <td class="py-4 px-6 text-right">
                <button onclick="openAuditModal(<?= htmlspecialchars(json_encode($act)) ?>)" class="text-purple-600 hover:text-purple-800 font-bold text-xs">
                  <i class="fa-solid fa-magnifying-glass-chart"></i> Rapporter
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ==================== TAB: CAMPAIGNS ==================== -->
<section id="tab-campaigns-content" class="tab-content hidden space-y-6">
  <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-6">
    <div>
      <h3 class="text-lg font-bold text-slate-800">Suivi Global des Campagnes d'Événements</h3>
      <p class="text-xs text-slate-500 mt-1">Supervision de l'état d'avancement des cotisations exceptionnelles et cas sociaux.</p>
    </div>

    <!-- Active Campaigns list -->
    <div class="space-y-4">
      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Campagnes Actives (Lecture Seule)</h4>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php foreach ($campaigns as $c): 
          if ($c['active']):
            $pct = ($c['target'] > 0) ? min(($c['collected'] / $c['target']) * 100, 100) : 100;
        ?>
          <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 space-y-4">
            <div class="flex items-center justify-between">
              <h5 class="font-bold text-slate-800 text-base"><?= htmlspecialchars($c['name']) ?></h5>
              <span class="text-xs font-bold text-purple-600 bg-purple-50 px-2 py-0.5 rounded border border-purple-100"><?= round($pct) ?>%</span>
            </div>
            
            <div class="space-y-1.5">
              <div class="w-full bg-slate-200 rounded-full h-2">
                <div class="bg-purple-500 h-2 rounded-full" style="width: <?= $pct ?>%"></div>
              </div>
              <div class="flex justify-between text-xs text-slate-500 font-semibold">
                <span>Collecté: <strong><?= number_format($c['collected']) ?> CFA</strong></span>
                <span>Objectif: <strong><?= number_format($c['target']) ?> CFA</strong></span>
              </div>
            </div>
            
            <div class="flex justify-between items-center text-xs text-slate-400 font-semibold border-t border-slate-200 pt-3">
              <span><i class="fa-solid fa-clock mr-1"></i> <?= $c['daysLeft'] ?> jours restants</span>
              <span><i class="fa-solid fa-users mr-1"></i> <?= $c['participants'] ?> participants</span>
            </div>
          </div>
        <?php 
          endif;
        endforeach; 
        ?>
      </div>
    </div>

    <hr class="border-slate-100">

    <!-- Closed Campaigns list -->
    <div class="space-y-4">
      <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider">Archives / Campagnes Clôturées</h4>
      <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
              <th class="py-4 px-6">Nom</th>
              <th class="py-4 px-6">Date de Clôture</th>
              <th class="py-4 px-6">Type</th>
              <th class="py-4 px-6">Total Collecté</th>
              <th class="py-4 px-6">Statut</th>
            </tr>
          </thead>
          <tbody id="tbl-closed-campaigns" class="divide-y divide-slate-100 text-sm text-slate-700">
            <?php foreach ($campaigns as $c): 
              if (!$c['active']):
            ?>
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="py-4 px-6 font-bold text-slate-800"><?= htmlspecialchars($c['name']) ?></td>
                <td class="py-4 px-6 text-slate-500 font-semibold"><?= htmlspecialchars($c['endDate']) ?></td>
                <td class="py-4 px-6"><span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-xs font-semibold"><?= htmlspecialchars($c['type']) ?></span></td>
                <td class="py-4 px-6 text-slate-800 font-extrabold"><?= number_format($c['collected'] ?? $c['amount']) ?> CFA</td>
                <td class="py-4 px-6"><span class="bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full text-xs font-semibold">Clôturée</span></td>
              </tr>
            <?php 
              endif;
            endforeach; 
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>

<!-- Audit detail modal mock -->
<div id="auditDetailModal" class="fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center hidden p-4 backdrop-blur-sm">
  <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden border border-slate-100 transform scale-95 transition-transform duration-300">
    <div class="bg-slate-900 text-white px-6 py-4 flex items-center justify-between">
      <h4 class="font-bold text-base">Rapport de Ventilation N°124</h4>
      <button onclick="closeAuditModal()" class="text-slate-400 hover:text-white transition-colors">
        <i class="fa-solid fa-xmark text-lg"></i>
      </button>
    </div>
    <div class="p-6 space-y-4" id="audit-modal-content">
      <!-- Rempli par JS -->
    </div>
  </div>
</div>

<script>
  function switchTab(tabName) {
    const titles = {
      'dashboard': 'Vue d\'Audit',
      'students': 'Annuaire de la Classe',
      'ventilations': 'Historique Global de Ventilation',
      'campaigns': 'Suivi des Campagnes d\'Événements'
    };

    const mainTitle = document.getElementById('tabTitle');
    if (mainTitle) mainTitle.innerText = titles[tabName] || 'Vue d\'Audit';

    document.querySelectorAll('.tab-content').forEach(section => section.classList.add('hidden'));
    const contentSec = document.getElementById(`tab-${tabName}-content`);
    if (contentSec) contentSec.classList.remove('hidden');

    document.querySelectorAll('.sidebar-link').forEach(btn => btn.classList.remove('active'));
    const btn = document.getElementById(`btn-${tabName}`);
    if (btn) btn.classList.add('active');

    // Mettre à jour l'url sans recharger
    const url = new URL(window.location);
    url.searchParams.set('tab', tabName);
    window.history.pushState({}, '', url);

    document.getElementById('sidebar').classList.add('-translate-x-full');
    document.getElementById('sidebarOverlay').classList.add('hidden');
  }

  function filterStudents() {
    const query = document.getElementById('search-student').value.toLowerCase();
    const rows = document.querySelectorAll('#tbl-students tr');
    rows.forEach(row => {
      if (row.innerText.toLowerCase().includes(query)) {
        row.classList.remove('hidden');
      } else {
        row.classList.add('hidden');
      }
    });
  }

  function filterVentilations() {
    const query = document.getElementById('search-ventilations').value.toLowerCase();
    const rows = document.querySelectorAll('#tbl-ventilations tr');
    rows.forEach(row => {
      if (row.innerText.toLowerCase().includes(query)) {
        row.classList.remove('hidden');
      } else {
        row.classList.add('hidden');
      }
    });
  }

  function openAuditModal(act) {
    const content = document.getElementById('audit-modal-content');
    content.innerHTML = `
      <div class="border-b border-slate-100 pb-4 text-center">
        <p class="text-xs text-slate-400">Rapport de Trésorerie CotiPro</p>
        <h5 class="text-lg font-extrabold text-slate-900 mt-1">AUDIT DE VENTILATION</h5>
        <span class="text-xs bg-purple-50 text-purple-700 px-2.5 py-0.5 rounded-full border border-purple-200 mt-2 inline-block">LECTURE SEULE</span>
      </div>

      <div class="space-y-4 py-4 text-xs font-semibold text-slate-700">
        <div class="flex justify-between">
          <span class="text-slate-400">Date versement :</span>
          <span class="text-slate-900 font-bold">${act.date}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-400">Apprenant :</span>
          <span class="text-slate-900 font-bold">${act.student}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-400">Montant :</span>
          <span class="text-slate-950 font-extrabold text-sm">${new Intl.NumberFormat('fr-FR').format(act.amount)} CFA</span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-400">Mode d'encaissement :</span>
          <span class="text-slate-900 font-bold">${act.mode}</span>
        </div>
        <div class="border-t border-slate-100 pt-3">
          <p class="text-[10px] text-slate-400 uppercase tracking-wider mb-2">Répartition sur les Échéances</p>
          <div class="bg-slate-50 border border-slate-200 rounded-xl p-3 space-y-2">
            <div class="flex justify-between">
              <span class="text-slate-600">${act.split}</span>
              <span class="text-emerald-600 font-bold">Ventilé</span>
            </div>
          </div>
        </div>
      </div>

      <div class="flex justify-end pt-4 border-t border-slate-100">
        <button onclick="closeAuditModal()" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-all w-full text-center shadow-md">
          Fermer le Rapport
        </button>
      </div>
    `;

    document.getElementById('auditDetailModal').classList.remove('hidden');
  }

  function closeAuditModal() {
    document.getElementById('auditDetailModal').classList.add('hidden');
  }
</script>
