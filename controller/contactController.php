<?php


function getContactForm()
{
    include "./view/contact.php";
}

function getContactSuccess()
{
    include "./model/contactModel.php";
}

function contact()
{

    if (isset($_POST['nom'], $_POST['message'], $_POST['mail'])) {
        if (empty($_POST['nom']) || empty($_POST['message']) || empty($_POST['mail'])) {
            echo 'Tout les champs sont obligatoire';
            getContactForm();
        } else {
            $nom = $_POST['nom'];
            $message = $_POST['message'];
            $mail = $_POST['mail'];


            getContactSuccess();
            if (saveMessage($nom, $mail, $message)) {
                echo "Merci $nom, votre message est envoyé";
            } else {
                echo "Une erreur est survenue, veuillez réessayer plus tard";
                getContactForm();
            }
        }
    } else {
        getContactForm();
    }
}
