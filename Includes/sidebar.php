
<!--TODO fix le fait que quand on réduit la sidebar, le bouton pour redévelopper la sidebar bouge quand on tente d'y accéder (car ça développe le temps du survol la sidebar)-->
<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
<?php include "Includes/Sidebar/logo.php"; ?>
			<!--begin::sidebar menu-->
			<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
				<!--begin::Menu wrapper-->
				<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
					<!--begin::Scroll wrapper-->
					<div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
						<!--begin::Menu-->
						<div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
						<div class="menu-item pt-5">
								<div class="menu-content">
									<span class="menu-heading fw-bold text-uppercase fs-7">VOTRE COMPTE</span>
								</div>
							</div>
							<div class="menu-item">
								<a class="menu-link" href="informationUser<?php echo $lien; ?>" >
									<span class="menu-icon">
										<i class="bi bi-info-circle-fill fs-2">
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</span>
									<span class="menu-title">Mes Informations</span>
								</a>
							</div>
							<div class="menu-item pt-5">
								<div class="menu-content">
									<span class="menu-heading fw-bold text-uppercase fs-7">Accueil</span>
								</div>
							</div>
							<div class="menu-item">
								<a class="menu-link" href="index<?php echo $lien; ?>" >
									<span class="menu-icon">
										<i class="bi bi-pencil-square fs-2"></i>
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</span>
									<span class="menu-title">Accueil</span>
								</a>
							</div>
							<div class="menu-item pt-5">
								<div class="menu-content">
									<span class="menu-heading fw-bold text-uppercase fs-7">ANNONCE</span>
								</div>
							</div>
							<div class="menu-item">
								<a class="menu-link" href="createAnnonce<?php echo $lien; ?>" >
									<span class="menu-icon">
										<i class="bi bi-border-width fs-2">
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</span>
									<span class="menu-title">Créer une Annone</span>
								</a>
							</div>
							<div class="menu-item">
								<a class="menu-link" href="mesAnnonces<?php echo $lien; ?>" >
									<span class="menu-icon">
										<i class="bi bi-table fs-2">
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</span>
									<span class="menu-title">Mes Annonces</span>
								</a>
							</div>
							<div class="menu-item">
								<a class="menu-link" href="listeFavoris<?php echo $lien; ?>" >
									<span class="menu-icon">
										<i class="bi bi-bar-chart-fill fs-2">
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</span>
									<span class="menu-title">Mes Annonces Favorites</span>
								</a>
							</div>
							<div class="menu-item pt-5">
								<div class="menu-content">
									<span class="menu-heading fw-bold text-uppercase fs-7">Message</span>
								</div>
							</div>
							<div class="menu-item">
								<a class="menu-link" href="listeDesMessages<?php echo $lien; ?>" >
									<span class="menu-icon">
										<i class="bi bi-pencil-square fs-2"></i>
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</span>
									<span class="menu-title">Mes conversation</span>
								</a>
							</div>							
							<div class="menu-item pt-5">
								<div class="menu-content">
									<span class="menu-heading fw-bold text-uppercase fs-7">Déconnexion</span>
								</div>
							</div>
							<div class="menu-item">
								<a class="menu-link" href="index?action=logout<?php echo $lien; ?>" >
									<span class="menu-icon">
										<i class="bi bi-pencil-square fs-2"></i>
											<span class="path1"></span>
											<span class="path2"></span>
										</i>
									</span>
									<span class="menu-title">Déconnexion</span>
								</a>
							</div>											
						</div>
						<!--end::Menu-->
					</div>
					<!--end::Scroll wrapper-->
				</div>
				<!--end::Menu wrapper-->
			</div>
		</div>