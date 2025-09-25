<?php
echo "<h1>Liste des produits</h1>";

if (!empty($produits)) {
    echo "<a href='index.php?page=ajouterProduit' style='text-decoration:none; font-size: 30px; background-color: #92f992ff; border-radius:25px; padding:10px'>➕ </a>
    <br><br>
    <table border='1' cellpadding='5'>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Description</th>
                    <th>Prix</th>
                    <th>Update</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>";
    foreach ($produits as $produit) {
        echo "<tr>
                <td>{$produit['nom_produit']}</td>
                <td>{$produit['description']}</td>
                <td>{$produit['prix']}</td>
                <td><a href='index.php?page=updateProduct&id={$produit['id']}' style='text-decoration:none; font-size: 25px; background-color: #8b8efaff; border-radius:25px; padding:5px'>🖊️</a></td>
                <td><a href='index.php?page=supprimerProduct&id={$produit['id']}' style='text-decoration:none; font-size: 25px; background-color: #d65d47ff; border-radius:25px; padding:5px'>🗑️</a></td>
              </tr>";
    }
    echo "</tbody></table>";
} else {
    echo "<p>Aucun produit pour le moment.</p>";
}
