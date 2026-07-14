<?php
require_once "reparation_db_connexion.php";
session_start();
$erreur = "";
if (isset($_POST["connecter"])) {
    if (!empty($_POST["matricule"]) && !empty($_POST["numclient"])) {
        $matricule = $_POST["matricule"];
        $numclient = $_POST["numclient"];
        $st = $db->prepare("select * from voiture where matricule=:matricule and numclient=:numclient");
        $st->execute([":matricule" => $matricule, ":numclient" => $numclient]);
        $result = $st->fetch(PDO::FETCH_ASSOC);
        if ($result) {
            $_SESSION["result"] = $result;
            header("location: reparation.php");
            exit();
        } else {
            $erreur = "Matricule ou numéro client incorrect!";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        /* Conteneur de la page de connexion */
        .login-container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
        }

        .login-container h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }

        /* Groupes de champs */
        .form-group {
            margin-bottom: 20px;
        }

        /* Style des labels */
        label {
            display: block;
            margin-bottom: 8px;
            color: #666;
            font-weight: 600;
            font-size: 14px;
        }

        /* Style des champs de texte */
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }

        /* Effet au clic sur un champ */
        input[type="text"]:focus {
            border-color: #007bff;
            outline: none;
        }

        /* Style du bouton de connexion */
        input[type="submit"] {
            width: 100%;
            padding: 12px;
            background-color: #007bff;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        /* Effet au survol du bouton */
        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* Style du message d'erreur */
        .error-message {
            background-color: #fde8e8;
            border: 1px solid #f8b4b4;
            color: #e53e3e;
            padding: 12px;
            border-radius: 4px;
            margin-top: 20px;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Connexion</h2>

        <form action="" method="post">
            <div class="form-group">
                <label for="matricule">Matricule :</label>
                <input type="text" id="matricule" name="matricule">
            </div>

            <div class="form-group">
                <label for="num">Num Client :</label>
                <input type="text" id="num" name="numclient">
            </div>

            <input type="submit" value="Se connecter" name="connecter">
        </form>

        <?php if (!empty($erreur)): ?>
            <div class="error-message">
                <strong><?= htmlspecialchars($erreur) ?></strong>
            </div>
        <?php endif; ?>
    </div>
</body>

</html>