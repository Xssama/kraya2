<?php 
    include '../config/config.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/style/output.css">
    <title>Ajouter entretien</title>
</head>
<body>
    <?php include '../includes/header.php' ?>
    <div class="flex">
        <?php include '../includes/sidebar.php' ?>
        <main class="flex flex-col gap-3 flex-1 px-3 py-2">
            <h2 class="text-2xl text-black/80 font-semibold">Ajouter un entretien</h2>
            <p class="text-gray-500">Renseignez les informations du nouvel entretien.</p>
            <div class="bg-gray-100 py-3 px-3 border-2 rounded-xl border-gray-300">
                <form method="POST" action="./action.php">
                    <p class="text-lg text-black/80 font-semibold underline mb-1">Informations générales:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-2 [&>div>label]:text-lg [&>div>label]:font-thin [&>div>label]:block [&>div>input]:py-1 [&>div>input]:px-2 [&>div>input]:w-2/3 [&>div>input]:border-2 [&>div>input]:border-gray-300 [&>div>input]:rounded-lg">
                        <div>
                            <label for="entretien-voiture-id">Voiture :</label>
                            <select name="entretien-voiture-id" id="entretien-voiture-id" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="" disabled selected>Sélectionner une voiture</option>
                                <?php 
                                    $voitures_disponible = $pdo->query('SELECT voiture_id, CONCAT(marque," " ,modele) AS voiture, immatriculation FROM voitures');
                                    while ($voiture = $voitures_disponible->fetch()) :
                                ?>
                                <option value="<?= $voiture['voiture_id'] ?>"><?= $voiture['voiture']?> - <?= $voiture['immatriculation'] ?></option>
                                <?php endwhile ?>
                            </select>
                        </div>
                        <div>
                            <label for="entretien-type">Type :</label>
                            <select name="entretien-type" id="entretien-type" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="" disabled selected>Ex: Vidange</option>
                                <option value="vidange">Vidange</option>
                                <option value="pneus">Pneus</option>
                                <option value="revision">Révision</option>
                                <option value="freins">Freins</option>
                                <option value="controle technique">Contrôle technique</option>
                                <option value="courroie distribution">Courroie de distribution</option>
                            </select>
                        </div>
                        <div>
                            <label for="entretien-date-prevue">Date prévue :</label>
                            <input type="date" id="entretien-date-prevue" name="entretien-date-prevue" required>
                        </div>
                        <div>
                            <label for="entretien-date-realisee">Date réalisée :</label>
                            <input type="date" id="entretien-date-realisee" name="entretien-date-realisee">
                        </div>
                        <div>
                            <label for="entretien-cout-mad">Coût (MAD) :</label>
                            <input type="number" id="entretien-cout-mad" name="entretien-cout-mad" min="0" step="0.01" placeholder="450" required>
                        </div>
                        <div>
                            <label for="entretien-detail">Détail :</label>
                            <textarea id="entretien-detail" name="entretien-detail" rows="2" placeholder="Ex: 46000 km, Michelin x4..." class="py-1 px-2 w-2/3 border-2 border-gray-300 rounded-lg"></textarea>
                        </div>
                    </div>
                    <hr class="border border-gray-300 my-3">
                    <div class="flex justify-center gap-3">
                        <a href="./index.php" class="border-0 rounded-xl text-xl bg-gray-300 py-1 px-3">Annuler</a>
                        <button type="submit" name="add-entretien" class="border-0 rounded-xl text-xl text-green-400 bg-green-200 py-1 px-3 hover:cursor-pointer">Enregistrer</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>