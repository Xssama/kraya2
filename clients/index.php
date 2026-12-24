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
    <title>Kraya - Clients</title>
</head>
<body>
    <?php require '../includes/header.php' ?>
    <div class="flex">
        <?php require '../includes/sidebar.php' ?>
        <main class="bg-blue-100 flex-1 px-2">
            <div class="flex justify-between py-3">
                <div>
                    <h2 class="text-xl font-semibold text-black/80">Gestion des voitures</h2>
                    <p class="text-black/70">Gérez les clients de votre agence.</p>
                </div>
                <a href="./create.php" class="text-white text-center h-10 shrink-0 px-2 py-1 border border-amber-950 bg-amber-500 rounded-2xl hover:cursor-pointer focus:shadow-2xl">
                <i class="fa-solid fa-plus"></i> 
                Ajouter
                </a>
            </div>
            <?php 
                $total_client_QE = $pdo->query('SELECT COUNT(*) as total_clients_count FROM clients');  
                $TClients_count = $total_client_QE->fetch();
            ?>
            <section id="clients-liste" class="bg-white rounded-xl mt-3 p-4 shadow-sm border border-gray-100">
                <div class="flex justify-between">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Liste des clients</h2>
                    <p class="text-lg font-semibold text-black/80">Total clients: <span class="text-blue-900"><?= htmlspecialchars($TClients_count['total_clients_count']) ?></span></p>
                </div>
                <ul class="divide-y divide-gray-100">
                    <?php 
                        $getclients_QE = $pdo->query('SELECT * FROM clients');
                        while ($client = $getclients_QE->fetch()) :
                    ?>
                    <li class="py-2.5">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-900 font-semibold"><?= htmlspecialchars($client['nom']) . " " . htmlspecialchars($client['prenom'])?></p>
                                <p class="text-sm text-gray-500"><?= htmlspecialchars($client['email']) ?></p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Permis: </span>    
                                    <?= htmlspecialchars($client['date_permis']) ?></p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Source: </span>    
                                    <?= htmlspecialchars($client['source']) ?></p>

                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">
                                    <?= htmlspecialchars($client['ville'])?>
                                </p>
                                <div class="flex items-center justify-end gap-2 text-sm mt-0.5">
                                    <a href="./edit.php?client_id=<?= $client['client_id'] ?>" class="text-green-600 hover:underline font-medium">Modifier</a>
                                    <span class="text-gray-300">|</span>
                                    <a href="./action.php?client_id=<?= $client['client_id'] ?>" class="text-red-600 hover:underline font-medium cursor-pointer">Supprimer</a>
                                </div>
                            </div>
                        </div>
                        <p class="text-base text-black/80 font-mono border-0 rounded-2xl px-2 py-1 bg-gray-200 mt-2 <?= $client['remarque'] == NULL ? "hidden" : "" ?>">
                            <span class="text-green-700">Note: </span>
                            <?= $client['remarque'] != null ? htmlspecialchars($client['remarque']) : "" ?>
                        </p>
                    </li>
                    <?php endwhile ?>
                </ul>
            </section>
        </main>
    </div>
</body>
</html>