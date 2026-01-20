<?php
// views/utilisateurs.php
require_once __DIR__ . '/../connexion/connexion.php';
require_once __DIR__ .'/../models/select/select-utilisateurs.php';


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Système de gestion intégré Akila Shops">
    <meta name="author" content="">

    <title>Gestion des Utilisateurs - Akila Shops</title>

    <?php require_once('style.php') ?>  
    
    <style>
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e3e6f0;
        }
        .table th {
            border-top: none;
            background-color: #f8f9fc;
            font-weight: 600;
        }
        .badge {
            padding: 0.4em 0.8em;
            font-weight: 500;
        }
        .btn-add-user {
            background: linear-gradient(45deg, #4e73df, #224abe);
            border: none;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
        }
        .btn-add-user:hover {
            background: linear-gradient(45deg, #224abe, #4e73df);
        }
        .modal-header {
            background: linear-gradient(45deg, #4e73df, #224abe);
            color: white;
        }
        .modal-header .btn-close {
            filter: invert(1);
        }
        .required:after {
            content: " *";
            color: #e74a3b;
        }
        .password-toggle {
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
        }
        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e3e6f0;
            margin: 0 auto;
            display: block;
        }
        .profile-upload {
            position: relative;
            cursor: pointer;
            text-align: center;
            margin-top: 10px;
        }
        .profile-upload input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 50rem;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .status-active {
            background-color: #d1e7dd;
            color: #0f5132;
        }
        .status-inactive {
            background-color: #f8d7da;
            color: #842029;
        }
        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            margin: 0 2px;
        }
        .page-title {
            color: #5a5c69;
            font-weight: 700;
            border-left: 4px solid #4e73df;
            padding-left: 1rem;
        }
        .search-box {
            position: relative;
        }
        .search-box input {
            padding-right: 40px;
        }
        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6e707e;
        }
        .form-label {
            font-weight: 500;
            color: #5a5c69;
        }
    </style>
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="pdg_dashboard.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-store"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Akila Shops</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item">
                <a class="nav-link" href="pdg_dashboard.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Tableau de Bord</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Gestion Commerciale
            </div>

            <!-- Nav Item - Approvisionnements -->
            <li class="nav-item">
                <a class="nav-link" href="../approvisionnements/liste.php">
                    <i class="fas fa-fw fa-truck-loading"></i>
                    <span>Approvisionnements</span>
                </a>
            </li>

            <!-- Nav Item - Fournisseurs -->
            <li class="nav-item">
                <a class="nav-link" href="../fournisseurs/liste.php">
                    <i class="fas fa-fw fa-user-tie"></i>
                    <span>Fournisseurs</span>
                </a>
            </li>

            <!-- Nav Item - Produits -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProduits"
                    aria-expanded="true" aria-controls="collapseProduits">
                    <i class="fas fa-fw fa-boxes"></i>
                    <span>Produits & Stocks</span>
                </a>
                <div id="collapseProduits" class="collapse" aria-labelledby="headingProduits" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Gestion des produits:</h6>
                        <a class="collapse-item" href="../produits/liste.php">Liste des Produits</a>
                        <a class="collapse-item" href="../stocks/etat.php">État des Stocks</a>
                        <a class="collapse-item" href="../stocks/transfert.php">Transferts</a>
                        <a class="collapse-item" href="../stocks/inventaire.php">Inventaire</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Ventes -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseVentes"
                    aria-expanded="true" aria-controls="collapseVentes">
                    <i class="fas fa-fw fa-shopping-cart"></i>
                    <span>Ventes</span>
                </a>
                <div id="collapseVentes" class="collapse" aria-labelledby="headingVentes" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Gestion des ventes:</h6>
                        <a class="collapse-item" href="../ventes/nouvelle.php">Nouvelle Vente</a>
                        <a class="collapse-item" href="../ventes/historique.php">Historique</a>
                        <a class="collapse-item" href="../ventes/credits.php">Crédits Clients</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">

            <!-- Heading -->
            <div class="sidebar-heading">
                Gestion Administrative
            </div>

            <!-- Nav Item - Boutiques/Depots -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseBoutiques"
                    aria-expanded="true" aria-controls="collapseBoutiques">
                    <i class="fas fa-fw fa-store-alt"></i>
                    <span>Points de Vente</span>
                </a>
                <div id="collapseBoutiques" class="collapse" aria-labelledby="headingBoutiques" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Gestion des points:</h6>
                        <a class="collapse-item" href="../boutiques/liste.php">Boutiques</a>
                        <a class="collapse-item" href="../depots/liste.php">Dépôts</a>
                        <a class="collapse-item" href="../boutiques/performance.php">Performance</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Utilisateurs -->
            <li class="nav-item active">
                <a class="nav-link" href="utilisateurs.php">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Utilisateurs</span></a>
            </li>

            <!-- Nav Item - Rapports -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseRapports"
                    aria-expanded="true" aria-controls="collapseRapports">
                    <i class="fas fa-fw fa-chart-bar"></i>
                    <span>Rapports & Stats</span>
                </a>
                <div id="collapseRapports" class="collapse" aria-labelledby="headingRapports" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Rapports:</h6>
                        <a class="collapse-item" href="../rapports/ventes.php">Ventes</a>
                        <a class="collapse-item" href="../rapports/stocks.php">Stocks</a>
                        <a class="collapse-item" href="../rapports/financier.php">Financier</a>
                        <a class="collapse-item" href="../rapports/performance.php">Performance</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Paiements -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePaiements"
                    aria-expanded="true" aria-controls="collapsePaiements">
                    <i class="fas fa-fw fa-money-bill-wave"></i>
                    <span>Paiements</span>
                </a>
                <div id="collapsePaiements" class="collapse" aria-labelledby="headingPaiements" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Gestion des paiements:</h6>
                        <a class="collapse-item" href="../paiements/clients.php">Paiements Clients</a>
                        <a class="collapse-item" href="../paiements/fournisseurs.php">Paiements Fournisseurs</a>
                        <a class="collapse-item" href="../paiements/credits.php">Crédits</a>
                    </div>
                </div>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

        </ul>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <!-- Topbar Search -->
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Rechercher produit, client, fournisseur..."
                                aria-label="Search" aria-describedby="basic-addon2">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="button">
                                    <i class="fas fa-search fa-sm"></i>
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Alerts -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-bell fa-fw"></i>
                                <!-- Counter - Alerts -->
                                <span class="badge badge-danger badge-counter">3</span>
                            </a>
                            <!-- Dropdown - Alerts -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="alertsDropdown">
                                <h6 class="dropdown-header">
                                    Centre d'Alertes
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-exclamation-triangle text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">Il y a 10 min</div>
                                        5 produits en rupture de stock
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-danger">
                                            <i class="fas fa-hand-holding-usd text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">Il y a 30 min</div>
                                        Crédit client de 150.000 FCFA échu
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-success">
                                            <i class="fas fa-truck text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="small text-gray-500">Il y a 1 heure</div>
                                        Livraison arrivée - Boutique Centre
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="../alerts/liste.php">Voir toutes les alertes</a>
                            </div>
                        </li>

                        <!-- Nav Item - Messages -->
                        <li class="nav-item dropdown no-arrow mx-1">
                            <a class="nav-link dropdown-toggle" href="#" id="messagesDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-tasks fa-fw"></i>
                                <!-- Counter - Tasks -->
                                <span class="badge badge-danger badge-counter">2</span>
                            </a>
                            <!-- Dropdown - Tasks -->
                            <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="messagesDropdown">
                                <h6 class="dropdown-header">
                                    Tâches en attente
                                </h6>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-warning">
                                            <i class="fas fa-file-invoice-dollar text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="font-weight-bold">Facture fournisseur</span>
                                        <div class="small text-gray-500">À payer avant le 15/12</div>
                                    </div>
                                </a>
                                <a class="dropdown-item d-flex align-items-center" href="#">
                                    <div class="mr-3">
                                        <div class="icon-circle bg-info">
                                            <i class="fas fa-chart-bar text-white"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <span class="font-weight-bold">Rapport mensuel</span>
                                        <div class="small text-gray-500">À générer pour novembre</div>
                                    </div>
                                </a>
                                <a class="dropdown-item text-center small text-gray-500" href="../tasks/liste.php">Voir toutes les tâches</a>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $_SESSION['user_name'] ?? 'Administrateur'; ?></span>
                                <img class="img-profile rounded-circle" src="../assets/img/avatar.png">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="../utilisateurs/profil.php">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Mon Profil
                                </a>
                                <a class="dropdown-item" href="../parametres/systeme.php">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Paramètres
                                </a>
                                <a class="dropdown-item" href="../logs/activite.php">
                                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Journal d'activité
                                </a>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Déconnexion
                                </a>
                            </div>
                        </li>

                    </ul>

                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800 page-title">Gestion des Utilisateurs</h1>
                        <div>
                            <button class="d-none d-sm-inline-block btn btn-add-user shadow-sm" data-toggle="modal" data-target="#addUserModal">
                                <i class="fas fa-user-plus fa-sm text-white-50"></i> Ajouter Utilisateur
                            </button>
                        </div>
                    </div>

                    <!-- Content Row - Statistiques -->
                    <div class="row">
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                Total Utilisateurs</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $totalUtilisateurs; ?></div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-users fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Utilisateurs Actifs</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $utilisateursActifs; ?></div>
                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                <span><?php echo round(($utilisateursActifs / max($totalUtilisateurs, 1)) * 100, 1); ?>% du total</span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-info shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                Ce Mois</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $utilisateursCeMois; ?></div>
                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                <span>Nouveaux utilisateurs</span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Dernier ajout</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                                <?php 
                                                if (!empty($utilisateurs)) {
                                                    $lastUser = $utilisateurs[0];
                                                    echo date('d/m/Y', strtotime($lastUser['date_creation']));
                                                } else {
                                                    echo '-';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-user-plus fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tableau des utilisateurs -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Liste des Utilisateurs</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Photo</th>
                                            <th>Nom & Prénom</th>
                                            <th>Email</th>
                                            <th>Date Création</th>
                                            <th>Statut</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($utilisateurs)): ?>
                                            <tr>
                                                <td colspan="6" class="text-center py-4">
                                                    <i class="fas fa-user-slash fa-2x text-muted mb-3"></i>
                                                    <p class="text-muted">Aucun utilisateur trouvé</p>
                                                </td>
                                            </tr>
                                        <?php else: ?>
                                            <?php foreach ($utilisateurs as $user): ?>
                                            <?php 
                                            $photo = !empty($user['profil_photo']) ? $user['profil_photo'] : 
                                                    'https://ui-avatars.com/api/?name=' . urlencode($user['prenom'] . ' ' . $user['nom']) . '&background=4e73df&color=ffffff&size=40';
                                            $creationDate = date('d/m/Y H:i', strtotime($user['date_creation']));
                                            ?>
                                            <tr>
                                                <td>
                                                    <img src="<?php echo $photo; ?>" alt="<?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?>" class="user-avatar">
                                                </td>
                                                <td>
                                                    <div class="fw-bold"><?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?></div>
                                                    <small class="text-muted">ID: <?php echo $user['utilisateur_id']; ?></small>
                                                </td>
                                                <td>
                                                    <a href="mailto:<?php echo $user['email']; ?>" class="text-decoration-none">
                                                        <?php echo $user['email']; ?>
                                                    </a>
                                                </td>
                                                <td><?php echo $creationDate; ?></td>
                                                <td>
                                                    <?php if ($user['statut'] == 1): ?>
                                                    <span class="status-badge status-active">
                                                        <i class="fas fa-check-circle me-1"></i>Actif
                                                    </span>
                                                    <?php else: ?>
                                                    <span class="status-badge status-inactive">
                                                        <i class="fas fa-times-circle me-1"></i>Inactif
                                                    </span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="action-buttons">
                                                        <button class="btn btn-sm btn-outline-primary" onclick="editUser(<?php echo $user['utilisateur_id']; ?>)">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger" onclick="confirmDelete(<?php echo $user['utilisateur_id']; ?>, '<?php echo htmlspecialchars($user['prenom'] . ' ' . $user['nom']); ?>')">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Akila Shops <?php echo date('Y'); ?></span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Modal Ajouter/Modifier Utilisateur -->
    <div class="modal fade" id="userModal" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Ajouter un Utilisateur</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="userForm" action="traitement_utilisateur.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" id="utilisateur_id" name="utilisateur_id">
                        <input type="hidden" name="action" id="formAction" value="add">
                        
                        <!-- Photo de profil -->
                        <div class="row mb-4">
                            <div class="col-12 text-center">
                                <img src="https://ui-avatars.com/api/?name=Photo&background=cccccc&color=ffffff&size=120" alt="Photo de profil" class="profile-preview" id="profilePreview">
                                <div class="profile-upload mt-3">
                                    <label class="btn btn-outline-primary">
                                        <i class="fas fa-camera me-2"></i>Changer la photo
                                        <input type="file" id="profil_photo" name="profil_photo" accept="image/*" style="display: none;">
                                    </label>
                                    <p class="text-muted mt-2 mb-0">Format JPG, PNG max 2MB</p>
                                </div>
                            </div>
                        </div>

                        <!-- Informations personnelles -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nom" class="form-label required">Nom</label>
                                <input type="text" class="form-control" id="nom" name="nom" required
                                       placeholder="Entrez le nom de famille">
                                <div class="invalid-feedback">
                                    Veuillez entrer un nom valide.
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="prenom" class="form-label required">Prénom</label>
                                <input type="text" class="form-control" id="prenom" name="prenom" required
                                       placeholder="Entrez le prénom">
                                <div class="invalid-feedback">
                                    Veuillez entrer un prénom valide.
                                </div>
                            </div>
                        </div>

                        <!-- Information de connexion -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="mot_de_passe" class="form-label required" id="passwordLabel">Mot de passe</label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required
                                           placeholder="Entrez un mot de passe sécurisé">
                                    <span class="password-toggle" onclick="togglePassword()">
                                        <i class="far fa-eye"></i>
                                    </span>
                                </div>
                                <div class="form-text">
                                    Minimum 8 caractères avec majuscule, minuscule et chiffre
                                </div>
                                <div class="invalid-feedback">
                                    Le mot de passe doit contenir au moins 8 caractères.
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="confirm_password" class="form-label required">Confirmer le mot de passe</label>
                                <div class="position-relative">
                                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required
                                           placeholder="Confirmez le mot de passe">
                                    <span class="password-toggle" onclick="toggleConfirmPassword()">
                                        <i class="far fa-eye"></i>
                                    </span>
                                </div>
                                <div class="invalid-feedback">
                                    Les mots de passe ne correspondent pas.
                                </div>
                            </div>
                        </div>

                        <!-- Email (généré automatiquement) -->
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="email_preview" class="form-label">Email (généré automatiquement)</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="email_preview" readonly
                                           placeholder="L'email sera généré après enregistrement">
                                    <button class="btn btn-outline-secondary" type="button" onclick="generateEmailPreview()">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                </div>
                                <div class="form-text">
                                    Format: prenom_nom-id@akilashops.com
                                </div>
                                <input type="hidden" id="email" name="email">
                            </div>
                        </div>

                        <!-- Statut -->
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="statut" class="form-label">Statut du compte</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="statut" name="statut" checked>
                                    <label class="form-check-label" for="statut">
                                        <span id="statusLabel">Compte actif</span>
                                    </label>
                                </div>
                                <div class="form-text">
                                    Désactivez pour suspendre l'accès de cet utilisateur
                                </div>
                            </div>
                        </div>

                        <!-- Bouton pour générer un mot de passe aléatoire -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <button type="button" class="btn btn-outline-info w-100" onclick="generateRandomPassword()">
                                    <i class="fas fa-key me-2"></i>Générer un mot de passe sécurisé
                                </button>
                            </div>
                        </div>
                        
                        <div class="modal-footer">
                            <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                            <button type="submit" class="btn btn-primary" id="saveButton">
                                <i class="fas fa-save me-2"></i>Enregistrer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Confirmation Suppression -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">Confirmation de suppression</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir désactiver cet utilisateur ?</p>
                    <p class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i>L'utilisateur ne pourra plus se connecter au système.</p>
                    <p><strong id="userToDeleteName"></strong></p>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <form id="deleteForm" method="POST" action="traitement_utilisateur.php" style="display: inline;">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="utilisateur_id" id="deleteUserId">
                        <button type="submit" class="btn btn-danger">Désactiver l'utilisateur</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Prêt à partir ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Sélectionnez "Déconnexion" ci-dessous si vous êtes prêt à mettre fin à votre session en cours.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Annuler</button>
                    <a class="btn btn-primary" href="../auth/logout.php">Déconnexion</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../assets/js/sb-admin-2.min.js"></script>

    <!-- Page level plugins -->
    <script src="../assets/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Custom scripts -->
    <script>
        // Initialiser DataTable
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.11.5/i18n/fr-FR.json"
                },
                "order": [[3, "desc"]]
            });
        });

        // Fonction pour ouvrir le modal d'ajout
        function openAddUserModal() {
            resetForm();
            document.getElementById('modalTitle').textContent = 'Ajouter un Utilisateur';
            document.getElementById('passwordLabel').textContent = 'Mot de passe';
            document.getElementById('formAction').value = 'add';
            document.getElementById('saveButton').innerHTML = '<i class="fas fa-save me-2"></i>Enregistrer';
            
            // Générer un aperçu d'email
            generateEmailPreview();
            
            $('#userModal').modal('show');
        }

        // Fonction pour éditer un utilisateur
        function editUser(userId) {
            // Récupérer les données de l'utilisateur via AJAX
            fetch(`get_user.php?id=${userId}`)
                .then(response => response.json())
                .then(user => {
                    // Remplir le formulaire
                    document.getElementById('utilisateur_id').value = user.utilisateur_id;
                    document.getElementById('nom').value = user.nom;
                    document.getElementById('prenom').value = user.prenom;
                    document.getElementById('email_preview').value = user.email;
                    document.getElementById('email').value = user.email;
                    document.getElementById('statut').checked = user.statut == 1;
                    if (user.profil_photo) {
                        document.getElementById('profilePreview').src = user.profil_photo;
                    }
                    document.getElementById('statusLabel').textContent = user.statut == 1 ? 'Compte actif' : 'Compte inactif';
                    
                    // Changer les labels pour la modification
                    document.getElementById('modalTitle').textContent = 'Modifier l\'Utilisateur';
                    document.getElementById('passwordLabel').textContent = 'Nouveau mot de passe (optionnel)';
                    document.getElementById('mot_de_passe').required = false;
                    document.getElementById('confirm_password').required = false;
                    document.getElementById('formAction').value = 'edit';
                    document.getElementById('saveButton').innerHTML = '<i class="fas fa-save me-2"></i>Mettre à jour';
                    
                    // Ouvrir le modal
                    $('#userModal').modal('show');
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    showNotification('Erreur lors du chargement des données de l\'utilisateur', 'danger');
                });
        }

        // Fonction pour confirmer la suppression
        function confirmDelete(userId, userName) {
            document.getElementById('userToDeleteName').textContent = userName;
            document.getElementById('deleteUserId').value = userId;
            $('#deleteModal').modal('show');
        }

        // Fonction pour réinitialiser le formulaire
        function resetForm() {
            document.getElementById('userForm').reset();
            document.getElementById('utilisateur_id').value = '';
            document.getElementById('email_preview').value = '';
            document.getElementById('email').value = '';
            document.getElementById('profilePreview').src = 'https://ui-avatars.com/api/?name=Photo&background=cccccc&color=ffffff&size=120';
            document.getElementById('mot_de_passe').required = true;
            document.getElementById('confirm_password').required = true;
            document.getElementById('formAction').value = 'add';
            document.getElementById('statusLabel').textContent = 'Compte actif';
            document.getElementById('statut').checked = true;
            
            // Réinitialiser les validations
            document.querySelectorAll('.form-control').forEach(input => {
                input.classList.remove('is-invalid');
            });
        }

        // Fonction pour générer un aperçu d'email
        function generateEmailPreview() {
            const nom = document.getElementById('nom').value.trim().toLowerCase().replace(/\s+/g, '_');
            const prenom = document.getElementById('prenom').value.trim().toLowerCase().replace(/\s+/g, '_');
            
            if (nom && prenom) {
                const utilisateurId = document.getElementById('utilisateur_id').value || 'nouveau';
                const email = `${prenom}_${nom}-${utilisateurId}@akilashops.com`;
                document.getElementById('email_preview').value = email;
                document.getElementById('email').value = email;
            } else {
                document.getElementById('email_preview').value = '';
                document.getElementById('email').value = '';
            }
        }

        // Fonction pour générer un mot de passe aléatoire
        function generateRandomPassword() {
            const length = 12;
            const charset = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
            let password = "";
            
            // Assurer au moins un de chaque type
            password += "ABCDEFGHIJKLMNOPQRSTUVWXYZ"[Math.floor(Math.random() * 26)];
            password += "abcdefghijklmnopqrstuvwxyz"[Math.floor(Math.random() * 26)];
            password += "0123456789"[Math.floor(Math.random() * 10)];
            password += "!@#$%^&*"[Math.floor(Math.random() * 8)];
            
            // Remplir le reste
            for (let i = 4; i < length; i++) {
                password += charset[Math.floor(Math.random() * charset.length)];
            }
            
            // Mélanger le mot de passe
            password = password.split('').sort(() => Math.random() - 0.5).join('');
            
            // Mettre à jour les champs
            document.getElementById('mot_de_passe').value = password;
            document.getElementById('confirm_password').value = password;
            
            // Afficher les mots de passe pour faciliter la copie
            document.getElementById('mot_de_passe').type = 'text';
            document.getElementById('confirm_password').type = 'text';
            
            // Notification
            showNotification('Mot de passe généré avec succès !', 'success');
        }

        // Fonction pour afficher/masquer le mot de passe
        function togglePassword() {
            const passwordInput = document.getElementById('mot_de_passe');
            const toggleIcon = passwordInput.nextElementSibling.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Fonction pour afficher/masquer la confirmation du mot de passe
        function toggleConfirmPassword() {
            const passwordInput = document.getElementById('confirm_password');
            const toggleIcon = passwordInput.nextElementSibling.querySelector('i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Fonction pour prévisualiser la photo de profil
        document.getElementById('profil_photo').addEventListener('change', function(event) {
            const input = event.target;
            const preview = document.getElementById('profilePreview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                
                reader.readAsDataURL(input.files[0]);
            }
        });

        // Validation du formulaire côté client
        document.getElementById('userForm').addEventListener('submit', function(e) {
            const password = document.getElementById('mot_de_passe').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const action = document.getElementById('formAction').value;
            
            // Si c'est une modification et que le mot de passe n'est pas fourni, c'est OK
            if (action === 'edit' && !password && !confirmPassword) {
                return true;
            }
            
            // Validation du mot de passe
            if (password.length < 8) {
                e.preventDefault();
                document.getElementById('mot_de_passe').classList.add('is-invalid');
                showNotification('Le mot de passe doit contenir au moins 8 caractères', 'danger');
                return false;
            }
            
            // Validation de la confirmation
            if (password !== confirmPassword) {
                e.preventDefault();
                document.getElementById('confirm_password').classList.add('is-invalid');
                showNotification('Les mots de passe ne correspondent pas', 'danger');
                return false;
            }
            
            return true;
        });

        // Fonction pour afficher une notification
        function showNotification(message, type = 'info') {
            const alertClass = {
                'success': 'alert-success',
                'warning': 'alert-warning',
                'danger': 'alert-danger',
                'info': 'alert-info'
            }[type];
            
            const alertDiv = $(`
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                    ${message}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
            `);
            
            $('body').append(alertDiv);
            
            setTimeout(() => {
                alertDiv.alert('close');
            }, 5000);
        }

        // Gérer l'ouverture du modal d'ajout
        $(document).ready(function() {
            // Si le bouton "Ajouter Utilisateur" existe
            $('button[data-target="#addUserModal"]').click(function() {
                openAddUserModal();
            });
            
            // Génération d'email au changement de nom/prénom
            document.getElementById('nom').addEventListener('input', generateEmailPreview);
            document.getElementById('prenom').addEventListener('input', generateEmailPreview);
            
            // Changement de statut
            document.getElementById('statut').addEventListener('change', function() {
                document.getElementById('statusLabel').textContent = this.checked ? 'Compte actif' : 'Compte inactif';
            });
        });
    </script>

</body>
</html>