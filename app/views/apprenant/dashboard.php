<!-- Espace Apprenant - Rendu Dynamique PHP -->

<!-- Header Welcome -->
<div class="mb-6">
  <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Bonjour, <?= htmlspecialchars($user['name']) ?></h2>
  <p class="text-sm text-slate-500 mt-1">Voici un résumé de votre situation financière pour l'année en cours.</p>
</div>

<!-- Status & Progress Grid -->
<div class="grid grid-cols-1 lg:grid-cols-5 gap-6 mb-8">
  
  <!-- Account Status Card -->
  <?php 
    $isLate = ($student['due'] > 0);
    $cardBorder = $isLate ? 'border-t-rose-500' : 'border-t-emerald-500';
    $statusColor = $isLate ? 'text-rose-600' : 'text-emerald-600';
    $statusIconBg = $isLate ? 'bg-rose-50 text-rose-500' : 'bg-emerald-50 text-emerald-500';
    $statusIcon = $isLate ? 'fa-solid fa-circle-exclamation' : 'fa-solid fa-circle-check';
  ?>
  <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between border-t-4 <?= $cardBorder ?> transition-all duration-300">
    <div class="flex items-center gap-3">
      <div class="w-12 h-12 <?= $statusIconBg ?> rounded-2xl flex items-center justify-center">
        <i class="<?= $statusIcon ?> text-xl"></i>
      </div>
      <span class="text-sm font-bold text-slate-700 uppercase tracking-wider">Statut du Compte</span>
    </div>
    
    <div class="my-6">
      <h3 class="text-2xl font-extrabold <?= $statusColor ?>">
        <?= $isLate ? 'En retard !' : 'Vous êtes à jour !' ?>
      </h3>
      <p class="text-xs text-slate-400 mt-2 leading-relaxed">
        <?= $isLate ? 'Vous avez un retard de ' . number_format($student['due']) . ' CFA sur vos cotisations.' : 'Aucun retard de paiement n\'a été détecté sur votre dossier.' ?>
      </p>
    </div>

    <div class="border-t border-slate-100 pt-4 flex items-center justify-between text-xs text-slate-500 font-semibold">
      <span>Date limite de régularisation</span>
      <span class="text-slate-800 font-bold"><?= $isLate ? 'Immédiate' : 'Samedi à 00h00' ?></span>
    </div>
  </div>

  <!-- Annual Progress Card -->
  <?php 
    // Calculer le pourcentage payé (ex: sur 40 semaines totales)
    $totalWeeks = 40;
    $paidWeeksCount = 0;
    foreach ($student['weeks'] as $w => $status) {
        if ($status === 'paid') {
            $paidWeeksCount++;
        }
    }
    $pct = ($paidWeeksCount / $totalWeeks) * 100;
  ?>
  <div class="lg:col-span-3 bg-white border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
    <div class="flex items-center justify-between">
      <div>
        <h3 class="text-base font-bold text-slate-800">Progression Annuelle</h3>
        <p class="text-xs text-slate-400 mt-0.5">Avancement global des cotisations</p>
      </div>
      <span class="bg-blue-50 text-blue-600 border border-blue-100 font-extrabold text-xs px-3 py-1 rounded-full"><?= round($pct) ?>% Payé</span>
    </div>

    <!-- Visual 40-week grid (4 rows of 10) -->
    <div class="my-6 space-y-3">
      <div class="grid grid-cols-10 gap-2 h-14">
        <?php 
        for ($w = 1; $w <= 40; $w++): 
          $wStatus = $student['weeks'][$w] ?? 'unpaid';
          $color = 'bg-blue-100'; // Par défaut : à venir
          $tooltipText = "Semaine {$w} : En attente";
          
          if ($wStatus === 'paid') {
              $color = 'bg-emerald-500';
              $tooltipText = "Semaine {$w} : Payé (5 000 CFA)";
          } elseif ($w <= 30 && $wStatus === 'unpaid') {
              // Semaine échue (retard)
              $color = 'bg-rose-500';
              $tooltipText = "Semaine {$w} : En retard (5 000 CFA)";
          }
        ?>
          <div class="<?= $color ?> rounded-md hover:scale-110 transition-transform cursor-pointer relative group" title="<?= $tooltipText ?>">
            <!-- Tooltip -->
            <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-1.5 bg-slate-900 text-white text-[9px] py-1 px-2 rounded hidden group-hover:block whitespace-nowrap z-25">
              <?= $tooltipText ?>
            </div>
          </div>
        <?php endfor; ?>
      </div>
      <div class="flex justify-between text-[10px] text-slate-400 font-semibold px-0.5">
        <span>Semaine 1</span>
        <span>Semaine 40</span>
      </div>
    </div>

    <!-- Stats totals inside progress -->
    <div class="grid grid-cols-2 gap-4 border-t border-slate-100 pt-4 text-xs font-semibold">
      <div>
        <span class="text-slate-400">Total versé:</span>
        <strong class="text-emerald-600 block text-base font-extrabold mt-0.5"><?= number_format($student['paid']) ?> CFA</strong>
      </div>
      <div>
        <span class="text-slate-400">Reste dû:</span>
        <strong class="<?= $isLate ? 'text-rose-600' : 'text-slate-400' ?> block text-base font-extrabold mt-0.5"><?= number_format($student['due']) ?> CFA</strong>
      </div>
    </div>

  </div>

