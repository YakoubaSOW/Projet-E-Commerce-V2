<?php
session_start();
include("connect.php");

// 1. VERIFICATION DE LA SESSION
if(!isset($_SESSION["idu"])){
    header("location:connexion.php");
    exit();
}
$idu = $_SESSION["idu"];

// 2. TRAITEMENT DE LA SUPPRESSION (AUTO-APPEL)
// Si on reçoit 'delete_id' en GET, c'est que l'AJAX nous appelle
if (isset($_GET['delete_id'])) {
    $idf = $_GET['delete_id'];
    
    // Sécurité : on vérifie que le favori appartient bien à l'utilisateur
    $sql = "DELETE FROM favoris WHERE idf = :idf AND idu = :idu";
    $stmt = $pdo->prepare($sql);
    $success = $stmt->execute(['idf' => $idf, 'idu' => $idu]);
    
    // On répond au script JS et on arrête tout le reste du PHP
    echo $success ? "success" : "error";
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
<div class="container mt-5">
    <h1 class="mb-4">Ma Liste de Favoris</h1>

    <div id="favoris-container">
        <?php
        $sql = "SELECT f.idf, a.ida, a.produit, a.prix, a.categorie, a.photo 
                FROM favoris f 
                JOIN annonce a ON f.ida = a.ida 
                WHERE f.idu = :idu";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute(['idu' => $idu]);
        $favoris = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (count($favoris) > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover bg-white shadow-sm" id="fav-table">
                    <thead class="table-dark">
                        <tr>
                            <th>Image</th>
                            <th>Produit</th>
                            <th>Prix</th>
                            <th>Catégorie</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($favoris as $ligne): ?>
                            <tr id="fav-row-<?php echo $ligne['idf']; ?>">
                                <td><img src="Image/<?php echo $ligne['photo']; ?>" width="50" class="rounded"></td>
                                <td><?php echo htmlspecialchars($ligne['produit']); ?></td>
                                <td><?php echo number_format($ligne['prix'], 2, ',', ' '); ?> €</td>
                                <td><span class="badge bg-info text-dark"><?php echo $ligne['categorie']; ?></span></td>
                                <td>
                                    <a href="detailAnnonce.php?ida=<?php echo $ligne['ida']; ?>" class="btn btn-info btn-sm">
                                        <i class="fas fa-eye"></i> Détails
                                    </a>
                                    <button onclick="supprimerFavori(<?php echo $ligne['idf']; ?>)" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Supprimer
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">Vous n'avez aucun favori pour le moment.</div>
        <?php endif; ?>
    </div>
</div>

<script>
function supprimerFavori(idf) {
    if(confirm("Voulez-vous vraiment retirer cette annonce de vos favoris ?")) {
        $.ajax({
            url: 'listeFavoris.php',
            type: 'GET',
            data: { delete_id: idf },
            success: function(response) {
                if(response.trim() === "success") {
                    // Animation de sortie
                    $("#fav-row-" + idf).fadeOut(400, function() {
                        $(this).remove();
                        
                        // Si c'était la dernière ligne, on affiche le message "Aucun favori"
                        if ($('#fav-table tbody tr').length === 0) {
                            $("#favoris-container").html('<div class="alert alert-info">Vous n' + "'" + 'avez aucun favori pour le moment.</div>');
                        }
                    });
                } else {
                    alert("Erreur lors de la suppression.");
                }
            }
        });
    }
}
</script>
</body>
</html>