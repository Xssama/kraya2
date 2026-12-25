<?php include '../config/config.php' ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/style/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Kraya - Paiements</title>
</head>
<body>
    <?php require '../includes/header.php' ?>
    <div class="flex">
        <?php require '../includes/sidebar.php' ?>
        <main class="bg-blue-100 flex-1 px-2">
            <div class="flex justify-between py-3">
                <div>
                    <h2 class="text-xl font-semibold text-black/80">Gestion des paiements</h2>
                    <p class="text-black/70">Gérez les paiements de votre agence.</p>
                </div>
                <a href="./create.php" class="text-white text-center h-10 shrink-0 px-2 py-1 border border-amber-950 bg-amber-500 rounded-2xl hover:cursor-pointer focus:shadow-2xl">
                    <i class="fa-solid fa-plus"></i>
                    Ajouter
                </a>
            </div>
            <?php 
                $total_paiements_QE = $pdo->query('SELECT count(*) as total_paiements FROM paiements');
                $total_paiements = $total_paiements_QE->fetch();
            ?>
            <section id="paiements-liste" class="bg-white rounded-xl mt-3 p-4 shadow-sm border border-gray-100">
                <div class="flex justify-between">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Liste des paiements</h2>
                    <p class="text-lg font-semibold text-black/80">Total paiements: <?= $total_paiements['total_paiements'] ?> <span class="text-blue-900"></span></p>
                </div>
                <ul class="divide-y divide-gray-100">
                    <?php 
                        $paiements_QE = $pdo->query("SELECT p.reservation_id, CONCAT(c.nom,' ', c.prenom) AS client, CONCAT(v.marque,' ', v.modele) AS voiture,CONCAT('de ', r.date_debut,' jusqu`à ', r.date_fin) AS periode, p.date_paiement, p.montant_centimes, p.mode  FROM paiements AS p
                        LEFT JOIN reservations AS r ON p.reservation_id = r.reservation_id
                        LEFT JOIN clients AS c ON c.client_id = r.client_id
                        LEFT JOIN voitures AS v ON v.voiture_id = r.voiture_id");
                        while ($paiement = $paiements_QE->fetch()) :
                    ?>
                    <li class="py-2.5">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Réservation #</span>
                                    <?= $paiement['reservation_id'] ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Client : </span>
                                    <?= $paiement['client'] ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Voiture : </span>
                                    <?= $paiement['voiture'] ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Période : </span>
                                    <?= $paiement['periode'] ?>
                                </p>
                                
                            </div>
                            <div class="text-right">
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Date de paiement : </span>
                                    <?= $paiement['date_paiement'] ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Mode : </span>
                                    <?= $paiement['mode'] ?>
                                </p>
                                <p class="font-semibold text-gray-900">
                                    <span class="text-black/90 text-base font-normal">Montant : </span>
                                    <?= $paiement['montant_centimes'] / 100 ?> DH
                                </p>
                            </div>
                        </div>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </section>
        </main>
    </div>
</body>
</html>