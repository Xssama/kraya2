<?php
include '../config/config.php';
    $vehicule_id = $_GET['vehicule_id'];
    $vehicule_id_QE = $pdo->prepare('SELECT * FROM voitures
    WHERE voiture_id=:vehicule_id');

    $vehicule_id_QE->execute([
        ':vehicule_id' => $vehicule_id]);
    
    $vehicule_to_update = $vehicule_id_QE->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/style/output.css">
    <title>Modifier voiture</title>
</head>
<body>
    <?php require "../includes/header.php" ?>
    <div class="flex">
        <?php require "../includes/sidebar.php" ?>
        <main class="flex flex-col gap-3 flex-1 px-3 py-2">
            <h2 class="text-2xl text-black/80 font-semibold">modifier une voiture</h2>
            <p class="text-gray-500">Renseignez les informations du véhicule.</p>
            <div class="bg-gray-100 py-3 px-3 border-2 rounded-xl border-gray-300 ">
                <form method="POST" action="./action.php?vehicule_id=<?= $vehicule_id?>">
                    <p class="text-lg text-black/80 font-semibold underline mb-1">Informations générales:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-2 [&>div>label]:text-lg [&>div>label]:font-thin [&>div>label]:block [&>div>input]:py-1 [&>div>input]:px-2 [&>div>input]:w-2/3 [&>div>input]:border-2 [&>div>input]:border-gray-300   [&>div>input]:rounded-lg">
                        <div>
                            <label for="voiture-marque" class="">Marque :</label>
                            <input type="text" name="voiture-marque" placeholder="Mercedes" value ="<?= $vehicule_to_update['marque'] ?>" minlength="3" maxlength="80" required>
                        </div>
                        <div>
                            <label for="voiture-modele">Modele :</label>
                            <input type="text" name="voiture-modele" placeholder="c63s amg" value ="<?= $vehicule_to_update['modele'] ?>" minlength="3" maxlength="80" required>
                        </div>
                        <div>
                            <label for="voiture-immatriculation">Immatriculation :</label>
                            <input type="text" name="voiture-immatriculation" placeholder="12345-A-6" value ="<?= $vehicule_to_update['immatriculation'] ?>" minlength="9" required>
                        </div>
                        <div>
                            <label for="voiture-annee">Année :</label>
                            <input type="year" name="voiture-annee" value ="<?= $vehicule_to_update['annee'] ?>" placeholder="2025" required>
                        </div><div>
                            <label for="voiture-couleur">Couleur :</label>
                            <input type="text" name="voiture-couleur" placeholder="Black" value ="<?= $vehicule_to_update['couleur'] ?>" minlength="3" maxlength="50" required>
                        </div>
                        <div>
                            <label for="voiture-carburant">Carburant :</label>
                            <select name="voiture-carburant" id="voiture-carburant" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="diesel" <?= $vehicule_to_update['carburant'] == 'diesel' ? 'selected' : '' ?>>Diesel</option>
                                <option value="essence" <?= $vehicule_to_update['carburant'] == 'essence' ? 'selected' : '' ?>>Essence</option>
                                <option value="hybride" <?= $vehicule_to_update['carburant'] == 'hybride' ? 'selected' : '' ?>>Hybride</option>
                            </select>
                        </div><div>
                            <label for="voiture-prix-mad">Prix par jour (MAD) :</label>
                            <input type="number" name="voiture-prix-mad" placeholder="800" value ="<?= $vehicule_to_update['prix_jour_centimes'] / 100 ?>" required>
                        </div>
                        <div>
                            <label for="voiture-kilometrage">Kilometrage :</label>
                            <input type="number" name="voiture-kilometrage" placeholder="10 000" value ="<?= $vehicule_to_update['kilometrage'] ?>" required>
                        </div>
                    </div>
                    <hr class="border border-gray-300 my-3">
                    <div class="flex justify-center gap-3 ">
                        <a href="./index.php" class="border-0 rounded-xl text-xl bg-gray-300 py-1 px-3">Annuler</a>
                        <button type="submit" name="edit-vehicule" class="border-0 rounded-xl text-xl text-green-400 bg-green-200 py-1 px-3 hover:cursor-pointer">Modifier</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>