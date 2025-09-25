<?php

$id = intval($_GET['id']);
$produitAModifier = null;

foreach ($produits as $p) {
    if ($p['id'] == $id) {

        $produitAModifier = $p;
        break;
    }
}

if ($produitAModifier) {
    echo '<h1>Supprimer le produit</h1>

<form method="post">
    <input type="hidden" name="id" value="' . $produitAModifier['id'] . '">
    Nom : <input type="text" name="nom" value="' . $produitAModifier['nom_produit'] . '" disabled="disabled" required><br>
    Description : <input type="text" name="description" value="' . $produitAModifier['description'] . '" disabled="disabled"><br>
    Prix : <input type="number" name="prix" value="' . $produitAModifier['prix'] . '" disabled="disabled" required><br>
    <button type="submit">Supprimer le produit</button>
</form>';
} else {
    echo "Problème : produit non trouvé.";
}
