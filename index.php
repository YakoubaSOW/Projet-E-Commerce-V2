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


<div class="text-center">
    <h1>Bienvenue sur Leboncoin V2 <?php echo $_SESSION["prenom"]?> <?php echo $_SESSION["nom"]?></h1>
</div>

<div id="kt_app_content" class="app-content flex-column-fluid">
    <div id="kt_app_content_container" class="app-container container-fluid">
        <h3>Liste des annonces </h3>

        <div id="kt_app_content_container">
            <form action="" method="post">
                Recherche :
                <input class="form-control w-5" type="text" name="produit" placeholder="Nom du produit :">
                Catégorie :
                <select class="form-select form-select-sm w-5" aria-label=".form-select-sm example" name="mail">
                    <option value="ctg">  Toute les catégorie  </option>
                    <?php
                    $sql = "SELECT DISTINCT categorie FROM annonce ORDER BY date DESC";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute();
                    while($ligne = $stmt->fetch(PDO::FETCH_ASSOC)){
                        echo "<option value='".$ligne["categorie"]."'>".$ligne["categorie"]."</option>";
                    }
                    ?>
                </select>
                <input class="btn btn-outline-success mt-3" type="submit" value="Rechercher" name="bouton">
            </form>
        </div>

        <div class="container mt-4">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <?php
                $sql = "SELECT * FROM annonce ORDER BY date DESC";

                if(isset($_POST["bouton"])){
                    $produit = $_POST["produit"];
                    $categorie = $_POST["mail"];
                    if($categorie != "ctg"){
                        $sql = "SELECT * FROM annonce WHERE produit LIKE :produit AND categorie = :categorie ORDER BY date DESC";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute(['produit' => "%$produit%", 'categorie' => $categorie]);
                    } else {
                        $sql = "SELECT * FROM annonce WHERE produit LIKE :produit ORDER BY date DESC";
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute(['produit' => "%$produit%"]);
                    }
                } else {
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute();
                }

                while($ligne = $stmt->fetch(PDO::FETCH_ASSOC)){
                    ?>
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <img src="image/<?php echo $ligne['photo']; ?>" class="card-img-top" alt="..." style="height: 200px; object-fit: cover;">

                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <h5 class="card-title text-truncate"><?php echo htmlspecialchars($ligne["produit"]); ?></h5>
                                    <span class="badge bg-success"><?php echo number_format($ligne["prix"], 2, ',', ' '); ?> €</span>
                                </div>
                                <p class="card-text text-muted small">
                                    Catégorie : <?php echo htmlspecialchars($ligne["categorie"]); ?><br>
                                    Publié le : <?php echo date('d/m/Y', strtotime($ligne["date"])); ?>
                                </p>
                            </div>

                            <div class="card-footer bg-white border-top-0 d-flex justify-content-between">
                                <a href="detailAnnonce.php?ida=<?php echo $ligne['ida']; ?>" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye"></i> Voir le détail
                                </a>
                                <a href="favoris.php?ida=<?php echo $ligne['ida']; ?>" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-heart"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
</div>

</body>
</html>