<?php
session_start();
include("connect.php");

// Vérification de la connexion
if(!isset($_SESSION["idu"])){
    header("location:connexion.php");
    exit();
}

$ida = $_GET['ida'];

// Requête améliorée : on récupère l'annonce ET les infos du vendeur (nom, prenom)
$sql = "SELECT a.*, u.nom as vendeur_nom, u.prenom as vendeur_prenom 
        FROM annonce a 
        INNER JOIN user u ON a.idu = u.idu 
        WHERE a.ida = :ida";

$stmt = $pdo->prepare($sql);
$stmt->execute(['ida' => $ida]);
$annonce = $stmt->fetch();

if(!$annonce) { 
    echo "<div class='alert alert-danger'>Annonce introuvable.</div>"; 
    exit; 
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

<div class="container py-5">
    <a href="index.php" class="btn btn-outline-secondary mb-4">
        <i class="fas fa-arrow-left"></i> Retour aux annonces
    </a>

    <div class="card shadow-lg border-0">
        <div class="row g-0">
            <div class="col-md-6">
                <img src="image/<?php echo !empty($annonce['photo']) ? $annonce['photo'] : 'defaut.png'; ?>" 
                    class="img-fluid rounded-start h-100 w-100" 
                    style="object-fit: cover; min-height: 400px;" 
                    alt="<?php echo htmlspecialchars($annonce['produit']); ?>">
            </div>

            <div class="col-md-6">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <h1 class="card-title h2 fw-bold"><?php echo htmlspecialchars($annonce['produit']); ?></h1>
                        <span class="badge bg-success fs-4"><?php echo number_format($annonce['prix'], 2, ',', ' '); ?> €</span>
                    </div>
                    
                    <p class="text-muted mt-2">
                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars($annonce['categorie']); ?> | 
                        <i class="fas fa-calendar-alt"></i> Publié le <?php echo date('d/m/Y', strtotime($annonce['date'])); ?>
                    </p>

                    <hr>

                    <h5>Description</h5>
                    <p class="card-text text-secondary" style="white-space: pre-line;">
                        <?php echo htmlspecialchars($annonce['description']); ?>
                    </p>

                    <hr>

                    <div class="bg-light p-3 rounded shadow-sm">
                        <h5 class="mb-3"><i class="fas fa-user-circle"></i> Informations Vendeur</h5>
                        <ul class="list-unstyled mb-0">
                            <li><strong>Nom :</strong> <?php echo htmlspecialchars($annonce['vendeur_prenom'] . " " . $annonce['vendeur_nom']); ?></li>
                            <li><strong>Email :</strong> <span class="text-primary"><?php echo htmlspecialchars($annonce['mail']); ?></span></li>
                        </ul>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <a href="listeDesMessages?destinataire=<?php echo urlencode($annonce['mail']); ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-paper-plane"></i> Envoyer un message au vendeur
                        </a>
                        
                        <a href="favoris?ida=<?php echo $annonce['ida']; ?>" class="btn btn-outline-danger">
                            <i class="fas fa-heart"></i> Ajouter aux favoris
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>