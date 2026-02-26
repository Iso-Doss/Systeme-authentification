<?php

/**
 * Cette fonction permet de se connecter a une base de données.
 * 
 * @return bool|PDO L'instance de la base de de données.
 */
function connexion_base_de_donnees(): bool|PDO
{
    try {
        return new PDO(
            'mysql:host=localhost:8889;dbname=authentification;charset=utf8',
            'root',
            'root'
        );
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Cette fonction peremt de verrifier si une adresse email existe dans la table utilisateur de la base de données.
 * 
 * @param string $email L'adresse email.
 * @return bool Es ce que l'adresse email existe ou pas.
 */
function adresse_email_exist(string $email): bool
{
    $adresse_email_exist = false;

    $instance_base_de_donnee = connexion_base_de_donnees();

    $requette = "SELECT * FROM utilisateur WHERE email=:email";

    $resultat = $instance_base_de_donnee->prepare($requette);

    $resultat->execute(['email' => $email]);

    $utilisateur = $resultat->fetch();

    $adresse_email_exist = (is_array($utilisateur)) ? true : $adresse_email_exist;

    return $adresse_email_exist;
}

/**
 * cette fonction permet d'inscrire un utilisateur dans la table utilisateur de la base de données.
 * 
 * @param string $nom Le nom de l'utilisateur.
 * @param string $prenoms Le ou les prénom(s) de l'utilisateur.
 * @param string $email L'adresse email de l'utilisateur.
 * @param string $mot_de_passe Le mot de passe de l'utilisateur.
 */
function inscrire_utilisateur(string $nom, string $prenoms, string $email, string $mot_de_passe): bool
{
    $inscrire_utilisateur = false;

    $instance_base_de_donnee = connexion_base_de_donnees();

    $requette = "INSERT INTO utilisateur(nom, prenoms, email, mot_de_passe, creer_le, mise_a_jour_le, supprimer_le) VALUES(:nom, :prenoms, :email, :mot_de_passe, NOW(), NOW(), NOW())";

    $resultat = $instance_base_de_donnee->prepare($requette);

    $inscrire_utilisateur = $resultat->execute([
        'nom' => $nom,
        'prenoms' => $prenoms,
        'email' => $email,
        'mot_de_passe' => $mot_de_passe,
    ]);

    return $inscrire_utilisateur;
}
