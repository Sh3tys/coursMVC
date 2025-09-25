<?php
include './model/bdd.php';

function saveMessage($nom, $mail, $message)
{
    $bdd = Bdd();
    $stmt = $bdd->prepare("INSERT INTO contact (nom, email, message) VALUES (?, ?, ?)");
    return $stmt->execute([$nom, $mail, $message]);
}
