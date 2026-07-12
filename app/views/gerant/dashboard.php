<!-- Tableau de Bord Gérant - Rendu Dynamique PHP -->

<!-- Overview Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
  <!-- Card: Caisse -->
  <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm relative overflow-hidden border-t-4 border-t-emerald-500">
    <div class="flex items-center justify-between mb-4">
      <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Caisse Totale</span>
      <div class="w-10 h-10 rounded-xl bg-emerald-50/50 text-emerald-600 flex items-center justify-center">
        <i class="fa-solid fa-wallet text-lg"></i>
      </div>
    </div>
    <div class="flex items-baseline gap-2">
      <span class="text-3xl font-extrabold text-slate-900"><?= number_format($caisse) ?></span>
      <span class="text-sm font-semibold text-slate-500">CFA</span>
    </div>
    <p class="text-xs text-slate-400 mt-2"><span class="text-emerald-500 font-semibold"><i class="fa-solid fa-arrow-trend-up"></i> +12%</span> ce mois-ci</p>
  </div>

  <!-- Card: Retards -->
  <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm relative overflow-hidden border-t-4 border-t-rose-500">
    <div class="flex items-center justify-between mb-4">
      <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Retards Cumulés</span>
      <div class="w-10 h-10 rounded-xl bg-rose-50/50 text-rose-600 flex items-center justify-center">
        <i class="fa-solid fa-triangle-exclamation text-lg"></i>
      </div>
    </div>
    <div class="flex items-baseline gap-2">
      <span class="text-3xl font-extrabold text-slate-900"><?= number_format($retards) ?></span>
      <span class="text-sm font-semibold text-slate-500">CFA</span>
    </div>
    <p class="text-xs text-slate-400 mt-2">
      <span class="text-rose-500 font-semibold">
        <?php 
          $lateCount = count(array_filter($students, function($s){ return $s['status'] === 'En retard'; }));
          echo $lateCount;
        ?> apprenants
      </span> en retard
    </p>
  </div>

  <!-- Card: Campagnes Actives -->
  <div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm relative overflow-hidden border-t-4 border-t-blue-500">
    <div class="flex items-center justify-between mb-4">
      <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Campagnes Actives</span>
      <div class="w-10 h-10 rounded-xl bg-blue-50/50 text-blue-600 flex items-center justify-center">
        <i class="fa-solid fa-bullhorn text-lg"></i>
      </div>
    </div>
    <div class="flex items-baseline gap-2">
      <span class="text-3xl font-extrabold text-slate-900">
        <?php 
          $activeCamps = count(array_filter($campaigns, function($c){ return $c['active']; }));
          echo $activeCamps;
        ?>
      </span>
      <span class="text-sm font-semibold text-slate-500">Campagnes</span>
    </div>
    <p class="text-xs text-slate-400 mt-2"><span class="text-blue-500 font-semibold">En cours</span> de collecte</p>
  </div>
</div>

