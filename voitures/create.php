<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/style/output.css">
    <title>Ajouter voiture</title>
</head>
<body>
    <?php require "../includes/header.php" ?>
    <div class="flex">
        <?php require "../includes/sidebar.php" ?>
        <main class="flex flex-col gap-3 flex-1 px-3 py-2">
            <h2 class="text-2xl text-black/80 font-semibold">Ajouter une voiture</h2>
            <p class="text-gray-500">Renseignez les informations du nouveau véhicule.</p>
            <div class="bg-gray-100 py-3 px-3 border-2 rounded-xl border-gray-300 ">
                <form method="POST" action="./action.php">
                    <p class="text-lg text-black/80 font-semibold underline mb-1">Informations générales:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-2 [&>div>label]:text-lg [&>div>label]:font-thin [&>div>label]:block [&>div>input]:py-1 [&>div>input]:px-2 [&>div>input]:w-2/3 [&>div>input]:border-2 [&>div>input]:border-gray-300   [&>div>input]:rounded-lg">
                        <div>
                            <label for="voiture-marque" class="">Marque :</label>
                            <input type="text" name="voiture-marque" placeholder="Mercedes" minlength="3" maxlength="80" required>
                        </div>
                        <div>
                            <label for="voiture-modele">Modele :</label>
                            <input type="text" name="voiture-modele" placeholder="c63s amg" minlength="3" maxlength="80" required>
                        </div>
                        <div>
                            <label for="voiture-immatriculation">Immatriculation :</label>
                            <input type="text" name="voiture-immatriculation" placeholder="12345-A-6" minlength="9" required>
                        </div>
                        <div>
                            <label for="voiture-annee">Année :</label>
                            <input type="year" name="voiture-annee" placeholder="2025" required>
                        </div><div>
                            <label for="voiture-couleur">Couleur :</label>
                            <input type="text" name="voiture-couleur" placeholder="Black" minlength="3" maxlength="50" required>
                        </div>
                        <div>
                            <label for="voiture-carburant">Carburant :</label>
                            <select name="voiture-carburant" id="voiture-carburant" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="" disabled selected>Ex: Essence</option>
                                <option value="diesel">Diesel</option>
                                <option value="essence">Essence</option>
                                <option value="hybride">Hybride</option>
                            </select>
                        </div><div>
                            <label for="voiture-prix-mad">Prix par jour (MAD) :</label>
                            <input type="number" name="voiture-prix-mad" min="200" max="800" step="10" placeholder="800" required>
                        </div>
                        <div>
                            <label for="voiture-kilometrage">Kilometrage :</label>
                            <input type="number" name="voiture-kilometrage" min="0" step="100" placeholder="10 000" required>
                        </div>
                    </div>
                    <hr class="border border-gray-300 my-3">
                    <div class="flex justify-center gap-3 ">
                        <a href="./index.php" class="border-0 rounded-xl text-xl bg-gray-300 py-1 px-3">Annuler</a>
                        <button type="submit" name="add-vehicule" class="border-0 rounded-xl text-xl text-green-400 bg-green-200 py-1 px-3 hover:cursor-pointer">Enregistrer</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>