</div>

<!-- Recent Payments Table -->
<div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
  <h3 class="text-lg font-bold text-slate-800">Historique Récent</h3>

  <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
          <th class="py-4 px-6">Date</th>
          <th class="py-4 px-6">Description / Événement</th>
          <th class="py-4 px-6">Montant Payé</th>
          <th class="py-4 px-6">Mode</th>
          <th class="py-4 px-6 text-right">Justificatif</th>
        </tr>
      </thead>
      <tbody id="tbl-recent-history" class="divide-y divide-slate-100 text-sm text-slate-700">
        <?php if (empty($history)): ?>
          <tr>
            <td colspan="5" class="py-4 text-center text-slate-400 italic">Aucun versement récent enregistré.</td>
          </tr>
        <?php else: ?>
          <?php foreach ($history as $item): ?>
            <tr class="hover:bg-slate-50 transition-colors">
              <td class="py-4 px-6 text-slate-500 font-semibold"><?= htmlspecialchars($item['date']) ?></td>
              <td class="py-4 px-6 font-bold text-slate-800"><?= htmlspecialchars($item['subtitle']) ?></td>
              <td class="py-4 px-6 text-slate-800 font-extrabold"><?= number_format($item['amount']) ?> CFA</td>
              <td class="py-4 px-6">
                <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-xs font-semibold"><?= htmlspecialchars($item['mode']) ?></span>
              </td>
              <td class="py-4 px-6 text-right">
                <button onclick="viewReceipt(<?= htmlspecialchars(json_encode($item)) ?>)" class="text-slate-400 hover:text-slate-600 text-sm transition-colors">
                  <i class="fa-solid fa-file-invoice-dollar"></i>
                </button>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- ==================== TAB: HISTORY ==================== -->
<section id="tab-history-content" class="tab-content hidden space-y-6">
  <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h3 class="text-lg font-bold text-slate-800">Historique Complet des Paiements</h3>
        <p class="text-xs text-slate-500 mt-1">Recherchez et exportez les justificatifs de vos versements.</p>
      </div>
      <div class="relative w-full sm:w-64">
        <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
          <i class="fa-solid fa-magnifying-glass text-xs"></i>
        </span>
        <input type="text" id="search-history" oninput="filterHistory()" placeholder="Filtrer l'historique..." 
          class="w-full pl-9 pr-3 py-2 border border-slate-200 rounded-xl bg-slate-50 text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:bg-white text-xs">
      </div>
    </div>

    <div class="overflow-x-auto custom-scrollbar border border-slate-100 rounded-xl">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-500 uppercase tracking-wider">
            <th class="py-4 px-6">N° Reçu</th>
            <th class="py-4 px-6">Date de Paiement</th>
            <th class="py-4 px-6">Description</th>
            <th class="py-4 px-6">Montant Payé</th>
            <th class="py-4 px-6">Mode</th>
            <th class="py-4 px-6 text-right">Actions</th>
          </tr>
        </thead>
        <tbody id="tbl-full-history" class="divide-y divide-slate-100 text-sm text-slate-700">
          <?php if (empty($history)): ?>
            <tr>
              <td colspan="6" class="py-4 text-center text-slate-400 italic">Aucun versement enregistré.</td>
            </tr>
          <?php else: ?>
            <?php foreach ($history as $item): ?>
              <tr class="hover:bg-slate-50 transition-colors">
                <td class="py-4 px-6 font-semibold text-slate-500">REC-2026-0<?= $item['id'] ?></td>
                <td class="py-4 px-6 text-slate-500 font-semibold"><?= htmlspecialchars($item['date']) ?></td>
                <td class="py-4 px-6 font-bold text-slate-800"><?= htmlspecialchars($item['subtitle']) ?></td>
                <td class="py-4 px-6 text-slate-800 font-bold"><?= number_format($item['amount']) ?> CFA</td>
                <td class="py-4 px-6"><span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-xs font-semibold"><?= htmlspecialchars($item['mode']) ?></span></td>
                <td class="py-4 px-6 text-right">
                  <button onclick="viewReceipt(<?= htmlspecialchars(json_encode($item)) ?>)" class="text-slate-400 hover:text-slate-600 text-sm transition-all"><i class="fa-solid fa-file-invoice-dollar"></i> Ouvrir</button>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- Reçu Modal -->