<!-- ==================== TAB: DASHBOARD ==================== -->
<section id="tab-dashboard-content" class="tab-content space-y-6">
  <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Alerts Column -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 lg:col-span-2 space-y-4">
      <div class="flex items-center justify-between">
        <h3 class="text-lg font-bold text-slate-800">Alertes & Retards</h3>
        <button onclick="switchTab('students')" class="text-xs text-emerald-500 hover:text-emerald-600 font-bold transition-all">Tout voir</button>
      </div>
      
      <div class="overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse">
          <thead>
            <tr class="border-b border-slate-100 text-xs font-bold text-slate-500 uppercase">
              <th class="py-3">Nom</th>
              <th class="py-3">Montant Dû</th>
              <th class="py-3">Semaines</th>
              <th class="py-3 text-right">Action</th>
            </tr>
          </thead>
          <tbody id="tbl-alertes" class="divide-y divide-slate-100 text-sm text-slate-700">
            <?php 
            $hasLates = false;
            foreach ($students as $s): 
              if ($s['status'] === 'En retard'):
                $hasLates = true;
            ?>
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="py-3 font-semibold text-slate-800"><?= htmlspecialchars($s['name']) ?></td>
                <td class="py-3 text-rose-600 font-bold"><?= number_format($s['due']) ?> CFA</td>
                <td class="py-3 text-xs">
                  <span class="bg-rose-50 text-rose-600 border border-rose-100 font-semibold px-2 py-0.5 rounded-full">
                    <?= ceil($s['due'] / 5000) ?> sem
                  </span>
                </td>
                <td class="py-3 text-right">
                  <button onclick="relancerStudent('<?= htmlspecialchars($s['name']) ?>')" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-1.5 px-3 rounded-lg flex items-center gap-1.5 ml-auto transition-colors">
                    <i class="fa-regular fa-paper-plane"></i>
                    <span>Relancer</span>
                  </button>
                </td>
              </tr>
            <?php 
              endif;
            endforeach; 
            if (!$hasLates):
            ?>
              <tr>
                <td colspan="4" class="py-4 text-center text-slate-400 italic">Aucun retard détecté pour le moment.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Recent Activities Column -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
      <h3 class="text-lg font-bold text-slate-800">Dernières Activités</h3>
      
      <div id="activity-list" class="space-y-4 relative before:absolute before:inset-y-1 before:left-5 before:w-[2px] before:bg-slate-100">
        <?php if (empty($activities)): ?>
          <p class="text-xs text-slate-400 italic text-center py-6">Aucune activité enregistrée.</p>
        <?php else: ?>
          <?php foreach (array_slice($activities, 0, 5) as $act): ?>
            <div class="flex items-start gap-4 relative z-10">
              <div class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center text-emerald-400 font-extrabold text-sm shadow-sm border border-slate-800 shrink-0">
                <?= htmlspecialchars(substr($act['student'], 0, 1)) ?>
              </div>
              <div class="flex-1 min-w-0">
                <div class="flex items-center justify-between">
                  <p class="text-sm font-bold text-slate-900 truncate"><?= htmlspecialchars($act['student']) ?></p>
                  <span class="text-[11px] font-bold text-slate-900 shrink-0"><?= number_format($act['amount']) ?> CFA</span>
                </div>
                <div class="flex items-center justify-between mt-0.5">
                  <p class="text-xs text-slate-500 truncate"><?= htmlspecialchars($act['subtitle']) ?></p>
                  <span class="text-[10px] text-slate-400"><?= htmlspecialchars($act['time'] ?? 'Récemment') ?></span>
                </div>
                <span class="inline-block text-[9px] bg-emerald-50 text-emerald-600 border border-emerald-100 font-extrabold px-1.5 py-0.2 rounded mt-1.5">Ventilé</span>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

  </div>
</section>

<!-- ==================== TAB: STUDENTS ==================== -->
<section id="tab-students-content" class="tab-content hidden space-y-6">
  <!-- Main Students Table Card -->
  <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
    <!-- Controls Panel -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
      <h3 class="text-lg font-bold text-slate-800">Annuaire des Apprenants</h3>
      <div class="flex flex-wrap items-center gap-3">
        <div class="relative w-full sm:w-64">
          <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
            <i class="fa-solid fa-magnifying-glass text-xs"></i>
          </span>
          <input type="text" id="search-student" oninput="filterStudents()" placeholder="Rechercher par nom..." 
            class="w-full pl-9 pr-3 py-2 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white text-xs">
        </div>
        <button onclick="openAddStudentModal()" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow-md shadow-emerald-500/10 transition-colors">
          <i class="fa-solid fa-plus"></i>
          <span>Ajouter un Apprenant</span>
        </button>
      </div>
    </div>

    <!-- Responsive Table -->
    <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
            <th class="py-4 px-6">Apprenant</th>
            <th class="py-4 px-6">Classe</th>
            <th class="py-4 px-6">Total Payé (CFA)</th>
            <th class="py-4 px-6">Reste à Payer (CFA)</th>
            <th class="py-4 px-6">Statut</th>
            <th class="py-4 px-6 text-right">Actions</th>
          </tr>
        </thead>
        <tbody id="tbl-students" class="divide-y divide-slate-100 text-sm text-slate-700">
          <?php foreach ($students as $s): 
            $badgeColor = $s['status'] === 'À jour' ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-rose-50 text-rose-600 border-rose-100';
          ?>
            <tr class="hover:bg-slate-50/80 transition-colors">
              <td class="py-4 px-6 flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold border border-slate-200">
                  <?php 
                    $initials = array_map(function($n){ return substr($n, 0, 1); }, explode(' ', $s['name']));
                    echo htmlspecialchars(implode('', $initials)); 
                  ?>
                </div>
                <div>
                  <p class="font-bold text-slate-800"><?= htmlspecialchars($s['name']) ?></p>
                  <p class="text-xs text-slate-400 font-medium"><?= htmlspecialchars($s['matricule']) ?></p>
                </div>
              </td>
              <td class="py-4 px-6 text-slate-500 font-semibold"><?= htmlspecialchars($s['class']) ?></td>
              <td class="py-4 px-6 text-slate-800 font-bold"><?= number_format($s['paid']) ?></td>
              <td class="py-4 px-6 font-bold <?= $s['due'] > 0 ? 'text-rose-600' : 'text-slate-400' ?>"><?= number_format($s['due']) ?></td>
              <td class="py-4 px-6">
                <span class="inline-block text-xs font-semibold px-2.5 py-0.5 rounded-full border <?= $badgeColor ?>"><?= htmlspecialchars($s['status']) ?></span>
              </td>
              <td class="py-4 px-6 text-right space-x-2">
                <button onclick="alert('Édition de l\'apprenant: <?= htmlspecialchars($s['name']) ?>')" class="text-slate-400 hover:text-slate-600 text-sm transition-colors"><i class="fa-solid fa-pen-to-square"></i></button>
                <a href="<?= BASE_URL ?>/gerant/apprenants/delete?id=<?= $s['id'] ?>" onclick="return confirm('Voulez-vous vraiment retirer cet apprenant ?')" class="text-slate-400 hover:text-rose-600 text-sm transition-colors">
                  <i class="fa-solid fa-trash-can"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ==================== TAB: PAYMENTS ==================== -->
