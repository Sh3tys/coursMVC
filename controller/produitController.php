<?php

include "./model/produitModel.php";

function getAddProductForm()
{
    include "./view/ajouterProduit.php";
}

function getModifyForm()
{
    $produits = listProduit();
    include './view/updateProduct.php';
}

function getDeleteForm()
{
    $produits = listProduit();
    include './view/deleteProduit.php';
}


function ajouterProduit()
{

    if (isset($_POST['nom'], $_POST['description'], $_POST['prix'])) {
        if (empty($_POST['nom']) || empty($_POST['description']) || empty($_POST['prix'])) {
            echo 'Tout les champs sont obligatoire';
            getAddProductForm();
        } else {
            $nom = $_POST['nom'];
            $desc = $_POST['description'];
            $prix = $_POST['prix'];

            if (saveMessage($nom, $desc, $prix)) {
                echo "Votre produit $nom ($desc,$prix) a été ajouté";
                getAddProductForm();
            } else {
                echo "Une erreur est survenue lors de l'ajout du produit, veuillez réessayer plus tard";
                getAddProductForm();
            }
        }
    } else {
        getAddProductForm();
    }
}

function listProduitController()
{
    $produits = listProduit();
    include './view/listProduit.php';
}

function updateProduit()
{
    if (isset($_POST['id'], $_POST['nom'], $_POST['description'], $_POST['prix'])) {
        if (empty($_POST['id']) || empty($_POST['nom']) || empty($_POST['description']) || empty($_POST['prix'])) {
            echo 'Tout les champs sont obligatoire';
            getModifyForm();
        } else {
            $id = $_POST['id'];
            $nom = $_POST['nom'];
            $desc = $_POST['description'];
            $prix = $_POST['prix'];

            if (modifierProduit($id, $nom, $desc, $prix)) {
                echo "Votre produit $nom ($desc,$prix) a été modifié <br>";
                header("Refresh:3; url=index.php?page=listProduit");
                echo "Redirection vers la liste des produits dans 3 secondes...";
                exit;
            } else {
                echo "Une erreur est survenue lors de l'ajout du produit, veuillez réessayer plus tard";
                getModifyForm();
            }
        }
    } else {
        getModifyForm();
    }
}

function deleteProduit()
{
    getDeleteForm();
    if (isset($_POST['id'])) {
        if (empty($_POST['id'])) {
            echo 'Un problème est survenu, veuillez réessayer plus tard ou contacter le support.';
        } else {
            $id = $_POST['id'];

            if (supprimerProduit($id)) {
                echo "Le produit a été supprimé <br>";
                header("Refresh:3; url=index.php?page=listProduit");
                echo "Redirection vers la liste des produits dans 3 secondes...";
                exit;
            } else {
                echo 'Un problème est survenu, veuillez réessayer plus tard ou contacter le support.';
            }
        }
    }
}
