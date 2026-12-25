<?php 
    include '../config/config.php';
    $client_id = $_GET['client_id'];
    $client_to_update_QE = $pdo->prepare("SELECT * FROM clients 
        WHERE client_id =:client_id");
    $client_to_update_QE->execute([
        ':client_id' => $client_id
    ]);
    $client_to_update = $client_to_update_QE->fetch();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../src/style/output.css">
    <title>Modifier client</title>
</head>
<body>
    <?php require "../includes/header.php" ?>
    <div class="flex">
        <?php require "../includes/sidebar.php" ?>
        <main class="flex flex-col gap-3 flex-1 px-3 py-2">
            <h2 class="text-2xl text-black/80 font-semibold">Modifier un client</h2>
            <p class="text-gray-500">Renseignez les informations du client.</p>
            <div class="bg-gray-100 py-3 px-3 border-2 rounded-xl border-gray-300">
                <form method="POST" action="./action.php?client_id=<?= $client_to_update['client_id'] ?>">
                    <p class="text-lg text-black/80 font-semibold underline mb-1">Informations générales:</p>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-2 [&>div>label]:text-lg [&>div>label]:font-thin [&>div>label]:block [&>div>input]:py-1 [&>div>input]:px-2 [&>div>input]:w-2/3 [&>div>input]:border-2 [&>div>input]:border-gray-300 [&>div>input]:rounded-lg">
                        <div>
                            <label for="client-nom">Nom :</label>
                            <input type="text" id="client-nom" name="client-nom" value="<?= $client_to_update['nom']?>" placeholder="Alami" minlength="2" maxlength="80" required>
                        </div>
                        <div>
                            <label for="client-prenom">Prénom :</label>
                            <input type="text" id="client-prenom" name="client-prenom" value="<?= $client_to_update['prenom']?>" placeholder="Karim" minlength="2" maxlength="80" required>
                        </div>
                        <div>
                            <label for="client-telephone">Téléphone :</label>
                            <input type="tel" id="client-telephone" name="client-telephone" value="<?= $client_to_update['telephone']?>" placeholder="0612345678" minlength="9" maxlength="20" required>
                        </div>
                        <div>
                            <label for="client-email">Email :</label>
                            <input type="email" id="client-email" name="client-email" value="<?= $client_to_update['email']?>" placeholder="karim.alami@email.com" maxlength="120" required>
                        </div>
                        <div>
                            <label for="client-ville">Ville :</label>
                            <input type="text" id="client-ville" name="client-ville" value="<?= $client_to_update['ville']?>" placeholder="Votre ville" minlength="2" maxlength="80" required>
                        </div>
                        <div>
                            <label for="client-date-permis">Date de permis :</label>
                            <input type="date" id="client-date-permis" name="client-date-permis" value="<?= $client_to_update['date_permis']?>" required>
                        </div>
                        <div>
                            <label for="client-source">Source :</label>
                            <select name="client-source" id="client-source" class="border-2 rounded-lg py-1 px-2 border-gray-300 w-2/3 text-black/70 [&>option]:text-black/80" required>
                                <option value="Facebook" <?= $client_to_update['source'] == "Facebook" ? "selected":"" ?>>Facebook</option>
                                <option value="Instagram" <?= $client_to_update['source'] == "Instagram" ? "selected":"" ?>>Instagram</option>
                                <option value="bouche-a-oreille" <?= $client_to_update['source'] == "bouche-a-oreille" ? "selected":"" ?>>Bouche-à-oreille</option>
                                <option value=" Booking" <?= $client_to_update['source'] == "Booking" ? "selected":"" ?>> Booking</option>
                                <option value="passage" <?= $client_to_update['source'] == "passage" ? "selected":"" ?>>Passage</option>
                                <option value="pas_connu" <?= $client_to_update['source'] == "pas_connu" ? "selected":"" ?>>Autre</option>
                            </select>
                        </div>
                        <div>
                            <label for="client-remarque">Remarque :</label>
                            <textarea id="client-remarque" name="client-remarque" rows="2"  placeholder="Remarque optionnelle..." class="py-1 px-2 w-2/3 border-2 border-gray-300 rounded-lg"><?= $client_to_update['remarque'] ?></textarea>
                        </div>
                    </div>
                    <hr class="border border-gray-300 my-3">
                    <div class="flex justify-center gap-3">
                        <a href="./index.php" class="border-0 rounded-xl text-xl bg-gray-300 py-1 px-3">Annuler</a>
                        <button type="submit" name="edit-client" class="border-0 rounded-xl text-xl text-green-400 bg-green-200 py-1 px-3 hover:cursor-pointer">Enregistrer</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>