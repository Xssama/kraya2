<?php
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
?>

<?php 
    if (isset($_POST['edit-vehicule'])) {
        $vehicule_id = $_GET['vehicule_id'];
        $marque = $_POST['voiture-marque'];
        $modele = $_POST['voiture-modele'];
        $immatriculation = $_POST['voiture-immatriculation'];
        $annee = $_POST['voiture-annee'];
        $couleur = $_POST['voiture-couleur'];
        $carburant = $_POST['voiture-carburant'];
        $prix_centimes = $_POST['voiture-prix-mad'] * 100;
        $kilometrage = $_POST['voiture-kilometrage'];

        $update_vehicule_QE = $pdo->prepare('UPDATE voitures
        SET immatriculation=:immatriculation, marque=:marque, modele=:modele,annee=:annee, carburant=:carburant,
        couleur=:couleur, prix_jour_centimes=:prix_centimes, kilometrage=:kilometrage
        WHERE voiture_id =:vehicule_id');
        
        try {
            $update_vehicule_QE->execute([
                ':vehicule_id' => $vehicule_id,
                ':immatriculation' => $immatriculation,
                ':marque' => $marque,
                ':modele' => $modele,
                ':annee' => $annee,
                ':carburant' => $carburant,
                ':couleur' => $couleur,
                ':prix_centimes' => $prix_centimes,
                ':kilometrage' => $kilometrage
            ]);
            
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            echo "erreur: " . $e->getMessage();
        }
    }
?>

<?php 
    if (isset($_GET['vehicule_id'])) {
        $vehicule_id = $_GET['vehicule_id'];

        $delete_vehicule_QE = $pdo->prepare('DELETE FROM voitures
        WHERE voiture_id=:voiture_id');

        try {
    
            $delete_vehicule_QE->execute([
                'voiture_id' => $vehicule_id

            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            echo "Erreur: " . $e->getMessage();
        }
    }
?>