<?php $lien = ".php"; ?>
<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 250px; height: 100vh; position: fixed;">
    <a href="index<?php echo $lien; ?>" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <img src="Logo/logo.jpeg" alt="Logo" class="me-2" style="height: 40px;">
        <span class="fs-4 fw-bold">Leboncoin V2</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index<?php echo $lien; ?>" class="nav-link text-white active">
                <i class="bi bi-house-door me-2"></i> Accueil
            </a>
        </li>
				<li>
            <a href="creationAnnonce<?php echo $lien; ?>" class="nav-link text-white">
                <i class="bi bi- megaphone me-2"></i> Créer une Annonces
            </a>
        </li>
        <li>
            <a href="mesAnnonces<?php echo $lien; ?>" class="nav-link text-white">
                <i class="bi bi- megaphone me-2"></i> Mes Annonces
            </a>
        </li>
        <li>
            <a href="favoris<?php echo $lien; ?>" class="nav-link text-white">
                <i class="bi bi-heart me-2"></i> Mes Favoris
            </a>
        </li>
        <li>
            <a href="listeDesMessages<?php echo $lien; ?>" class="nav-link text-white">
                <i class="bi bi-chat-dots me-2"></i> Mes Messages
            </a>
        </li>
				<li>
            <a href="index.php?action=logout" class="nav-link text-white">
                <i class="bi bi-chat-dots me-2"></i> Déconnexion
            </a>
        </li>
    </ul>
		<!--
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="Avatar/<?php echo $_SESSION['avatar']; ?>" alt="" width="32" height="32" class="rounded-circle me-2">
            <strong><?php echo $_SESSION['prenom']; ?></strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser1">
            <li><a class="dropdown-item" href="profil<?php echo $lien; ?>">Mon profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="index.php?action=logout">Déconnexion</a></li>
        </ul>
    </div>
-->
</div>