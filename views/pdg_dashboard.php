<?php
// views/pdg_dashboard.php
require_once __DIR__ . '/../connexion/connexion.php';
require_once __DIR__ .'/../models/select/select-dash-pdg.php';


?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Système de gestion intégré Akila Shops">
    <meta name="author" content="">

    <title>Tableau de Bord - Akila Shops</title>

    <?php require_once('style.php') ?>  
</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="pdg_dashboard.html">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-store"></i>
                </div>
                <div class="sidebar-brand-text mx-3">Akila Shops</div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="pdg_dashboard.html">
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
                <a class="nav-link" href="../approvisionnements/liste.html">
                    <i class="fas fa-fw fa-truck-loading"></i>
                    <span>Approvisionnements</span>
                </a>
            </li>

            <!-- Nav Item - Fournisseurs -->
            <li class="nav-item">
                <a class="nav-link" href="../fournisseurs/liste.html">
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
                        <a class="collapse-item" href="../produits/liste.html">Liste des Produits</a>
                        <a class="collapse-item" href="../stocks/etat.html">État des Stocks</a>
                        <a class="collapse-item" href="../stocks/transfert.html">Transferts</a>
                        <a class="collapse-item" href="../stocks/inventaire.html">Inventaire</a>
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
                        <a class="collapse-item" href="../ventes/nouvelle.html">Nouvelle Vente</a>
                        <a class="collapse-item" href="../ventes/historique.html">Historique</a>
                        <a class="collapse-item" href="../ventes/credits.html">Crédits Clients</a>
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
                        <a class="collapse-item" href="../boutiques/liste.html">Boutiques</a>
                        <a class="collapse-item" href="../depots/liste.html">Dépôts</a>
                        <a class="collapse-item" href="../boutiques/performance.html">Performance</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Utilisateurs -->
            <li class="nav-item">
                <a class="nav-link" href="utilisateurs.php">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Utilisateurs</span>
                </a>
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
                        <a class="collapse-item" href="../rapports/ventes.html">Ventes</a>
                        <a class="collapse-item" href="../rapports/stocks.html">Stocks</a>
                        <a class="collapse-item" href="../rapports/financier.html">Financier</a>
                        <a class="collapse-item" href="../rapports/performance.html">Performance</a>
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
                        <a class="collapse-item" href="../paiements/clients.html">Paiements Clients</a>
                        <a class="collapse-item" href="../paiements/fournisseurs.html">Paiements Fournisseurs</a>
                        <a class="collapse-item" href="../paiements/credits.html">Crédits</a>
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
                                <a class="dropdown-item text-center small text-gray-500" href="../alerts/liste.html">Voir toutes les alertes</a>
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
                                <a class="dropdown-item text-center small text-gray-500" href="../tasks/liste.html">Voir toutes les tâches</a>
                            </div>
                        </li>

                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">Administrateur PDG</span>
                                <img class="img-profile rounded-circle" src="https://via.placeholder.com/40/4e73df/ffffff?text=PDG">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                                aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="../utilisateurs/profil.html">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Mon Profil
                                </a>
                                <a class="dropdown-item" href="../parametres/systeme.html">
                                    <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Paramètres
                                </a>
                                <a class="dropdown-item" href="../logs/activite.html">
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
                        <h1 class="h3 mb-0 text-gray-800">Tableau de Bord</h1>
                        <div>
                            <a href="../rapports/generer.html" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                                <i class="fas fa-download fa-sm text-white-50"></i> Générer Rapport
                            </a>
                            <button class="d-none d-sm-inline-block btn btn-sm btn-info shadow-sm ml-2" id="refreshDashboard">
                                <i class="fas fa-sync-alt fa-sm text-white-50"></i> Actualiser
                            </button>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Chiffre d'affaires (Mensuel) -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-primary shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                                CA Mensuel</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">8 450 000 FCFA</div>
                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                <span class="text-success mr-2"><i class="fas fa-arrow-up"></i> 12.5%</span>
                                                <span>vs mois dernier</span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Ventes (Aujourd'hui) -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-success shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                Ventes Aujourd'hui</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">285 500 FCFA</div>
                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                <span class="text-primary mr-2">18 transactions</span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Stocks Bas -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-warning shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                                Stocks Bas</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">7 produits</div>
                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                <span class="text-warning mr-2"><i class="fas fa-exclamation-triangle"></i> Réapprovisionnement urgent</span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-box fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Crédits Clients -->
                        <div class="col-xl-3 col-md-6 mb-4">
                            <div class="card border-left-danger shadow h-100 py-2">
                                <div class="card-body">
                                    <div class="row no-gutters align-items-center">
                                        <div class="col mr-2">
                                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                                Crédits Clients</div>
                                            <div class="h5 mb-0 font-weight-bold text-gray-800">650 000 FCFA</div>
                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                <span class="text-danger mr-2">3 clients</span>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <i class="fas fa-hand-holding-usd fa-2x text-gray-300"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Graphique des ventes -->
                        <div class="col-xl-8 col-lg-7">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Évolution des Ventes (30 derniers jours)</h6>
                                    <div class="dropdown no-arrow">
                                        <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                                            aria-labelledby="dropdownMenuLink">
                                            <div class="dropdown-header">Options:</div>
                                            <a class="dropdown-item" href="#" onclick="changeChartType('line')">Ligne</a>
                                            <a class="dropdown-item" href="#" onclick="changeChartType('bar')">Barres</a>
                                            <div class="dropdown-divider"></div>
                                            <a class="dropdown-item" href="../rapports/ventes_detaille.html">Voir détail</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="chart-area">
                                        <canvas id="salesChart"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Produits les plus vendus -->
                        <div class="col-xl-4 col-lg-5">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-primary">Top 5 des Produits</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <thead>
                                                <tr>
                                                    <th>Produit</th>
                                                    <th>Quantité</th>
                                                    <th>CA</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>Riz Super 50kg</td>
                                                    <td>42</td>
                                                    <td>1 260 000 F</td>
                                                </tr>
                                                <tr>
                                                    <td>Huile Mami 5L</td>
                                                    <td>38</td>
                                                    <td>456 000 F</td>
                                                </tr>
                                                <tr>
                                                    <td>Sucre Cristal 25kg</td>
                                                    <td>25</td>
                                                    <td>375 000 F</td>
                                                </tr>
                                                <tr>
                                                    <td>Farine Fleur 50kg</td>
                                                    <td>22</td>
                                                    <td>330 000 F</td>
                                                </tr>
                                                <tr>
                                                    <td>Spaghetti 1kg</td>
                                                    <td>18</td>
                                                    <td>90 000 F</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Alertes importantes -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-warning">Alertes importantes</h6>
                                </div>
                                <div class="card-body">
                                    <div class="alert-list">
                                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            Rupture de stock : Riz Super 50kg
                                        </div>
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="fas fa-hand-holding-usd"></i>
                                            Crédit échu : Client Diallo (150.000 FCFA)
                                        </div>
                                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                                            <i class="fas fa-truck"></i>
                                            Livraison prévue demain 10h
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Content Row -->
                    <div class="row">

                        <!-- Dernières ventes -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Dernières Ventes</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Client</th>
                                                    <th>Montant</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>08/12/2024 14:30</td>
                                                    <td>Bakary Koné</td>
                                                    <td>45 000 F</td>
                                                    <td><span class="badge badge-success">Payé</span></td>
                                                </tr>
                                                <tr>
                                                    <td>08/12/2024 11:15</td>
                                                    <td>SARL Tropicana</td>
                                                    <td>120 000 F</td>
                                                    <td><span class="badge badge-warning">Crédit</span></td>
                                                </tr>
                                                <tr>
                                                    <td>07/12/2024 16:45</td>
                                                    <td>Fatoumata Diarra</td>
                                                    <td>28 500 F</td>
                                                    <td><span class="badge badge-success">Payé</span></td>
                                                </tr>
                                                <tr>
                                                    <td>07/12/2024 10:20</td>
                                                    <td>Restaurant Le Sahel</td>
                                                    <td>65 000 F</td>
                                                    <td><span class="badge badge-success">Payé</span></td>
                                                </tr>
                                                <tr>
                                                    <td>06/12/2024 15:10</td>
                                                    <td>Moussa Camara</td>
                                                    <td>32 000 F</td>
                                                    <td><span class="badge badge-warning">Crédit</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="../ventes/historique.html" class="btn btn-link btn-sm float-right">Voir toutes les ventes</a>
                                </div>
                            </div>
                        </div>

                        <!-- Approvisionnements récents -->
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Approvisionnements Récents</h6>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-sm" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Fournisseur</th>
                                                    <th>Montant</th>
                                                    <th>Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>05/12/2024</td>
                                                    <td>Société Riz Mali</td>
                                                    <td>850 000 F</td>
                                                    <td><span class="badge badge-danger">Crédit</span></td>
                                                </tr>
                                                <tr>
                                                    <td>02/12/2024</td>
                                                    <td>Huilerie Moderne</td>
                                                    <td>320 000 F</td>
                                                    <td><span class="badge badge-success">Payé</span></td>
                                                </tr>
                                                <tr>
                                                    <td>28/11/2024</td>
                                                    <td>Sucre Distri</td>
                                                    <td>450 000 F</td>
                                                    <td><span class="badge badge-success">Payé</span></td>
                                                </tr>
                                                <tr>
                                                    <td>25/11/2024</td>
                                                    <td>Minoterie Bamako</td>
                                                    <td>280 000 F</td>
                                                    <td><span class="badge badge-success">Payé</span></td>
                                                </tr>
                                                <tr>
                                                    <td>20/11/2024</td>
                                                    <td>Pâtes Malienne</td>
                                                    <td>150 000 F</td>
                                                    <td><span class="badge badge-success">Payé</span></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <a href="../approvisionnements/liste.html" class="btn btn-link btn-sm float-right">Voir tous les approvisionnements</a>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Performance des boutiques -->
                    <div class="row">
                        <div class="col-lg-12 mb-4">
                            <div class="card shadow mb-4">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Performance des Boutiques</h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-lg-3 col-md-6 mb-4">
                                            <div class="card border-left-info shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                                Boutique Centre</div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">3 850 000 F</div>
                                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                                <span>125 ventes</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-store fa-2x text-gray-300"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 mb-4">
                                            <div class="card border-left-info shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                                Boutique Nord</div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">2 450 000 F</div>
                                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                                <span>85 ventes</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-store fa-2x text-gray-300"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 mb-4">
                                            <div class="card border-left-info shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                                Boutique Sud</div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">1 750 000 F</div>
                                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                                <span>62 ventes</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-store fa-2x text-gray-300"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-6 mb-4">
                                            <div class="card border-left-info shadow h-100 py-2">
                                                <div class="card-body">
                                                    <div class="row no-gutters align-items-center">
                                                        <div class="col mr-2">
                                                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                                                Dépôt Principal</div>
                                                            <div class="h5 mb-0 font-weight-bold text-gray-800">-</div>
                                                            <div class="mt-2 mb-0 text-muted text-xs">
                                                                <span>Stockage</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-auto">
                                                            <i class="fas fa-warehouse fa-2x text-gray-300"></i>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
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
                        <span>Copyright &copy; Akila Shops 2024</span>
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
                    <a class="btn btn-primary" href="../auth/login.html">Déconnexion</a>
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
    <script src="../assets/vendor/chart.js/Chart.min.js"></script>
    <!-- Bootstrap core JavaScript-->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

    <!-- SB Admin 2 JavaScript-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/startbootstrap-sb-admin-2/4.1.4/js/sb-admin-2.min.js"></script>

    <!-- Custom scripts -->
    <script>
        // Données pour le graphique des ventes
        const salesData = {
            labels: ['01/11', '05/11', '10/11', '15/11', '20/11', '25/11', '30/11', '05/12', '08/12'],
            data: [185000, 210000, 195000, 230000, 245000, 280000, 265000, 250000, 285500]
        };

        // Initialisation du graphique
        let salesChart;

        function initChart() {
            const ctx = document.getElementById('salesChart').getContext('2d');
            salesChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: salesData.labels,
                    datasets: [{
                        label: "Ventes (FCFA)",
                        lineTension: 0.3,
                        backgroundColor: "rgba(78, 115, 223, 0.05)",
                        borderColor: "rgba(78, 115, 223, 1)",
                        pointRadius: 3,
                        pointBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointBorderColor: "rgba(78, 115, 223, 1)",
                        pointHoverRadius: 5,
                        pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
                        pointHoverBorderColor: "rgba(78, 115, 223, 1)",
                        pointHitRadius: 10,
                        pointBorderWidth: 2,
                        data: salesData.data,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    layout: {
                        padding: {
                            left: 10,
                            right: 25,
                            top: 25,
                            bottom: 0
                        }
                    },
                    scales: {
                        xAxes: [{
                            gridLines: {
                                display: false,
                                drawBorder: false
                            },
                            ticks: {
                                maxTicksLimit: 7
                            }
                        }],
                        yAxes: [{
                            ticks: {
                                maxTicksLimit: 5,
                                padding: 10,
                                callback: function(value, index, values) {
                                    return value.toLocaleString() + ' F';
                                }
                            },
                            gridLines: {
                                color: "rgb(234, 236, 244)",
                                zeroLineColor: "rgb(234, 236, 244)",
                                drawBorder: false,
                                borderDash: [2],
                                zeroLineBorderDash: [2]
                            }
                        }],
                    },
                    legend: {
                        display: false
                    },
                    tooltips: {
                        backgroundColor: "rgb(255,255,255)",
                        bodyFontColor: "#858796",
                        titleMarginBottom: 10,
                        titleFontColor: '#6e707e',
                        titleFontSize: 14,
                        borderColor: '#dddfeb',
                        borderWidth: 1,
                        xPadding: 15,
                        yPadding: 15,
                        displayColors: false,
                        intersect: false,
                        mode: 'index',
                        caretPadding: 10,
                        callbacks: {
                            label: function(tooltipItem) {
                                return 'Ventes: ' + tooltipItem.yLabel.toLocaleString() + ' FCFA';
                            }
                        }
                    }
                }
            });
        }

        // Fonction pour changer le type de graphique
        function changeChartType(type) {
            if (salesChart) {
                salesChart.destroy();
            }
            const ctx = document.getElementById('salesChart').getContext('2d');
            salesChart = new Chart(ctx, {
                type: type,
                data: {
                    labels: salesData.labels,
                    datasets: [{
                        label: "Ventes (FCFA)",
                        backgroundColor: type === 'bar' ? "rgba(78, 115, 223, 0.8)" : "rgba(78, 115, 223, 0.05)",
                        borderColor: "rgba(78, 115, 223, 1)",
                        data: salesData.data,
                    }],
                },
                options: {
                    maintainAspectRatio: false,
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                callback: function(value) {
                                    return value.toLocaleString() + ' F';
                                }
                            }
                        }]
                    },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem) {
                                return 'Ventes: ' + tooltipItem.yLabel.toLocaleString() + ' FCFA';
                            }
                        }
                    }
                }
            });
        }

        // Rafraîchir le dashboard
        document.getElementById('refreshDashboard').addEventListener('click', function() {
            this.querySelector('i').classList.add('fa-spin');
            setTimeout(() => {
                this.querySelector('i').classList.remove('fa-spin');
                // Simuler le rafraîchissement des données
                const randomIncrement = Math.floor(Math.random() * 10000);
                document.querySelector('.card.border-left-success .h5').textContent =
                    (285500 + randomIncrement).toLocaleString() + ' FCFA';

                // Mettre à jour le compteur de transactions
                const transactions = document.querySelector('.card.border-left-success .text-primary');
                const currentCount = parseInt(transactions.textContent);
                transactions.textContent = (currentCount + 1) + ' transactions';

                showNotification('Données mises à jour avec succès', 'success');
            }, 1000);
        });

        // Fonction pour afficher les notifications
        function showNotification(message, type = 'info') {
            const alertClass = {
                'success': 'alert-success',
                'warning': 'alert-warning',
                'danger': 'alert-danger',
                'info': 'alert-info'
            } [type];

            const notification = document.createElement('div');
            notification.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
            notification.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
        `;
            notification.innerHTML = `
            ${message}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 5000);
        }

        // Simulation de données en temps réel
        function simulateRealTimeUpdates() {
            setInterval(() => {
                // Mettre à jour aléatoirement les ventes du jour
                const randomSale = Math.floor(Math.random() * 5000);
                const currentSales = parseInt(document.querySelector('.card.border-left-success .h5').textContent.replace(/\D/g, ''));
                const newSales = currentSales + randomSale;

                document.querySelector('.card.border-left-success .h5').textContent =
                    newSales.toLocaleString() + ' FCFA';

                // Mettre à jour le compteur de transactions
                const transactions = document.querySelector('.card.border-left-success .text-primary');
                const currentCount = parseInt(transactions.textContent);
                transactions.textContent = (currentCount + 1) + ' transactions';
            }, 30000); // Toutes les 30 secondes
        }

        // Initialiser lorsque la page est chargée
        document.addEventListener('DOMContentLoaded', function() {
            initChart();
            simulateRealTimeUpdates();

            // Gérer les fermetures d'alertes
            document.querySelectorAll('.alert .close').forEach(button => {
                button.addEventListener('click', function() {
                    this.closest('.alert').remove();
                });
            });

            // Auto-refresh toutes les 5 minutes
            setInterval(() => {
                document.getElementById('refreshDashboard').click();
            }, 300000); // 5 minutes
        });
    </script>

</body>

</html>