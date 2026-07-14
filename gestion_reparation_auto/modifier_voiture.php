<?php
require_once "reparation_db_connexion.php";
session_start();
if (!isset($_GET["matricule"]) || empty($_GET["matricule"])) {
    header("location: ListeVoiture.php");
    exit();
}
$matricule = $_GET["matricule"];
if (isset($_POST["modifier"])) {
    if (!empty($_POST["marque"]) && !empty($_POST["annee"]) && !empty($_POST["numclient"])) {
        $marque_saisie = $_POST["marque"];
        $annee_saisie = $_POST["annee"];
        $numclient_saisie = $_POST["numclient"];
        try {
            $stmt = $db->prepare("update voiture set marque=:marque, annee=:annee, numclient=:numclient where matricule=:matricule");
            $success = $stmt->execute([":marque" => $marque_saisie, ":annee" => $annee_saisie, ":numclient" => $numclient_saisie, ":matricule" => $matricule]);
            if ($success) {
                $_SESSION["message"] = "Modification réussie";
            } else {
                $_SESSION["message"] = "Echec de la modification";
            }
        } catch (PDOException $e) {
            $_SESSION["message"] = "Erreur SQL : Numéro client inexistant";
        }
        header("location: ListeVoiture.php");
        exit();
    } else {
        echo "Veuillez remplir tous les champs !";
    }
}
$st = $db->prepare("select * from voiture where matricule=:matricule");
$st->execute([":matricule" => $matricule]);
$result = $st->fetch(PDO::FETCH_ASSOC);
if (!$result) {
    header("location: ListeVoiture.php");
    exit();
}
$marque = $result["marque"];
$annee = $result["annee"];
$numclient = $result["numclient"];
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
            color: #333;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .container {
            width: 100%;
            max-width: 600px;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
        }

        h2 {
            margin-top: 0;
            margin-bottom: 25px;
            color: #2c3e50;
            border-bottom: 2px solid #eceff1;
            padding-bottom: 10px;
            font-size: 22px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-bottom: 25px;
        }

        @media (min-width: 480px) {
            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .full-width {
                grid-column: span 2;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        label {
            margin-bottom: 8px;
            color: #546e7a;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"] {
            padding: 12px;
            border: 1px solid #cfd8dc;
            border-radius: 6px;
            font-size: 15px;
            transition: border-color 0.3s, box-shadow 0.3s;
            background-color: #fafafa;
            box-sizing: border-box;
            width: 100%;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
            outline: none;
            background-color: #fff;
        }

        input[readonly] {
            background-color: #e9ecef;
            color: #6c757d;
            border-color: #ced4da;
            cursor: not-allowed;
        }

        input[readonly]:focus {
            border-color: #ced4da;
            box-shadow: none;
            background-color: #e9ecef;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background-color: #28a745;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #218838;
        }

        .btn-back {
            display: inline-block;
            margin-top: 15px;
            color: #546e7a;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.2s;
        }

        .btn-back:hover {
            color: #2c3e50;
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Modifier le véhicule</h2>

        <form action="" method="post">
            <div class="form-grid">
                <div class="form-group full-width">
                    <label for="matricule">Matricule :</label>
                    <input type="text" name="matricule" id="matricule" value="<?= htmlspecialchars($matricule) ?>" readonly>
                </div>

                <div class="form-group">
                    <label for="marque">Marque :</label>
                    <input type="text" name="marque" id="marque" value="<?= htmlspecialchars($marque) ?>" required>
                </div>

                <div class="form-group">
                    <label for="annee">Année :</label>
                    <input type="number" name="annee" id="annee" min="1900" max="2026" value="<?= htmlspecialchars($annee) ?>" required>
                </div>

                <div class="form-group full-width">
                    <label for="num">Numéro Client :</label>
                    <input type="text" name="numclient" id="num" value="<?= htmlspecialchars($numclient) ?>" required>
                </div>
            </div>

            <input type="submit" value="Enregistrer les modifications" name="modifier" class="btn-submit">
        </form>

        <div class="text-center" style="text-align: center;">
            <a href="ListeVoiture.php" class="btn-back">← Retour à la liste</a>
        </div>
    </div>
</body>

</html>