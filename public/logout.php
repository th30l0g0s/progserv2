<?php
// Déconnexion (cours ProgServ2, chapitre 8)

// Démarre la session pour pouvoir la détruire
session_start();

// Détruit la session : la personne n'est plus connectée
session_destroy();

// Retour à l'accueil. La page suivante est une nouvelle requête, sans session :
// l'en-tête affiche donc de nouveau « Connexion » et « Inscription ».
header('Location: index.php');
exit();
