<?php 
    include '../config/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/style/output.css">
    <title>Ajouter réservation</title>
</head>
<body>
    <?php require '../includes/header.php' ?>
    <div class="flex">
        <?php require '../includes/sidebar.php' ?>
        <main class="flex flex-col gap-3 flex-1 px-3 py-2">
            <h2 class="text-2xl text-black/80 font-semibold">Ajouter une réservation</h2>
            <p class="text-gray-500">Renseignez les informations de la nouvelle réservation.</p>
            <div class="bg-gray-100 py-3 px-3 border-2 rounded-xl border-gray-300">
                <?php 
                    $reservation_id = $_GET['reservation_id'];
                    $reservation_QE = $pdo->prepare("SELECT * FROM reservations
                        WHERE reservation_id =:reservation_id");
                    $reservation_QE->execute([
                    ":reservation_id" => $reservation_id
                    ]);
                    $reservation = $reservation_QE->fetch();
                ?>
                <form method="POST" action="./action.php?reservation_id=<?= $reservation['reservation_id'] ?>">
                    <p class="text-lg text-black/80 font-semibold underline mb-1">Informations générales:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-2 [&>div>label]:text-lg [&>div>label]:font-thin [&>div>label]:block [&>div>input]:py-1 [&>div>input]:px-2 [&>div>input]:w-2/3 [&>div>input]:border-2 [&>div>input]:border-gray-300 [&>div>input]:rounded-lg">
                        <div>
                            <label for="reservation-voiture-id">Voiture :</label>
                            <select name="reservation-voiture-id" id="reservation-voiture-id" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="" disabled selected>Sélectionner une voiture</option>
                                <?php 
                                    $voitures_disponible = $pdo->query('SELECT voiture_id, CONCAT(marque," " ,modele) AS voiture, immatriculation FROM voitures');
                                    while ($voiture = $voitures_disponible->fetch()) :
                                ?>
                                <option value="<?= $voiture['voiture_id'] ?>" <?= $reservation['voiture_id'] == $voiture['voiture_id'] ? 'selected': '' ?>>
                                    <?= $voiture['voiture']?> - <?= $voiture['immatriculation'] ?>
                                </option>
                                <?php endwhile ?>
                            </select>
                        </div>
                        <div>
                            <label for="reservation-client-id">Client :</label>
                            <select name="reservation-client-id" id="reservation-client-id" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="" disabled selected>Sélectionner un client</option>
                                <?php 
                                    $clients_disponible = $pdo->query('SELECT client_id, CONCAT(nom," " ,prenom) AS client, telephone FROM clients');
                                    while ($client = $clients_disponible->fetch()) :
                                ?>
                                <option value="<?= $client['client_id'] ?>" <?= $reservation['client_id'] == $client['client_id'] ? 'selected': '' ?>>
                                    <?= $client['client']?> - <?= $client['telephone'] ?>
                                </option>
                                <?php endwhile ?>
                            </select>
                        </div>
                        <div>
                            <label for="reservation-creation-date">Date de création :</label>
                            <input type="date" id="reservation-creation-date" name="reservation-creation-date" value="<?= $reservation['creation_date'] ?>" required>
                        </div>
                        <div>
                            <label for="reservation-date-debut">Date de début :</label>
                            <input type="date" id="reservation-date-debut" name="reservation-date-debut" value="<?= $reservation['date_debut'] ?>" required>
                        </div>
                        <div>
                            <label for="reservation-date-fin">Date de fin :</label>
                            <input type="date" id="reservation-date-fin" name="reservation-date-fin" value="<?= $reservation['date_fin'] ?>" required>
                        </div>
                        <div>
                            <label for="reservation-prix-jour-mad">Prix par jour (MAD) :</label>
                            <input type="number" id="reservation-prix-jour-mad" name="reservation-prix-jour-mad" value="<?= $reservation['prix_jour_centimes'] / 100 ?>" min="0" placeholder="250" required>
                        </div>
                        <div>
                            <label for="reservation-caution-mad">Caution (MAD) :</label>
                            <input type="number" id="reservation-caution-mad" name="reservation-caution-mad" value="<?= $reservation['caution_centimes'] / 100 ?>" min="0" placeholder="2000" required>
                        </div>
                        <div>
                            <label for="reservation-statut">Statut :</label>
                            <select name="reservation-statut" id="reservation-statut" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="" disabled selected>Ex: En attente</option>
                                <option value="en_attente" <?= $reservation['statut'] == "en_attente" ? "selected" : "" ?>>En attente</option>
                                <option value="confirmee" <?= $reservation['statut'] == "confirmee" ? "selected" : "" ?>>Confirmée</option>
                                <option value="en_cours" <?= $reservation['statut'] == "en_cours" ? "selected" : "" ?>>En cours</option>
                                <option value="terminee" <?= $reservation['statut'] == "terminee" ? "selected" : "" ?>>Terminée</option>
                                <option value="annulee" <?= $reservation['statut'] == "annulee" ? "selected" : "" ?>>Annulée</option>
                            </select>
                        </div>
                        <div>
                            <label for="reservation-note">Note :</label>
                            <textarea id="reservation-note" name="reservation-note" rows="2" placeholder="Note optionnelle..." class="py-1 px-2 w-2/3 border-2 border-gray-300 rounded-lg"><?= htmlspecialchars($reservation['note']) ?></textarea>
                        </div>
                    </div>
                    <hr class="border border-gray-300 my-3">
                    <div class="flex justify-center gap-3">
                        <a href="./index.php" class="border-0 rounded-xl text-xl bg-gray-300 py-1 px-3">Annuler</a>
                        <button type="submit" name="edit-reservation" class="border-0 rounded-xl text-xl text-green-400 bg-green-200 py-1 px-3 hover:cursor-pointer">Enregistrer</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>