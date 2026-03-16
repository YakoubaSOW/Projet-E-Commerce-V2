<?php
session_start();
include("connect.php");

if(!isset($_SESSION["idu"])){
    header("location:connexion.php");
    exit();
}

$idu = $_SESSION["idu"];
$mon_mail = $_SESSION["mail"];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <?php include("Includes/head.php"); ?>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-comments text-primary"></i> Mes Messages</h1>
        <a href="message.php" class="btn btn-success">
            <i class="fas fa-plus"></i> Nouvelle discussion
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="list-group list-group-flush">
                <?php
                // On récupère les messages où l'utilisateur est soit l'expéditeur, soit le destinataire
                $sql = "SELECT * FROM message 
                        WHERE mail = :mail OR destinataire = :mail 
                        ORDER BY date DESC";
                $stmt = $pdo->prepare($sql);
                $stmt->execute(['mail' => $mon_mail]);
                
                $messages = $stmt->fetchAll();

                if (count($messages) > 0) {
                    foreach($messages as $ligne) {
                        // Déterminer qui est l'interlocuteur
                        $interlocuteur = ($ligne['mail'] == $mon_mail) ? $ligne['destinataire'] : $ligne['mail'];
                        $is_sent = ($ligne['mail'] == $mon_mail);
                        ?>
                        <div class="list-group-item list-group-item-action p-3">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <h5 class="mb-1 text-primary">
                                    <i class="fas fa-user-circle me-2"></i>
                                    <?php echo htmlspecialchars($interlocuteur); ?>
                                </h5>
                                <small class="text-muted">
                                    <?php echo date('d/m/H:i', strtotime($ligne['date'])); ?>
                                </small>
                            </div>
                            <p class="mb-1 text-truncate" style="max-width: 80%;">
                                <?php if($is_sent) echo '<i class="fas fa-reply me-1 small"></i>'; ?>
                                <?php echo htmlspecialchars($ligne['message']); ?>
                            </p>
                            <div class="mt-2">
                                <a href="message.php?destinataire=<?php echo urlencode($interlocuteur); ?>" class="btn btn-sm btn-outline-primary">
                                    Répondre
                                </a>
                                <a href="supM.php?idm=<?php echo $ligne['idm']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Supprimer ce message ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='p-5 text-center text-muted'>
                            <i class='fas fa-envelope-open fa-3x mb-3'></i>
                            <p>Vous n'avez pas encore de messages.</p>
                          </div>";
                }
                ?>
            </div>
        </div>
    </div>
    
    <div class="mt-4">
        <a href="index.php" class="btn btn-secondary">Retour à l'accueil</a>
    </div>
</div>

</body>
</html>