<?php
include './model/bdd.php';

function saveMessage($nom, $desc, $prix)
{
    $bdd = Bdd();
    $stmt = $bdd->prepare("INSERT INTO produit (nom_produit, description, prix) VALUES (?, ?, ?)");
    return $stmt->execute([$nom, $desc, $prix]);
}

function listProduit()
{
    $bdd = Bdd();
    $stmt = $bdd->query("SELECT * FROM produit ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function modifierProduit($id, $nom, $desc, $prix)
{
    $bdd = Bdd();
    $stmt = $bdd->prepare("UPDATE produit SET nom_produit = ?, description = ?, prix = ? WHERE id = ?");
    return $stmt->execute([$nom, $desc, $prix, $id]);
}

function supprimerProduit($id)
{
    $bdd = Bdd();
    $stmt = $bdd->prepare("DELETE FROM produit WHERE id = ?");
    return $stmt->execute([$id]);
}
