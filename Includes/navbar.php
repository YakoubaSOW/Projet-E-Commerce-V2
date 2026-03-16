<?php
// On compte les messages non lus pour l'utilisateur connecté
$mon_mail = $_SESSION['mail'];
$sql_notif = "SELECT COUNT(*) as nb FROM message WHERE destinataire = :mail AND lu = 0";
$stmt_notif = $pdo->prepare($sql_notif);
$stmt_notif->execute(['mail' => $mon_mail]);
$notif = $stmt_notif->fetch();
$nb_messages = $notif['nb'];
?>

<div class="app-navbar flex-shrink-0 align-self-end">
    <div class="app-navbar-item position-relative me-3" id="notification-container" style="cursor: pointer;" onclick="window.location.href='listeMessage.php'">
        <i class="bi bi-bell-fill fs-1 text-<?php echo ($nb_messages > 0) ? 'primary' : 'secondary'; ?>"></i>
        
        <?php if($nb_messages > 0): ?>
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger text-white">
                <?php echo $nb_messages; ?>
            </span>
        <?php endif; ?>
    </div>

    <?php include "user_menu.php"; ?>
</div>