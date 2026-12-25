<?php
include '../config/config.php';
if (isset($_POST['add-paiement'])) {
    $reservation_id = $_POST['paiement-reservation-id'];
    $date_paiement = $_POST['paiement-date'];
    $montant_centimes = $_POST['paiement-montant-mad'] * 100;
    $mode = $_POST['paiement-mode'];

    $add_entretien_QE = $pdo->prepare("INSERT INTO paiements
    (reservation_id, date_paiement, montant_centimes, mode)
    VALUES (:reservation_id, :date_paiement, :montant_centimes, :mode)");

    try {
        $add_entretien_QE->execute([
            ':reservation_id' => $reservation_id,
            ':date_paiement' => $date_paiement,
            ':montant_centimes' => $montant_centimes,
            ':mode' => $mode,

        ]);
        header('Location: index.php');
    } catch (PDOException $e) {
        echo 'Erreur: ' . $e->getMessage();
    }
}
?>