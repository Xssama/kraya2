<?php
include '../config/config.php';

if (isset($_POST['add-entretien'])) {
    $voiture_id = $_POST['entretien-voiture-id'];
    $type = $_POST['entretien-type'];
    $date_prevue = $_POST['entretien-date-prevue'];
    $date_realisee = $_POST['entretien-date-realisee'];
    $cout_centimes = $_POST['entretien-cout-mad'] * 100;
    $detail = empty(trim($_POST['entretien-detail'])) ? NULL: trim($_POST['entretien-detail']);
  
    $add_entretien_QE = $pdo->prepare("INSERT INTO entretiens
    (voiture_id, type, date_prevue, date_realisee, cout_centimes, detail)
    VALUES (:voiture_id, :type, :date_prevue, :date_realisee, :cout_centimes, :detail)");

    try {
        $add_entretien_QE->execute([
            ':voiture_id' => $voiture_id,
            ':type' => $type,
            ':date_prevue' => $date_prevue,
            ':date_realisee' => $date_realisee,
            ':cout_centimes' => $cout_centimes,
            ':detail' => $detail,
        ]);
        header('Location: index.php');
    } catch (PDOException $e) {
        echo 'Erreur: ' . $e->getMessage();
    }
}


?>