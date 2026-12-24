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
    <title>Kraya - Entretiens</title>
</head>
<body>
    <?php require '../includes/header.php' ?>
    <div class="flex">
        <?php require '../includes/sidebar.php' ?>
        <main class="bg-blue-100 flex-1 px-2">
            <div class="flex justify-between py-3">
                <div>
                    <h2 class="text-xl font-semibold text-black/80">Gestion des entretiens</h2>
                    <p class="text-black/70">Gérez les entretiens de vos véhicules.</p>
                </div>
                <a href="./create.php" class="text-white text-center h-10 shrink-0 px-2 py-1 border border-amber-950 bg-amber-500 rounded-2xl hover:cursor-pointer focus:shadow-2xl">
                    <i class="fa-solid fa-plus"></i>
                    Ajouter
                </a>
            </div>

            <?php 
                $total_entretiens_QE = $pdo->query('SELECT COUNT(*) AS total_entretien FROM entretiens');
                $total_entreteins_count = $total_entretiens_QE->fetch();
            ?>
            <section id="entretiens-liste" class="bg-white rounded-xl mt-3 p-4 shadow-sm border border-gray-100">
                <div class="flex justify-between">
                    <h2 class="text-lg font-semibold text-gray-800 mb-3">Liste des entretiens</h2>
                    <p class="text-lg font-semibold text-black/80">Total entretiens: <span class="text-blue-900"><?= $total_entreteins_count['total_entretien'] ?></span></p>
                </div>
                <ul class="divide-y divide-gray-100">
                    <?php 
                        $entretiens = $pdo->query('SELECT e.type, CONCAT(v.marque , " " , v.modele) AS voiture, e.date_prevue, e.date_realisee,e.cout_centimes, e.detail FROM entretiens AS e
                        INNER JOIN voitures AS v ON v.voiture_id = e.voiture_id');
                        while ($entretien = $entretiens->fetch()) :
                    ?>
                    <li class="py-2.5">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-gray-900 font-semibold"><?= htmlspecialchars($entretien['type']) ?></p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Voiture : </span>
                                    <?= htmlspecialchars($entretien['voiture']) ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Date prévue : </span> 
                                     <?= htmlspecialchars($entretien['date_prevue']) ?>
                                </p>
                                <p class="text-sm text-gray-500">
                                    <span class="text-black/90 text-base">Date réalisée : </span>
                                     <?= $entretien['date_realisee'] == NULL ? "pas encore." : htmlspecialchars($entretien['date_realisee']) ?>
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold text-gray-900">
                                    <span class="text-black/90 text-base font-normal">Coût : </span>
                                     <?= $entretien['cout_centimes'] / 100 ?>
                                </p>
                                <div class="flex items-center justify-end gap-2 text-sm mt-0.5">
                                    <a href="./edit.php?entretien_id=" class="text-green-600 hover:underline font-medium">Modifier</a>
                                    <span class="text-gray-300">|</span>
                                    <a href="./action.php?entretien_id=" class="text-red-600 hover:underline font-medium cursor-pointer">Supprimer</a>
                                </div>
                            </div>
                        </div>
                        <p class="<?= $entretien['detail'] == NULL ? "hidden" : "" ?> text-base text-black/80 font-mono border-0 rounded-2xl px-2 py-1 bg-gray-200 mt-2">
                            <span class="text-green-700">Détail : </span>
                            <?= $entretien['detail'] != NULL ? htmlspecialchars($entretien['detail']) : "" ?>
                        </p>
                    </li>
                    <?php endwhile; ?>
                </ul>
            </section>
        </main>
    </div>
</body>
</html>