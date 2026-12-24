<?php
include '../config/config.php';

if (isset($_POST['add-client'])) {
    $nom = $_POST['client-nom'];
    $prenom = $_POST['client-prenom'];
    $telephone = $_POST['client-telephone'];
    $email = $_POST['client-email'];
    $ville = $_POST['client-ville'];
    $date_permis = $_POST['client-date-permis'];
    $source = $_POST['client-source'];
    $remarque = empty(trim($_POST['client-remarque'])) ? NULL : trim($_POST['client-remarque']);

    $add_client_query = $pdo->prepare("INSERT INTO clients 
        (nom, prenom, telephone, email, ville, date_permis, source, remarque)
        VALUES (:nom,:prenom,:telephone,:email,:ville,:date_permis,:source, :remarque)");
    try {
        $add_client_query->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':telephone' => $telephone,
            ':email' => $email,
            ':ville' => $ville,
            ':date_permis' => $date_permis,
            ':source' => $source,
            ':remarque' => $remarque
        ]);
        header("Location: ./index.php");
        exit;
    } catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
}
?>

<?php

if (isset($_POST['edit-client'])) {
    $clientID_to_update = $_GET['client_id'];
    $nom = $_POST['client-nom'];
    $prenom = $_POST['client-prenom'];
    $telephone = $_POST['client-telephone'];
    $email = $_POST['client-email'];
    $ville = $_POST['client-ville'];
    $date_permis = $_POST['client-date-permis'];
    $source = $_POST['client-source'];
    $remarque = empty(trim($_POST['client-remarque'])) ? NULL : trim($_POST['client-remarque']);

    $add_client_query = $pdo->prepare("UPDATE clients 
        SET nom=:nom,prenom=:prenom,telephone=:telephone,email=:email,ville=:ville,date_permis=:date_permis,source=:source, remarque=:remarque
            WHERE client_id =:client_id");
    try {
        $add_client_query->execute([
            ':client_id' => $clientID_to_update,
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':telephone' => $telephone,
            ':email' => $email,
            ':ville' => $ville,
            ':date_permis' => $date_permis,
            ':source' => $source,
            ':remarque' => $remarque
        ]);
        header("Location: ./index.php");
        exit;
    } catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
}
?>

<?php 
    if (isset($_GET['client_id'])) {
        $clientid_to_delete = $_GET['client_id'];

        $delete_client_QE = $pdo->prepare("DELETE FROM clients
            WHERE client_id=:client_id");
        try {
            $delete_client_QE->execute([
                ':client_id' => $clientid_to_delete,
            ]);
            header('Location: index.php');
        } catch (PDOException $e) {
            echo "Erreur: " . $e->getMessage();
        }
    }
?>