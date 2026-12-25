<?php include '../config/config.php' ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/style/output.css">
    <title>Ajouter paiement</title>
</head>
<body>
    <?php include '../includes/header.php' ?>
    <div class="flex">
        <?php include '../includes/sidebar.php' ?>
        <main class="flex flex-col gap-3 flex-1 px-3 py-2">
            <h2 class="text-2xl text-black/80 font-semibold">Ajouter un paiement</h2>
            <p class="text-gray-500">Renseignez les informations du nouveau paiement.</p>
            <div class="bg-gray-100 py-3 px-3 border-2 rounded-xl border-gray-300">
                <form method="POST" action="./action.php">
                    <p class="text-lg text-black/80 font-semibold underline mb-1">Informations générales:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-2 [&>div>label]:text-lg [&>div>label]:font-thin [&>div>label]:block [&>div>input]:py-1 [&>div>input]:px-2 [&>div>input]:w-2/3 [&>div>input]:border-2 [&>div>input]:border-gray-300 [&>div>input]:rounded-lg">
                        <div>
                            <label for="paiement-reservation-id">Réservation :</label>
                            <select name="paiement-reservation-id" id="paiement-reservation-id" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="" disabled selected>Sélectionner une réservation</option>
                                <?php 
                                    $reservations_QE = $pdo->query("SELECT r.reservation_id, CONCAT(c.nom,' ', c.prenom) as client, CONCAT(v.marque,' ', v.modele) as voiture  FROM reservations AS r
                                        LEFT JOIN clients AS c ON c.client_id = r.client_id
                                        LEFT JOIN voitures AS v ON v.voiture_id = r.voiture_id
                                        WHERE r.statut != 'annulee'");
                                    while ($reservation = $reservations_QE->fetch()) :
                                ?>
                                <option value="<?= $reservation['reservation_id']?>">
                                    #<?= $reservation['reservation_id'] ?> : <?= $reservation['client'] ?> - <?= $reservation['voiture'] ?>
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div>
                            <label for="paiement-date">Date de paiement :</label>
                            <input type="date" id="paiement-date" name="paiement-date" required>
                        </div>
                        <div>
                            <label for="paiement-montant-mad">Montant (MAD) :</label>
                            <input type="number" id="paiement-montant-mad" name="paiement-montant-mad" min="0" step="0.01" placeholder="750" required>
                        </div>
                        <div>
                            <label for="paiement-mode">Mode :</label>
                            <select name="paiement-mode" id="paiement-mode" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="" disabled selected>Ex: Espèces</option>
                                <option value="especes">Espèces</option>
                                <option value="carte">Carte</option>
                                <option value="virement">Virement</option>
                            </select>
                        </div>
                    </div>
                    <hr class="border border-gray-300 my-3">
                    <div class="flex justify-center gap-3">
                        <a href="./index.php" class="border-0 rounded-xl text-xl bg-gray-300 py-1 px-3">Annuler</a>
                        <button type="submit" name="add-paiement" class="border-0 rounded-xl text-xl text-green-400 bg-green-200 py-1 px-3 hover:cursor-pointer">Enregistrer</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>