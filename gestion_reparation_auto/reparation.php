<?php
require_once "reparation_db_connexion.php";
session_start();
if (!isset($_SESSION["result"])) {
    header("location: connection.php");
    exit();
}
$st = $db->prepare("select * from reparation where matricule=:matricule");
$st->execute([":matricule" => $_SESSION["result"]["matricule"]]);
$liste_reparations = $st->fetchAll(PDO::FETCH_ASSOC);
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

        h2,
        h3 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #2c3e50;
            border-bottom: 2px solid #eceff1;
            padding-bottom: 10px;
        }

        h2 {
            font-size: 22px;
        }

        h3 {
            font-size: 18px;
            margin-top: 10px;
        }

        /* Carte Profil du Véhicule Connecté */
        .vehicle-profile {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 6px;
            border-left: 4px solid #007bff;
        }

        @media (max-width: 600px) {
            .vehicle-profile {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }

        .info-group {
            display: flex;
            flex-direction: column;
        }

        .info-label {
            font-size: 12px;
            text-transform: uppercase;
            color: #78909c;
            font-weight: 600;
            margin-bottom: 4px;
            letter-spacing: 0.5px;
        }

        .info-value {
            font-size: 16px;
            color: #2c3e50;
            font-weight: bold;
        }

        /* Badge spécifique pour le matricule dans la carte */
        .badge-matricule-profile {
            background-color: #2c3e50;
            color: #ffffff;
            padding: 4px 10px;
            border-radius: 4px;
            font-family: monospace;
            display: inline-block;
            margin-top: 2px;
        }

        /* Style du Tableau de réparations */
        .table-responsive {
            overflow-x: auto;
            width: 100%;
            border: 1px solid #eceff1;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        th {
            background-color: #fafbfc;
            color: #546e7a;
            padding: 14px;
            font-weight: 600;
            border-bottom: 2px solid #eceff1;
            font-size: 13px;
            text-transform: uppercase;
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

        .text-price {
            font-weight: bold;
            color: #2e7d32;
        }

        .text-date {
            color: #78909c;
            font-size: 14px;
        }

        .no-data {
            text-align: center;
            color: #78909c;
            padding: 25px 0;
            font-style: italic;
        }

        /* Bouton Déconnexion */
        .logout-wrapper {
            width: 100%;
            max-width: 900px;
            display: flex;
            justify-content: flex-end;
        }

        .btn-logout {
            background-color: #cfd8dc;
            color: #37474f;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s, color 0.2s;
        }

        .btn-logout:hover {
            background-color: #e53e3e;
            color: white;
        }
    </style>
</head>

<body>
    <!-- BLOC 1 : INFORMATIONS DU VÉHICULE -->
    <div class="container">
        <h2>Mon Espace Véhicule</h2>
        <div class="vehicle-profile">
            <div class="info-group">
                <span class="info-label">Matricule</span>
                <div><span class="badge-matricule-profile"><?= htmlspecialchars($_SESSION["result"]["matricule"]) ?></span></div>
            </div>
            <div class="info-group">
                <span class="info-label">Marque / Modèle</span>
                <span class="info-value"><?= htmlspecialchars($_SESSION["result"]["marque"]) ?></span>
            </div>
            <div class="info-group">
                <span class="info-label">Année de mise en circulation</span>
                <span class="info-value"><?= htmlspecialchars($_SESSION["result"]["annee"]) ?></span>
            </div>
            <div class="info-group">
                <span class="info-label">Code Client Associé</span>
                <span class="info-value">#<?= htmlspecialchars($_SESSION["result"]["numclient"]) ?></span>
            </div>
        </div>
    </div>
    <!-- BLOC 2 : HISTORIQUE DES RÉPARATIONS -->
    <div class="container">
        <h3>Historique des réparations</h3>

        <?php if (count($liste_reparations) > 0): ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Numéro réparation</th>
                            <th>Matricule</th>
                            <th>Description</th>
                            <th>Date réparation</th>
                            <th>Coût</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($liste_reparations as $reparation): ?>
                            <tr>
                                <td>#<?= htmlspecialchars($reparation["numrep"]) ?></td>
                                <td>
                                    <span class="badge-matricule"><?= htmlspecialchars($reparation["matricule"]) ?></span>
                                </td>
                                <td><?= htmlspecialchars($reparation["description"]) ?></td>
                                <td class="text-date">
                                    <?php
                                    $date = new DateTime($reparation["daterep"]);
                                    echo $date->format('d/m/Y');
                                    ?>
                                </td>
                                <td class="text-price"><?= htmlspecialchars($reparation["cout"]) ?> DH</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p style="color: #777; text-align: center; margin: 20px 0;">Aucune réparation enregistrée pour le moment.</p>
        <?php endif; ?>
    </div>
</body>

</html>