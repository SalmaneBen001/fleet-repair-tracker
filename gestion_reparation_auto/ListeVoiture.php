<?php
require_once "reparation_db_connexion.php";
session_start();
/* Direct HyperLink */
if (isset($_GET["action"]) && $_GET["action"] === "supprimer" && !empty($_GET["matricule"])) {
    $matricule_a_supprimer = $_GET["matricule"];
    try {
        $st_delete = $db->prepare("delete from voiture where matricule=:matricule");
        $st_delete->execute([":matricule" => $matricule_a_supprimer]);
    } catch (PDOException $e) {
        $_SESSION["message"] = "Impossible de supprimer : cette voiture est liée à des réparations";
    }
    header("Location: ListeVoiture.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voiture</title>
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
            gap: 30px;
        }

        .container {
            width: 100%;
            max-width: 900px;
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

        /* Formulaire en grille à deux colonnes */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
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
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.15);
            outline: none;
            background-color: #fff;
        }

        /* Bouton Soumettre */
        .btn-submit {
            grid-column: span 2;
            padding: 14px;
            background-color: #007bff;
            border: none;
            border-radius: 6px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        @media (max-width: 600px) {
            .btn-submit {
                grid-column: span 1;
            }
        }

        .btn-submit:hover {
            background-color: #0056b3;
        }

        /* Messages d'état */
        .alert {
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 15px;
            font-weight: 500;
        }

        .alert-error {
            background-color: #fde8e8;
            border: 1px solid #f8b4b4;
            color: #e53e3e;
        }

        .alert-success {
            background-color: #def7ec;
            border: 1px solid #b3f5d4;
            color: #03543f;
        }

        /* Tableau moderne */
        .table-responsive {
            overflow-x: auto;
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
            color: #546e7a;
            padding: 14px;
            font-weight: 600;
            border-bottom: 2px solid #eceff1;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eceff1;
            color: #37474f;
            font-size: 15px;
        }

        tr:hover {
            background-color: #f9fbfd;
        }

        /* Liens d'actions */
        .actions-cell {
            display: flex;
            gap: 12px;
        }

        .btn-action {
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .btn-edit {
            color: #007bff;
            background-color: rgba(0, 123, 255, 0.08);
        }

        .btn-edit:hover {
            background-color: rgba(0, 123, 255, 0.15);
        }

        .btn-delete {
            color: #e53e3e;
            background-color: rgba(229, 62, 62, 0.08);
        }

        .btn-delete:hover {
            background-color: rgba(229, 62, 62, 0.15);
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Ajouter un véhicule</h2>

        <?php
        $msg_erreur = "";
        if (isset($_POST["ajouter"])) {
            if (!empty($_POST["matricule"]) && !empty($_POST["marque"]) && !empty($_POST["annee"]) && !empty($_POST["numclient"])) {
                $matricule = $_POST["matricule"];
                $marque = $_POST["marque"];
                $annee = $_POST["annee"];
                $numclient = $_POST["numclient"];
                try {
                    $st = $db->prepare("INSERT INTO voiture VALUES (:matricule, :marque, :annee, :numclient)");
                    $st->execute([":matricule" => $matricule, ":marque" => $marque, ":annee" => $annee, ":numclient" => $numclient]);
                    header("Location: ListeVoiture.php");
                    exit();
                } catch (PDOException $e) {
                    $msg_erreur = "Erreur : Le matricule existe déjà ou le numéro client est invalide.";
                }
            } else {
                $msg_erreur = "Veuillez remplir tous les champs !";
            }
        }

        if (!empty($msg_erreur)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($msg_erreur) ?></div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-grid">
                <div class="form-group">
                    <label for="matricule">Matricule :</label>
                    <input type="text" name="matricule" id="matricule" required>
                </div>
                <div class="form-group">
                    <label for="marque">Marque :</label>
                    <input type="text" name="marque" id="marque" required>
                </div>
                <div class="form-group">
                    <label for="annee">Année :</label>
                    <input type="number" name="annee" id="annee" min="1900" max="2026" required>
                </div>
                <div class="form-group">
                    <label for="num">Numéro Client :</label>
                    <input type="text" name="numclient" id="num" required>
                </div>
            </div>
            <input type="submit" value="Ajouter" name="ajouter" class="btn-submit">
        </form>
    </div>

    <!-- SECTION TABLEAU -->
    <div class="container">
        <h2>Liste des véhicules enregistrés</h2>

        <?php
        if (isset($_SESSION["message"])) {
            echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION["message"]) . '</div>';
            unset($_SESSION["message"]);
        }

        $stmt = $db->prepare("select * from voiture");
        $stmt->execute();
        $liste_voitures = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($liste_voitures) > 0):
        ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Matricule</th>
                            <th>Marque</th>
                            <th>Année</th>
                            <th>Num Client</th>
                            <th>Opérations</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($liste_voitures as $voiture): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($voiture["matricule"]) ?></strong></td>
                                <td><?= htmlspecialchars($voiture["marque"]) ?></td>
                                <td><?= htmlspecialchars($voiture["annee"]) ?></td>
                                <td><?= htmlspecialchars($voiture["numclient"]) ?></td>
                                <td class="actions-cell">
                                    <a href="modifier_voiture.php?matricule=<?= urlencode($voiture["matricule"]) ?>" class="btn-action btn-edit">Modifier</a>
                                    <a href="ListeVoiture.php?action=supprimer&matricule=<?= urlencode($voiture["matricule"]) ?>" onclick="return confirm('Voulez-vous vraiment supprimer cette voiture ?');" class="btn-action btn-delete">Supprimer</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color: #777; text-align: center; margin: 20px 0;">Aucun véhicule trouvé dans la base de données.</p>
        <?php endif; ?>
    </div>
</body>

</html>