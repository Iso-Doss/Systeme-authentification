<?php

session_start();
require_once('fonction.php');

$erreurs = [];
$message = '';

if (!isset($_POST['nom_de_famille']) || empty($_POST['nom_de_famille'])) {
    $erreurs['nom_de_famille'] = "Le champ nom de famille est obligatoire.";
} elseif (mb_strlen($_POST['nom_de_famille']) < 2) {
    $erreurs['nom_de_famille'] = "Le champ nom de famille doit comporté au moins deux caractères.";
}

if (!isset($_POST['prenoms']) || empty($_POST['prenoms'])) {
    $erreurs['prenoms'] = "Le champ prénom(s) est obligatoire.";
} elseif (mb_strlen($_POST['prenoms']) < 2) {
    $erreurs['prenoms'] = "Le champ prénom(s) doit comporté au moins deux caractères.";
}

if (!isset($_POST['adresse_email']) || empty($_POST['adresse_email'])) {
    $erreurs['adresse_email'] = "Le champ adresse email est obligatoire.";
} elseif (!filter_var($_POST['adresse_email'], FILTER_VALIDATE_EMAIL)) {
    $erreurs['adresse_email'] = "Le champ adresse email n'est pas une adresse email valide. Merci de fourmnir une adresse email valide. Exemple john.doe@gmail.com.";
} elseif (adresse_email_exist($_POST['adresse_email'])) {
    $erreurs['adresse_email'] = "Le champ adresse email contient une adresse email qui est déja pris par un autre utilisateur. Merci de le changer.";
}

if (!isset($_POST['mot_de_passe']) || empty($_POST['mot_de_passe'])) {
    $erreurs['mot_de_passe'] = "Le champ mot de passe est obligatoire.";
} elseif (mb_strlen($_POST['mot_de_passe']) < 8) {
    $erreurs['mot_de_passe'] = "Le champ mot de passe doit comporté au moins huit caractères.";
}

if (!isset($_POST['confirmer_mot_de_passe']) || empty($_POST['confirmer_mot_de_passe'])) {
    $erreurs['confirmer_mot_de_passe'] = "Le champ de confirmation du mot de passe est obligatoire.";
} elseif (mb_strlen($_POST['mot_de_passe']) < 8) {
    $erreurs['confirmer_mot_de_passe'] = "Le champ de confirmation du mot de passe doit comporté au moins huit caractères.";
}

if (
    isset($_POST['mot_de_passe']) && !empty($_POST['mot_de_passe']) &&
    isset($_POST['confirmer_mot_de_passe']) && !empty($_POST['confirmer_mot_de_passe']) &&
    mb_strlen($_POST['mot_de_passe']) >= 8 && mb_strlen($_POST['confirmer_mot_de_passe']) >= 8 &&
    $_POST['mot_de_passe'] !== $_POST['confirmer_mot_de_passe']
) {
    $erreurs['mot_de_passe'] = $erreurs['confirmer_mot_de_passe'] = "Les champs mot de passe et Confirmation du mot de passe ne sont pas identitiques.";
}

if(empty($erreurs)){
    $inscrire_utilisateur = inscrire_utilisateur($_POST['nom_de_famille'], $_POST['prenoms'], $_POST['adresse_email'], $_POST['mot_de_passe']);
    $message = "Inscription effectuée avec succès.";
}

$_SESSION['erreurs'] = $erreurs;
$_SESSION['donnees'] = $_POST;
$_SESSION['message'] = $message;

header('location:inscription.php');
