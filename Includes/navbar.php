<?php
include_once("connect.php");
$mon_mail = $_SESSION['mail'];
$sql_notif = "SELECT COUNT(*) as nb FROM message WHERE destinataire = :mail AND lu = 0";
$stmt_notif = $pdo->prepare($sql_notif);
$stmt_notif->execute(['mail' => $mon_mail]);
$notif = $stmt_notif->fetch();
$nb_messages = $notif['nb'];
?>

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm" style="margin-left: 250px; height: 70px;">
    <div class="container-fluid">
        <a class="navbar-brand d-lg-none" href="#">
            <img src="logo.jpeg" height="30">
        </a>
        <span class="navbar-text fw-medium">Tableau de bord</span>
        
        <div class="d-flex align-items-center">
            <a href="listeDesMessages.php" class="position-relative me-4 text-dark">
                <i class="bi bi-bell fs-4"></i>
                <?php if($nb_messages > 0): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem;">
                        <?php echo $nb_messages; ?>
                    </span>
                <?php endif; ?>
            </a>

            <div class="border-start ps-4">
                <span class="text-muted small me-2"><?php echo $_SESSION['mail']; ?></span>
                <img src="Avatar/<?php echo $_SESSION['avatar']; ?>" class="rounded-circle border" width="60" height="60">
            </div>
        </div>
    </div>
</nav>