<div id="receiptModal" class="fixed inset-0 bg-slate-900/60 z-50 flex items-center justify-center hidden p-4 backdrop-blur-sm">
  <div class="bg-white rounded-2xl w-full max-w-sm shadow-2xl overflow-hidden border border-slate-100 transform scale-95 transition-transform duration-300">
    <div class="bg-slate-900 text-white px-6 py-4 flex items-center justify-between">
      <h4 class="font-bold text-base"><i class="fa-solid fa-receipt text-emerald-400 mr-2"></i>Justificatif de Paiement</h4>
      <button onclick="closeReceiptModal()" class="text-slate-400 hover:text-white transition-colors">
        <i class="fa-solid fa-xmark text-lg"></i>
      </button>
    </div>
    <div class="p-6 space-y-6 text-slate-800 text-sm" id="receipt-modal-content">
      <!-- Rempli dynamiquement -->
    </div>
  </div>
</div>

<script>
  function switchTab(tabName) {
    const titles = {
      'dashboard': 'Mon Avancement',
      'history': 'Historique des paiements'
    };

    const mainTitle = document.getElementById('tabTitle');
    if (mainTitle) mainTitle.innerText = titles[tabName] || 'Mon Avancement';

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

  function filterHistory() {
    const query = document.getElementById('search-history').value.toLowerCase();
    const rows = document.querySelectorAll('#tbl-full-history tr');
    
    rows.forEach(row => {
      if (row.innerText.toLowerCase().includes(query)) {
        row.classList.remove('hidden');
      } else {
        row.classList.add('hidden');
      }
    });
  }

  function viewReceipt(item) {
    const content = document.getElementById('receipt-modal-content');
    content.innerHTML = `
      <div class="text-center pb-4 border-b border-dashed border-slate-200">
        <p class="text-xs text-slate-400">CotiPro - Classe Dev Web Mobile</p>
        <h5 class="text-lg font-extrabold text-slate-900 mt-1">REÇU DE PAIEMENT</h5>
        <span class="text-xs font-bold text-slate-500">REC-2026-0${item.id}</span>
      </div>

      <div class="space-y-3 py-4">
        <div class="flex justify-between">
          <span class="text-slate-400">Élève :</span>
          <span class="font-bold text-slate-800">${item.student}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-400">Motif :</span>
          <span class="font-bold text-slate-800">${item.subtitle}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-400">Date versement :</span>
          <span class="font-bold text-slate-800">${item.date}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-400">Moyen de paiement :</span>
          <span class="font-bold text-slate-800">${item.mode}</span>
        </div>
        <div class="flex justify-between">
          <span class="text-slate-400">Statut transaction :</span>
          <span class="text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100 px-2 py-0.5 rounded">VENTILÉ</span>
        </div>
      </div>

      <div class="bg-slate-50 rounded-xl p-4 text-center border border-slate-100">
        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Montant total encaissé</p>
        <p class="text-2xl font-extrabold text-slate-950 mt-1">${new Intl.NumberFormat('fr-FR').format(item.amount)} CFA</p>
      </div>

      <div class="pt-4 flex justify-between gap-3">
        <button onclick="window.print()" class="flex-1 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-1.5 shadow-sm">
          <i class="fa-solid fa-print"></i> Imprimer
        </button>
        <button onclick="alert('Justificatif téléchargé au format PDF')" class="flex-1 py-2 border border-slate-200 text-slate-700 rounded-xl text-xs font-bold hover:bg-slate-50 transition-colors flex items-center justify-center gap-1.5">
          <i class="fa-solid fa-file-arrow-down"></i> PDF
        </button>
      </div>
    `;

    document.getElementById('receiptModal').classList.remove('hidden');
  }

  function closeReceiptModal() {
    document.getElementById('receiptModal').classList.add('hidden');
  }
</script>
