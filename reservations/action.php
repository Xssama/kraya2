<?php
include '../config/config.php';
if (isset($_POST['add-reservation'])) {
    $voiture_id = $_POST['reservation-voiture-id'];
    $client_id = $_POST['reservation-client-id'];
    $creation_date = $_POST['reservation-creation-date'];
    $date_debut = $_POST['reservation-date-debut'];
    $date_fin = $_POST['reservation-date-fin'];
    $prix_jour_cen = $_POST['reservation-prix-jour-mad'] * 100;
    $caution_cen = $_POST['reservation-caution-mad'] * 100;
    $statut = $_POST['reservation-statut'];
    $note = $_POST['reservation-note'];


    $add_client_QE = $pdo->prepare("INSERT INTO reservations 
        (voiture_id, client_id, creation_date, date_debut, date_fin, prix_jour_centimes, caution_centimes, statut, note)
        VALUES (:voiture_id,:client_id,:creation_date,:date_debut,:date_fin,:prix_jour_cen,:caution_cen, :statut, :note)");
    try {
        $add_client_QE->execute([
            ':voiture_id' => $voiture_id,
            ':client_id' => $client_id,
            ':creation_date' => $creation_date,
            ':date_debut' => $date_debut,
            ':date_fin' => $date_fin,
            ':prix_jour_cen' => $prix_jour_cen,
            ':caution_cen' => $caution_cen,
            ':statut' => $statut,
            ':note' => $note
        ]);
        header("Location: ./index.php");
        exit;
    } catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
}
?>

<?php
if (isset($_POST['edit-reservation'])) {
    $reservation_id = $_GET['reservation_id'];
    $voiture_id = $_POST['reservation-voiture-id'];
    $client_id = $_POST['reservation-client-id'];
    $creation_date = $_POST['reservation-creation-date'];
    $date_debut = $_POST['reservation-date-debut'];
    $date_fin = $_POST['reservation-date-fin'];
    $prix_jour_cen = $_POST['reservation-prix-jour-mad'] * 100;
    $caution_cen = $_POST['reservation-caution-mad'] * 100;
    $statut = $_POST['reservation-statut'];
    $note = $_POST['reservation-note'];


    $add_client_QE = $pdo->prepare("UPDATE  reservations
        SET voiture_id=:voiture_id, client_id=:client_id, creation_date=:creation_date, date_debut=:date_debut, date_fin=:date_fin, prix_jour_centimes=:prix_jour_cen, caution_centimes=:caution_cen, statut=:statut, note=:note
        WHERE reservation_id=:reservation_id");
    try {
        $add_client_QE->execute([
            ':reservation_id' => $reservation_id,
            ':voiture_id' => $voiture_id,
            ':client_id' => $client_id,
            ':creation_date' => $creation_date,
            ':date_debut' => $date_debut,
            ':date_fin' => $date_fin,
            ':prix_jour_cen' => $prix_jour_cen,
            ':caution_cen' => $caution_cen,
            ':statut' => $statut,
            ':note' => $note
        ]);
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
}
?>

<?php 
    if (isset($_GET['reservation_id'])) {
        $reservation_id = $_GET['reservation_id'];

        $delete_reservation_QE = $pdo->prepare('DELETE FROM reservations
        WHERE reservation_id=:reservation_id');

        try {
    
            $delete_reservation_QE->execute([
                'reservation_id' => $reservation_id

            ]);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            echo "Erreur: " . $e->getMessage();
        }
    }
?>