<section id="tab-payments-content" class="tab-content hidden space-y-6">
  <div class="grid grid-cols-1 lg:grid-cols-5 gap-6">
    
    <!-- Saisie Panel -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 lg:col-span-2 space-y-6">
      <div>
        <h3 class="text-lg font-bold text-slate-800">Saisir un Versement</h3>
        <p class="text-xs text-slate-500 mt-1">Enregistrez un paiement et ventilez-le automatiquement sur les échéances.</p>
      </div>

      <form id="paymentForm" onsubmit="calculateVentilation(event)" class="space-y-4">
        <!-- Apprenant -->
        <div>
          <label for="payment-student" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Apprenant</label>
          <select id="payment-student" required class="w-full px-3 py-3 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm transition-all duration-150">
            <option value="" disabled selected>Choisir un étudiant...</option>
            <?php foreach ($students as $s): ?>
              <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?> (<?= htmlspecialchars($s['class']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </div>

        <!-- Montant -->
        <div>
          <label for="payment-amount" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Montant du versement (CFA)</label>
          <input type="number" id="payment-amount" required min="500" step="500" placeholder="Ex: 15000"
            class="w-full px-3 py-3 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm transition-all duration-150">
        </div>

        <!-- Date -->
        <div>
          <label for="payment-date" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Date de réception</label>
          <input type="date" id="payment-date" required value="<?= date('Y-m-d') ?>"
            class="w-full px-3 py-3 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm transition-all duration-150">
        </div>

        <!-- Mode de paiement -->
        <div>
          <label for="payment-mode" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Mode de paiement</label>
          <select id="payment-mode" class="w-full px-3 py-3 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm transition-all duration-150">
            <option value="Espèces">Espèces</option>
            <option value="Wave">Wave</option>
            <option value="Orange Money">Orange Money</option>
            <option value="Virement">Virement</option>
          </select>
        </div>

        <button type="submit" class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-bold py-3 rounded-xl shadow-lg shadow-emerald-500/10 transition-colors text-sm flex items-center justify-center gap-2">
          <i class="fa-solid fa-calculator"></i>
          <span>Calculer la ventilation</span>
        </button>
      </form>
    </div>

    <!-- Ventilation Output Panel -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 lg:col-span-3 flex flex-col justify-between min-h-[400px]">
      
      <div id="ventilation-placeholder" class="flex-1 flex flex-col items-center justify-center text-center p-6 space-y-4">
        <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center text-slate-400 text-2xl">
          <i class="fa-solid fa-calculator"></i>
        </div>
        <div>
          <h4 class="text-sm font-bold text-slate-700">Aucun calcul effectué</h4>
          <p class="text-xs text-slate-400 max-w-xs mx-auto mt-1">Saisissez les informations du paiement à gauche pour estimer la répartition sur les cotisations.</p>
        </div>
      </div>

      <!-- Ventilation Details (Hidden initially) -->
      <div id="ventilation-details" class="hidden flex-1 flex flex-col space-y-6">
        
        <!-- Success Banner -->
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex gap-3">
          <i class="fa-solid fa-circle-check text-emerald-500 text-lg mt-0.5"></i>
          <div>
            <h5 class="text-xs font-bold text-emerald-800">Ventilation Réussie</h5>
            <p id="ventilation-success-message" class="text-xs text-emerald-600 mt-0.5">Le montant a été ventilé avec succès sur les échéances.</p>
          </div>
        </div>

        <!-- Allocation Table -->
        <div class="flex-1 space-y-3">
          <div class="flex justify-between items-center">
            <h4 class="text-sm font-bold text-slate-800">Détails de l'Affectation</h4>
            <span class="text-xs font-semibold text-slate-500">TOTAL ALLOUÉ: <strong id="ventilation-total-allocated" class="text-slate-800">0 CFA</strong></span>
          </div>

          <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
            <table class="w-full text-left border-collapse text-xs">
              <thead>
                <tr class="bg-slate-50 border-b border-slate-100 font-bold text-slate-500 uppercase tracking-wider">
                  <th class="py-3 px-4">Cible (Échéance)</th>
                  <th class="py-3 px-4">Reste Dû (Avant)</th>
                  <th class="py-3 px-4">Montant Alloué</th>
                  <th class="py-3 px-4">Nouveau Statut</th>
                </tr>
              </thead>
              <tbody id="tbl-ventilation-affectation" class="divide-y divide-slate-100 text-slate-700">
                <!-- Généré par JS -->
              </tbody>
            </table>
          </div>
        </div>

        <!-- Actions -->
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
          <button type="button" onclick="cancelVentilation()" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 text-xs font-bold transition-all">
            Annuler
          </button>
          <button type="button" onclick="confirmPayment()" class="px-5 py-2.5 rounded-xl bg-brand-sidebar hover:bg-slate-800 text-white text-xs font-bold transition-all flex items-center gap-2 shadow-md">
            <i class="fa-solid fa-cloud-arrow-up"></i>
            <span>Enregistrer définitivement le paiement</span>
          </button>
        </div>

      </div>

    </div>

  </div>
</section>

<!-- ==================== TAB: CAMPAIGNS ==================== -->
<section id="tab-campaigns-content" class="tab-content hidden space-y-6">
  
  <!-- Campaigns Header -->
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
      <h3 class="text-lg font-bold text-slate-800">Gestion des Campagnes</h3>
      <p class="text-xs text-slate-500 mt-1">Gérez et suivez les initiatives de solidarité et de financement.</p>
    </div>
    <button onclick="openAddCampaignModal()" class="flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-bold py-2.5 px-4 rounded-xl shadow-md shadow-emerald-500/10 transition-colors">
      <i class="fa-solid fa-plus"></i>
      <span>Créer une Campagne</span>
    </button>
  </div>

  <!-- Active Campaigns -->
  <div class="space-y-4">
    <h4 class="text-sm font-bold text-slate-500 uppercase tracking-wider">Campagnes Actives</h4>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="grid-active-campaigns">
      <?php foreach ($campaigns as $c): 
        if ($c['active']):
          $pct = ($c['target'] > 0) ? min(($c['collected'] / $c['target']) * 100, 100) : 100;
      ?>
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4 flex flex-col justify-between">
          <div class="space-y-2">
            <div class="flex items-center justify-between">
              <span class="text-[10px] bg-emerald-50 text-emerald-600 border border-emerald-100 font-bold px-2 py-0.5 rounded-full flex items-center gap-1">
                <i class="fa-solid fa-hourglass-half"></i> <?= $c['daysLeft'] ?> jours restants
              </span>
              <span class="text-xs text-slate-400 font-bold"><?= round($pct) ?>%</span>
            </div>
            <h4 class="font-bold text-slate-800 text-base line-clamp-1"><?= htmlspecialchars($c['name']) ?></h4>
            <p class="text-xs text-slate-500 leading-relaxed line-clamp-2"><?= htmlspecialchars($c['desc']) ?></p>
          </div>
          
          <div class="space-y-2 pt-2">
            <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
              <div class="bg-emerald-500 h-full rounded-full transition-all duration-500" style="width: <?= $pct ?>%"></div>
            </div>
            <div class="flex justify-between text-xs font-semibold text-slate-400">
              <span>Collecté: <strong class="text-slate-800"><?= number_format($c['collected']) ?></strong></span>
              <span>Objectif: <strong class="text-slate-800"><?= number_format($c['target']) ?> CFA</strong></span>
            </div>
          </div>
          
          <div class="flex items-center justify-between border-t border-slate-100 pt-4 mt-2">
            <span class="text-xs font-semibold text-slate-400"><i class="fa-solid fa-users text-slate-500 mr-1"></i> <?= $c['participants'] ?> participants</span>
            <button onclick="alert('Module de gestion détaillé de la campagne')" class="text-slate-900 hover:text-slate-700 text-xs font-bold transition-all">Gérer ></button>
          </div>
        </div>
      <?php 
        endif;
      endforeach; 
      ?>

      <!-- Template Card for new initiative -->
      <div class="border-2 border-dashed border-slate-200 hover:border-emerald-400 bg-slate-50/50 hover:bg-emerald-50/10 rounded-2xl p-6 flex flex-col items-center justify-center text-center cursor-pointer group transition-all duration-200" onclick="openAddCampaignModal()">
        <div class="w-12 h-12 rounded-full bg-white shadow-sm border border-slate-100 flex items-center justify-center text-slate-400 group-hover:text-emerald-500 group-hover:scale-115 transition-all">
          <i class="fa-solid fa-plus text-base"></i>
        </div>
        <h4 class="font-bold text-slate-700 text-sm mt-4">Nouvelle Initiative</h4>
        <p class="text-xs text-slate-400 max-w-[200px] mt-1.5">Lancez une nouvelle campagne de collecte de fonds ou de solidarité.</p>
        <button class="mt-4 px-4 py-2 border border-slate-200 group-hover:border-emerald-300 group-hover:bg-white text-slate-700 text-xs font-bold rounded-xl transition-all">Créer</button>
      </div>
    </div>
  </div>

  <!-- Closed Campaigns -->
  <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
    <h4 class="text-sm font-bold text-slate-800">Campagnes Clôturées</h4>

    <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
            <th class="py-4 px-6">Nom de la Campagne</th>
            <th class="py-4 px-6">Date de Fin</th>
            <th class="py-4 px-6">Type</th>
            <th class="py-4 px-6">Montant Final</th>
            <th class="py-4 px-6">Statut</th>
            <th class="py-4 px-6 text-right">Actions</th>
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
              <td class="py-4 px-6">
                <span class="inline-block text-xs font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200">Clôturé</span>
              </td>
              <td class="py-4 px-6 text-right">
                <button onclick="alert('Consultation des archives')" class="text-slate-400 hover:text-slate-600 transition-colors"><i class="fa-regular fa-eye"></i></button>
              </td>
            </tr>
          <?php 
            endif;
          endforeach; 
          ?>
        </tbody>
      </table>
    </div>
  </div>

</section>

<!-- ==================== MODALS ==================== -->

<!-- Modal: Ajouter un Apprenant -->
<div id="addStudentModal" class="fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center hidden p-4 backdrop-blur-sm">
  <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden border border-slate-100 transform scale-95 transition-transform duration-300">
    <div class="bg-brand-sidebar text-white px-6 py-4 flex items-center justify-between">
      <h4 class="font-bold text-base">Ajouter un Apprenant</h4>
      <button onclick="closeAddStudentModal()" class="text-slate-400 hover:text-white transition-colors">
        <i class="fa-solid fa-xmark text-lg"></i>
      </button>
    </div>
    <form id="addStudentForm" method="POST" action="<?= BASE_URL ?>/gerant/apprenants/create" class="p-6 space-y-4">
      <div>
        <label for="new-student-name" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Nom complet</label>
        <input type="text" name="name" id="new-student-name" required placeholder="Ex: Amadou Diallo"
          class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>
      <div>
        <label for="new-student-matricule" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Matricule</label>
        <input type="text" name="matricule" id="new-student-matricule" required placeholder="Ex: APP-2026-0120"
          class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>
      <div>
        <label for="new-student-class" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Classe</label>
        <input type="text" name="class" id="new-student-class" readonly value="Dev Web Mobile"
          class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-100 text-slate-500 text-sm focus:outline-none cursor-not-allowed">
      </div>
      <div>
        <label for="new-student-password" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Mot de passe de connexion</label>
        <input type="password" name="password" id="new-student-password" required placeholder="Ex: apprenant123"
          class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>
      <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
        <button type="button" onclick="closeAddStudentModal()" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors">Annuler</button>
        <button type="submit" class="px-4 py-2 bg-emerald-500 text-white rounded-xl text-xs font-bold hover:bg-emerald-600 shadow-md shadow-emerald-500/10 transition-colors">Créer l'Apprenant</button>
      </div>
    </form>
  </div>
</div>

<!-- Modal: Créer une Campagne -->
<div id="addCampaignModal" class="fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center hidden p-4 backdrop-blur-sm">
  <div class="bg-white rounded-2xl w-full max-w-md shadow-2xl overflow-hidden border border-slate-100 transform scale-95 transition-transform duration-300">
    <div class="bg-brand-sidebar text-white px-6 py-4 flex items-center justify-between">
      <h4 class="font-bold text-base">Créer une Nouvelle Campagne</h4>
      <button onclick="closeAddCampaignModal()" class="text-slate-400 hover:text-white transition-colors">
        <i class="fa-solid fa-xmark text-lg"></i>
      </button>
    </div>
    <form id="addCampaignForm" method="POST" action="<?= BASE_URL ?>/gerant/campagnes/create" class="p-6 space-y-4">
      <div>
        <label for="new-camp-name" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Nom de l'initiative</label>
        <input type="text" name="name" id="new-camp-name" required placeholder="Ex: Solidarité Décès Parent"
          class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>
      <div>
        <label for="new-camp-type" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Type de Cotisation</label>
        <select name="type" id="new-camp-type" onchange="adjustCampaignForm(this.value)" class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
          <option value="Cas Social (Décès)">Cas Social (Décès) - Montant Libre, Date de fin 7 jours strict</option>
          <option value="Anniversaire">Anniversaire - Montant Fixe (2000 CFA)</option>
          <option value="Autre Initiative">Autre Événement - Montant Fixe, Limite personnalisée</option>
        </select>
      </div>
      <div id="container-camp-amount">
        <label for="new-camp-amount" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Montant ciblé (CFA)</label>
        <input type="number" name="target" id="new-camp-amount" disabled placeholder="Montant libre"
          class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-100 text-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>
      <div id="container-camp-deadline">
        <label for="new-camp-deadline" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Date limite</label>
        <input type="date" name="deadline" id="new-camp-deadline" disabled
          class="w-full px-3 py-2.5 border border-slate-200 rounded-xl bg-slate-100 text-slate-500 text-sm focus:outline-none focus:ring-2 focus:ring-emerald-500">
      </div>
      <div class="flex justify-end gap-3 pt-4 border-t border-slate-100">
        <button type="button" onclick="closeAddCampaignModal()" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors">Annuler</button>
        <button type="submit" class="px-4 py-2 bg-emerald-500 text-white rounded-xl text-xs font-bold hover:bg-emerald-600 shadow-md shadow-emerald-500/10 transition-colors">Lancer l'Initiative</button>
      </div>
    </form>
  </div>
</div>

<script>
  let tempPayment = null;

  function switchTab(tabName) {
    const titles = {
      'dashboard': 'Aperçu Général',
      'students': 'Annuaire des Apprenants',
      'payments': 'Saisir un Versement',
      'campaigns': 'Gestion des Campagnes'
    };

    const mainTitle = document.getElementById('tabTitle');
    if (mainTitle) mainTitle.innerText = titles[tabName] || 'Gérant';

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

  function relancerStudent(name) {
    alert(`Relance automatique envoyée par SMS/Email à ${name} !`);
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

  // Modals Students
  function openAddStudentModal() {
    document.getElementById('addStudentModal').classList.remove('hidden');
  }
  function closeAddStudentModal() {
    document.getElementById('addStudentModal').classList.add('hidden');
    document.getElementById('addStudentForm').reset();
  }

  // Modals Campaigns
  function openAddCampaignModal() {
    document.getElementById('addCampaignModal').classList.remove('hidden');
  }
  function closeAddCampaignModal() {
    document.getElementById('addCampaignModal').classList.add('hidden');
    document.getElementById('addCampaignForm').reset();
  }

  function adjustCampaignForm(val) {
    const amountInput = document.getElementById('new-camp-amount');
    const dateInput = document.getElementById('new-camp-deadline');
    
    if (val === 'Cas Social (Décès)') {
      amountInput.disabled = true;
      amountInput.value = '';
      amountInput.classList.replace('bg-white', 'bg-slate-100');
      dateInput.disabled = true;
      dateInput.value = '';
      dateInput.classList.replace('bg-white', 'bg-slate-100');
    } else {
      amountInput.disabled = false;
      amountInput.classList.replace('bg-slate-100', 'bg-white');
      dateInput.disabled = false;
      dateInput.classList.replace('bg-slate-100', 'bg-white');
    }
  }

  // Ventilation simulation AJAX
  function calculateVentilation(e) {
    e.preventDefault();
    
    const studentId = document.getElementById('payment-student').value;
    const amount = document.getElementById('payment-amount').value;
    const date = document.getElementById('payment-date').value;
    const mode = document.getElementById('payment-mode').value;
    
    if (!studentId || !amount) return;

    fetch('<?= BASE_URL ?>/gerant/paiements/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            action: 'simulate',
            student_id: studentId,
            amount: amount,
            date: date,
            mode: mode
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('ventilation-placeholder').classList.add('hidden');
            document.getElementById('ventilation-details').classList.remove('hidden');
            
            document.getElementById('ventilation-success-message').innerText = 
              `La simulation de ventilation pour un montant de ${new Intl.NumberFormat('fr-FR').format(amount)} CFA est calculée.`;
            document.getElementById('ventilation-total-allocated').innerText = `${new Intl.NumberFormat('fr-FR').format(data.totalAllocated)} CFA`;
            
            const tbl = document.getElementById('tbl-ventilation-affectation');
            tbl.innerHTML = '';
            
            data.allocations.forEach(alloc => {
                tbl.innerHTML += `
                  <tr class="hover:bg-slate-50/50 transition-colors">
                    <td class="py-3 px-4 font-bold text-slate-800">${alloc.target}</td>
                    <td class="py-3 px-4 text-slate-500 font-semibold">${alloc.dueBefore}</td>
                    <td class="py-3 px-4 text-emerald-600 font-bold">${alloc.allocated}</td>
                    <td class="py-3 px-4"><span class="bg-emerald-50 text-emerald-600 border border-emerald-100 font-bold px-2 py-0.5 rounded text-[10px]">${alloc.status}</span></td>
                  </tr>
                `;
            });

            tempPayment = {
                studentId: studentId,
                amount: amount,
                date: date,
                mode: mode
            };
        } else {
            alert(data.message || 'Erreur lors du calcul');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Erreur réseau lors de la simulation de la ventilation.');
    });
  }

  function cancelVentilation() {
    document.getElementById('paymentForm').reset();
    document.getElementById('ventilation-details').classList.add('hidden');
    document.getElementById('ventilation-placeholder').classList.remove('hidden');
    tempPayment = null;
  }

  function confirmPayment() {
    if (!tempPayment) return;

    fetch('<?= BASE_URL ?>/gerant/paiements/create', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            action: 'confirm',
            student_id: tempPayment.studentId,
            amount: tempPayment.amount,
            date: tempPayment.date,
            mode: tempPayment.mode
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert('Paiement enregistré et ventilé avec succès dans la session !');
            window.location.href = '<?= BASE_URL ?>/gerant/dashboard?tab=payments';
        } else {
            alert(data.message || 'Erreur lors de la validation');
        }
    })
    .catch(err => {
        console.error(err);
        alert('Erreur réseau lors de la confirmation du paiement.');
    });
  }
</script>
