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
    echo '<h1>Modifier le produit</h1>

<form method="post">
    <input type="hidden" name="id" value="' . $produitAModifier['id'] . '">
    Nom : <input type="text" name="nom" value="' . $produitAModifier['nom_produit'] . '" required><br>
    Description : <input type="text" name="description" value="' . $produitAModifier['description'] . '"><br>
    Prix : <input type="number" name="prix" value="' . $produitAModifier['prix'] . '" required><br>
    <button type="submit">Modifier le produit</button>
</form>';
} else {
    echo "Problème : produit non trouvé.";
}
