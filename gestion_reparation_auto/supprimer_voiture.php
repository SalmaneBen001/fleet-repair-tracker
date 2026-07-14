<?php
require_once "reparation_db_connexion.php";
if (!isset($_GET["matricule"]) || empty($_GET["matricule"])) {
    header("location: ListeVoiture.php");
    exit();
}
$matricule = $_GET["matricule"];
if (isset($_POST["oui"])) {
    $matricule = $_GET["matricule"];
    $st = $db->prepare("delete from voiture where matricule=:matricule");
    $st->execute([":matricule"=>$matricule]);
    header("location: ListeVoiture.php");
    exit();
}
else if (isset($_POST["non"])){
    header("location: ListeVoiture.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmation</title>
    <style>
        body {
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background-color: #f5f5f5;
        }

        div {
            background-color: white;
            padding: 50px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            border: solid 1px black;
        }
        section {
            margin-top: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 40px;
        }
        input {
            padding: 8px 20px;
            background-color: gray;
            color: white;
            border-radius: 15px;
            border: solid 1px black;
        }
        input:first-of-type {
            background-color: red;
            color: white;
        }
    </style>
</head>

<body>
    <div>
        <form action="?matricule=<?= urlencode($matricule) ?>" method="post">
            <h2>Vous voulez vraiement supprimer la voiture <br><strong><?= htmlspecialchars($matricule) ?></strong> ?</h2>
            <section>
                <input type="submit" value="Oui" name="oui">
                <input type="submit" value="Non" name="non">
            </section>
        </form>
    </div>
</body>

</html>