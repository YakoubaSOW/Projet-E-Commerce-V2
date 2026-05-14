<?php
session_start();
if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy(); // Détruit la session
    header("location:connexion.php"); // Redirige vers la page de connexion
    exit();
}

$idu = $_SESSION["idu"];
include("connect.php");

if(!isset($_SESSION["idu"])){
    header("location:connexion.php");
    exit();
}

$editArt = null;
if (isset($_GET['edit'])) {
    { if ($ligne['ida'] === $_GET['edit']) $editArt = $ligne; }
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<?php include("Includes/head.php"); ?>
<meta charset="UTF-8">
</head>
<body class="bg-light">
<?php include("Includes/navbar.php"); ?>
<?php include("Includes/sidebar.php"); ?>
<div id="kt_app_content" class="app-content flex-column-fluid">


    <div id="kt_app_content_container" class="app-container container-fluid">
        <div id="kt_app_content_container">
            <h1>Liste de mes Annonces</h1>
            <table class="table table-bordered table-striped mt-3 text-center">
                <thead>
                    <tr>
                        <th>PRODUIT</th><th>IMAGE</th><th>PRIX</th><th>DESCRIPTION</th><th>CATEGORIE</th><th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM annonce WHERE idu = $idu";
                    $stmt = $pdo->prepare($sql);
                    while($ligne = $stmt->fetch(PDO::FETCH_ASSOC)){
                        echo "<tr data-id='".$ligne['ida']."'>
                                <td>".$ligne["produit"]."</td>
                                <td><img src='Image/".$ligne["photo"]."' width='100'></td>
                                <td>".$ligne["prix"]."</td>
                                <td>".$ligne["description"]."</td>
                                <td>".$ligne["categorie"]."</td>
                                <td>".$ligne["date"]."</td>
                                <td><a href='?edit=".$ligne['ida']." class='btn btn-outline btn-sm'>✏️</a>
                                    <form method='POST' style='display:inline;'>
                                        <input type='hidden' name='action' value='delete'>
                                        <input type='hidden' name='id' value=".$ligne['ida'].">
                                        <button type='submit' class='btn btn-danger btn-sm'>🗑️</button>
                                    </form></td>
                            </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>