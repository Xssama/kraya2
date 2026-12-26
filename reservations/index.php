<?php
    include '../config/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/style/output.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Kraya - Réservations</title>
</head>
<body>
    <?php require '../includes/header.php' ?>
    <div class="flex">
        <?php require '../includes/sidebar.php' ?>
        <main class="bg-blue-100 flex-1 px-2">
            <div class="flex justify-between py-3">
                <div>
                    <h2 class="text-xl font-semibold text-black/80">Gestion des réservations</h2>
                    <p class="text-black/70">Gérez les réservations de votre agence.</p>
                </div>
                <a href="./create.php" class="text-white text-center h-10 shrink-0 px-2 py-1 border border-amber-950 bg-amber-500 rounded-2xl hover:cursor-pointer focus:shadow-2xl">
                    <i class="fa-solid fa-plus"></i>
                    Ajouter
                </a>
            </div>
            <section id="reservations-liste" class="bg-white rounded-xl mt-3 p-4 shadow-sm border border-gray-100">
                <div class="flex justify-between">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Liste des réservations</h2>
                    <p class="text-lg font-semibold text-black/80">Total réservations: <span class="text-blue-900"></span></p>
                </div>
                <ul class="divide-y divide-gray-100">
                    <?php 
                        $reservations_QE = $pdo->query('SELECT r.reservation_id, CONCAT(v.marque, " ", v.modele) AS voiture, CONCAT(c.nom, " ", c.prenom) AS client, r.creation_date, r.date_debut, r.date_fin, (r.prix_jour_centimes DIV 100) AS prix_jour_mad, (r.caution_centimes DIV 100) AS caution_mad, r.statut, r.note FROM reservations AS r
                            LEFT JOIN voitures AS v ON v.voiture_id = r.voiture_id
                            LEFT JOIN clients AS c ON c.client_id = r.client_id');
                        while ($reservation = $reservations_QE->fetch()) :
                    ?>
                    <li class="py-2.5">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Voiture : </span>
                                    <?= htmlspecialchars($reservation['voiture']) ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Client : </span>
                                    <?= htmlspecialchars($reservation['client']) ?>    
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Date de création : </span>
                                    <?= htmlspecialchars($reservation['creation_date']) ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Date de début : </span>
                                    <?= htmlspecialchars($reservation['date_debut']) ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Date de fin : </span>
                                    <?= htmlspecialchars($reservation['date_fin']) ?>
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">
                                    <span class="text-black/90 text-base font-normal">Statut : </span>
                                    <?= htmlspecialchars($reservation['statut']) ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Prix / jour : </span>
                                    <?= htmlspecialchars($reservation['prix_jour_mad']) ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Caution : </span>
                                    <?= htmlspecialchars($reservation['caution_mad']) ?>
                                </p>
                                <div class="flex items-center justify-end gap-2 text-sm mt-0.5">
                                    <a href="./edit.php?reservation_id=<?= $reservation['reservation_id'] ?>" class="text-green-600 hover:underline font-medium">Modifier</a>
                                    <span class="text-gray-300">|</span>
                                    <a href="./action.php?reservation_id=<?= $reservation['reservation_id'] ?>" class="text-red-600 hover:underline font-medium cursor-pointer">Supprimer</a>
                                </div>
                            </div>
                        </div>
                        <p class="text-base text-black/80 font-mono border-0 rounded-2xl px-2 py-1 bg-gray-200 mt-2 <?= $reservation['note'] == NULL ? "hidden" : ""?>">
                            <span class="text-green-700">Note : </span>
                            <?= $reservation['note'] == NULL ? '' : htmlspecialchars($reservation['note']) ?>
                        </p>
                    </li>
                    <?php endwhile ?>
                </ul>
            </section>
        </main>
    </div>
</body>
</html>