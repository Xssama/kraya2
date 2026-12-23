<?php
echo "wtf";
include '../config/config.php';
if (isset($_POST['add-vehicule'])) {
    $marque = $_POST['voiture-marque'];
    $modele = $_POST['voiture-modele'];
    $immatriculation = $_POST['voiture-immatriculation'];
    $annee = $_POST['voiture-annee'];
    $couleur = $_POST['voiture-couleur'];
    $carburant = $_POST['voiture-carburant'];
    $prix_centimes = $_POST['voiture-prix-mad'] * 100;
    $kilometrage = $_POST['voiture-kilometrage'];

    $add_vehicule_query = $pdo->prepare("INSERT INTO voitures 
        (immatriculation, marque, modele, annee, carburant, couleur, prix_jour_centimes, kilometrage)
        VALUES (:immatriculation,:marque,:modele,:annee,:carburant,:couleur,:prix_centimes, :kilometrage)");
    try {
        echo 'not done';
        $add_vehicule_query->execute([
            ':immatriculation' => $immatriculation,
            ':marque' => $marque,
            ':modele' => $modele,
            ':annee' => $annee,
            ':carburant' => $carburant,
            ':couleur' => $couleur,
            ':prix_centimes' => $prix_centimes,
            ':kilometrage' => $kilometrage
        ]);
        header("Location: ./index.php");
        exit;
    } catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
}