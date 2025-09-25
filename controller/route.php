<?php

$page = (isset($_GET['page'])) ? $_GET['page'] : 'acceuil';

switch ($page) {
    case 'acceuil':
        include "./view/acceuil.php";
        break;

    case 'contact':
        include "./controller/contactController.php";
        contact();
        break;

    case 'ajouterProduit':
        include "./controller/produitController.php";
        ajouterProduit();
        break;

    case 'listProduit':
        include "./controller/produitController.php";
        listProduitController();
        break;

    case 'updateProduct':
        include "./controller/produitController.php";
        updateProduit();
        break;

    case 'supprimerProduct':
        include "./controller/produitController.php";
        deleteProduit();
        break;

    default:
        echo "<h1>404 not found</h1>";
        break;
}
