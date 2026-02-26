<?php

session_start();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'inscription</title>
</head>

<body>

    <form action="inscription_traitement.php" method="POST" novalidate>

        <table>
            <tr>
                <td colspan="2">
                    <h1>Page d'inscription</h1>
                </td>
            </tr>

            <tr>
                <td colspan="2">
                    <?php if (!empty($_SESSION['erreurs'])) { ?>

                        <p style="color : red">
                            Oups !!! Un ou plusieurs champ(s) sont incorrectes.
                        </p>

                    <?php } elseif (empty($_SESSION['erreurs']) && !empty($_SESSION['message'])) { ?>

                        <p style="color : green">
                            <?= $_SESSION['message']; ?>
                        </p>

                    <?php } ?>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="inscription-nom-de-famille">
                        Nom de famille
                        <span style="color : red">(*)</span>
                        :
                    </label>
                </td>

                <td>
                    <input type="text" name="nom_de_famille" id="inscription-nom-de-famille" class="inscription-nom-de-famille" placeholder="Veuillez entrer votre nom de famille" required
                        value="<?= (!empty($_SESSION['donnees']['nom_de_famille'])) ? $_SESSION['donnees']['nom_de_famille'] : '' ?>">

                    <p style="color : red; margin: 0; padding:0;">
                        <?= (!empty($_SESSION['erreurs']['nom_de_famille'])) ? $_SESSION['erreurs']['nom_de_famille'] : '' ?>
                    </p>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="inscription-prenoms">
                        Prénom(s)
                        <span style="color : red">(*)</span>
                        :
                    </label>
                </td>

                <td>
                    <input type="text" name="prenoms" id="prenoms" class="inscription-prenoms" placeholder="Veuillez entrer votre ou vos prénom(s)" required
                        value="<?= (!empty($_SESSION['donnees']['prenoms'])) ? $_SESSION['donnees']['prenoms'] : '' ?>">

                    <p style="color : red; margin: 0; padding:0;">
                        <?= (!empty($_SESSION['erreurs']['prenoms'])) ? $_SESSION['erreurs']['prenoms'] : '' ?>
                    </p>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="inscription-adresse-email">
                        Adresse email
                        <span style="color : red">(*)</span>
                        :
                    </label>
                </td>

                <td>
                    <input type="email" name="adresse_email" id="inscription-adresse-email" class="inscription-adresse-email" placeholder="Veuillez entrer votre adresse email" required
                        value="<?= (!empty($_SESSION['donnees']['adresse_email'])) ? $_SESSION['donnees']['adresse_email'] : '' ?>">

                    <p style="color : red; margin: 0; padding:0;">
                        <?= (!empty($_SESSION['erreurs']['adresse_email'])) ? $_SESSION['erreurs']['adresse_email'] : '' ?>
                    </p>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="inscription-mot-de-passe">
                        Mot de passe
                        <span style="color : red">(*)</span>
                        :
                    </label>
                </td>

                <td>
                    <input type="password" name="mot_de_passe" id="inscription-mot-de-passe" class="inscription-mot-de-passe" placeholder="Veuillez entrer votre mot de passe" required
                        value="<?= (!empty($_SESSION['donnees']['mot_de_passe'])) ? $_SESSION['donnees']['mot_de_passe'] : '' ?>">

                    <p style="color : red; margin: 0; padding:0;">
                        <?= (!empty($_SESSION['erreurs']['mot_de_passe'])) ? $_SESSION['erreurs']['mot_de_passe'] : '' ?>
                    </p>
                </td>
            </tr>

            <tr>
                <td>
                    <label for="inscription-confirmer-mot-de-passe">
                        Confirmation du mot de passe
                        <span style="color : red">(*)</span>
                        :
                    </label>
                </td>

                <td>
                    <input type="password" name="confirmer_mot_de_passe" id="inscription-confirmer-mot-de-passe" class="inscription-confirmer-mot-de-passe" placeholder="Veuillez confirmer votre mot de passe" required
                        value="<?= (!empty($_SESSION['donnees']['confirmer_mot_de_passe'])) ? $_SESSION['donnees']['confirmer_mot_de_passe'] : '' ?>">

                    <p style="color : red; margin: 0; padding:0;">
                        <?= (!empty($_SESSION['erreurs']['confirmer_mot_de_passe'])) ? $_SESSION['erreurs']['confirmer_mot_de_passe'] : '' ?>
                    </p>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="reset" name="annuler" id="inscription-annuler" class="inscription-annuler" value="Annuler">
                </td>

                <td>
                    <input type="submit" name="soumettre" id="inscription-soumettre" class="inscription-soumettre" value="S'inscrire">
                </td>
            </tr>
        </table>

    </form>

</body>

</html>