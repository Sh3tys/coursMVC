<?php
function Bdd()
{
    $host = 'localhost';
    $db = 'mvc';
    $user = 'shetys';
    $pass = 'shetys123';

    $bdd = new  PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    return $bdd;
}
