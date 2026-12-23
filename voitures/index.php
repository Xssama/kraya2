<?php

ini_set('display_errors', '1');
error_reporting(E_ALL);

?>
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
    <title>Kraya</title>
</head>
<body>
    <?php require '../includes/header.php' ?>
    <div class="flex">
        <?php require '../includes/sidebar.php' ?>
        <main class="bg-blue-100 flex-1 px-2">
            <div class="flex justify-between py-3">
                <div>
                    <h2 class="text-xl font-semibold text-black/80">Gestion des voitures</h2>
                    <p class="text-black/70">Gérez les véhicules de votre agence.</p>
                </div>
                <a href="./create.php" class="text-white text-center h-10 shrink-0 px-2 py-1 border border-amber-950 bg-amber-500 rounded-2xl hover:cursor-pointer focus:shadow-2xl">
                <i class="fa-solid fa-plus"></i> 
                Ajouter
                </a>
            </div>
            <?php 
                $total_vehicules_Qresult = $pdo->query("SELECT count(*) as total_vehicules FROM voitures");
                $total_vehicules = $total_vehicules_Qresult->fetch();

                $avg_prixjour_Qresult = $pdo->query(" SELECT AVG(prix_jour_centimes) as prix_jour_avg FROM voitures");
                $avg_prix_jour = $avg_prixjour_Qresult->fetch();
    
            ?>
            <section id="vehicules-dashboard" class="flex justify-between gap-2">
                <div class="border-0 rounded-2xl bg-amber-50 flex-1 py-1 px-2">
                    <h3 class="text-gray-400">Total voitures</h3>
                    <p id="total-vehicules" class="text-lg font-semibold"><?= htmlspecialchars($total_vehicules["total_vehicules"])?></p>
                </div>
                <div class="border-0 rounded-2xl bg-amber-50 flex-1 py-1 px-2">
                    <h3 class="text-gray-400">Prix journalier moyen</h3>
                    <p class="text-lg font-semibold"><span id="price-jour-avg"><?= htmlspecialchars(floor($avg_prix_jour["prix_jour_avg"] / 100))?></span> DH</p>
                </div>
            </section>
            <section id="vehicules-liste" class="bg-white rounded-xl mt-3 p-4 shadow-sm border border-gray-100">
                <h2 class="text-lg font-semibold text-gray-800 mb-3">Liste des voitures</h2>

                <ul class="divide-y divide-gray-100">
                    <?php 
                        $query = 'SELECT * FROM voitures;';
                        $vehicules = $pdo->query($query);

                        while($vehicule = $vehicules->fetch()) :
                    ?>
                    <li class="py-2.5">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-900 font-semibold"><?= htmlspecialchars($vehicule['marque']) . " " . htmlspecialchars($vehicule['modele'])?></p>
                                <p class="text-sm text-gray-500"><?= htmlspecialchars($vehicule['immatriculation']) ?></p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">
                                    <span id="prix-jour-MAD"><?= htmlspecialchars($vehicule['prix_jour_centimes']) / 100 ?></span> DH / Jour
                                </p>
                                <div class="flex items-center justify-end gap-2 text-sm mt-0.5">
                                    <a href="./edit.php?vehicule_id=<?= $vehicule['voiture_id'] ?>" class="text-green-600 hover:underline font-medium">Modifier</a>
                                    <span class="text-gray-300">|</span>
                                    <a href="./action.php?vehicule_id=<?= $vehicule['voiture_id'] ?>" class="text-red-600 hover:underline font-medium cursor-pointer">Supprimer</a>
                                </div>
                            </div>
                        </div>
                    </li>
                    <?php endwhile ?>
                </ul>
            </section>
        </main>
    </div>
</body>
</html>