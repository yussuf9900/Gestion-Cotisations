<?php
// Initialisation des données de session fictives (Base de données en mémoire)

function init_session_data(): void {
    if (isset($_SESSION['initialized'])) {
        return;
    }

    // 1. Utilisateurs enregistrés (Gérant, Coach et Apprenants)
    $_SESSION['users'] = [
        'GER-2026-0001' => [
            'name' => 'Moussa Diop',
            'matricule' => 'GER-2026-0001',
            'role' => 'gerant',
            'password' => password_hash('gerant123', PASSWORD_DEFAULT)
        ],
        'COA-2026-0002' => [
            'name' => 'Birane Baila WANE',
            'matricule' => 'COA-2026-0002',
            'role' => 'coach',
            'password' => password_hash('coach123', PASSWORD_DEFAULT)
        ],
        'APP-2026-0142' => [
            'name' => 'Amadou Diallo',
            'matricule' => 'APP-2026-0142',
            'role' => 'apprenant',
            'password' => password_hash('apprenant123', PASSWORD_DEFAULT)
        ],
        'APP-2026-0188' => [
            'name' => 'Fatou Ba',
            'matricule' => 'APP-2026-0188',
            'role' => 'apprenant',
            'password' => password_hash('apprenant123', PASSWORD_DEFAULT)
        ],
        'APP-2026-0201' => [
            'name' => 'Cheikh Ndiaye',
            'matricule' => 'APP-2026-0201',
            'role' => 'apprenant',
            'password' => password_hash('apprenant123', PASSWORD_DEFAULT)
        ]
    ];

    // 2. Fiches des Apprenants (cotisations hebdomadaires 1 à 40)
    // Semaine 1 à 30 = 150 000 CFA. Semaine 1 à 10 = 50 000 CFA.
    $_SESSION['students'] = [
        1 => [
            'id' => 1,
            'name' => 'Amadou Diallo',
            'matricule' => 'APP-2026-0142',
            'class' => 'Dev Web Mobile',
            'paid' => 3000,
            'due' => 0,
            'status' => 'À jour',
            'weeks' => array_merge(
                array_fill(1, 30, 'paid'),
                array_fill(31, 40, 'unpaid')
            )
        ],
        2 => [
            'id' => 2,
            'name' => 'Fatou Ba',
            'matricule' => 'APP-2026-0188',
            'class' => 'Dev Web Mobile',
            'paid' => 1000,
            'due' => 2000,
            'status' => 'En retard',
            'weeks' => array_merge(
                array_fill(1, 10, 'paid'),
                array_fill(11, 30, 'unpaid'), // 20 semaines de retard accumulées
                array_fill(31, 40, 'unpaid')
            )
        ],
        3 => [
            'id' => 3,
            'name' => 'Cheikh Ndiaye',
            'matricule' => 'APP-2026-0201',
            'class' => 'Dev Web Mobile',
            'paid' => 3000,
            'due' => 0,
            'status' => 'À jour',
            'weeks' => array_merge(
                array_fill(1, 30, 'paid'),
                array_fill(31, 40, 'unpaid')
            )
        ]
    ];

    // 3. Campagnes de financement et cas sociaux
    $_SESSION['campaigns'] = [
        1 => [
            'id' => 1,
            'name' => 'Solidarité Décès Parent',
            'desc' => 'Soutien financier pour la famille de l\'apprenant suite à un décès. Participations libres.',
            'type' => 'Cas Social (Décès)',
            'collected' => 125000,
            'target' => 250000,
            'daysLeft' => 6,
            'participants' => 18,
            'active' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'endDate' => date('d M Y', strtotime('+6 days')),
            'status' => 'En cours'
        ],
        2 => [
            'id' => 2,
            'name' => 'Fonds de Gala Fin d\'Année',
            'desc' => 'Collecte pour l\'organisation du gala de fin d\'année. Participation forfaitaire.',
            'type' => 'Autre Initiative',
            'collected' => 420000,
            'target' => 500000,
            'daysLeft' => 12,
            'participants' => 32,
            'active' => true,
            'created_at' => date('Y-m-d H:i:s'),
            'endDate' => date('d M Y', strtotime('+12 days')),
            'status' => 'En cours'
        ],
        3 => [
            'id' => 3,
            'name' => 'Solidarité Maladie #08',
            'endDate' => '15 Oct 2026',
            'type' => 'Santé',
            'collected' => 345000,
            'target' => 350000,
            'active' => false,
            'status' => 'Clôturé'
        ],
        4 => [
            'id' => 4,
            'name' => 'Achat Matériel Sportif',
            'endDate' => '02 Sep 2025',
            'type' => 'Équipement',
            'collected' => 150000,
            'target' => 150000,
            'active' => false,
            'status' => 'Clôturé'
        ],
        5 => [
            'id' => 5,
            'name' => 'Sortie Culturelle BDE',
            'endDate' => '18 Jul 2025',
            'type' => 'Événement',
            'collected' => 85000,
            'target' => 80000,
            'active' => false,
            'status' => 'Clôturé'
        ]
    ];

    // 4. Activités récentes / Historique global des ventilations
    $_SESSION['activities'] = [
        [
            'id' => 1,
            'date' => date('d M Y', strtotime('-10 minutes')),
            'student' => 'Amadou Diallo',
            'amount' => 300,
            'split' => 'Semaine 28 (100 FCFA), Semaine 29 (100 FCFA), Semaine 30 (100 FCFA)',
            'mode' => 'Espèces',
            'type' => 'payment',
            'title' => 'Amadou Diallo',
            'subtitle' => 'Semaine 28 à 30',
            'time' => 'Il y a 10 min',
            'badge' => 'Ventilé',
            'color' => 'emerald'
        ],
        [
            'id' => 2,
            'date' => date('d M Y', strtotime('-45 minutes')),
            'student' => 'Cheikh Ndiaye',
            'amount' => 400,
            'split' => 'Semaine 27 à 30 (100 FCFA x 4)',
            'mode' => 'Wave',
            'type' => 'payment',
            'title' => 'Cheikh Ndiaye',
            'subtitle' => 'Semaine 27 à 30',
            'time' => 'Il y a 45 min',
            'badge' => 'Ventilé',
            'color' => 'emerald'
        ],
        [
            'id' => 3,
            'date' => date('d M Y', strtotime('-2 hours')),
            'student' => 'Boubacar Barry',
            'amount' => 200,
            'split' => 'Semaine 29 (100 FCFA), Semaine 30 (100 FCFA)',
            'mode' => 'Orange Money',
            'type' => 'payment',
            'title' => 'Boubacar Barry',
            'subtitle' => 'Semaine 29 à 30',
            'time' => 'Il y a 2 h',
            'badge' => 'Ventilé',
            'color' => 'emerald'
        ]
    ];

    // 5. Caisse globale et Retards cumulés de la classe
    $_SESSION['caisse'] = 7000;
    $_SESSION['retards'] = 2000;

    $_SESSION['initialized'] = true;
}
