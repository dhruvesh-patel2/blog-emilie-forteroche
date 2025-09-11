<?php
// On génère un mot de passe hashé
$motDePasse = 'admin123';
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);

echo "Mot de passe : $motDePasse<br>";
echo "Hash : $hash<br>";
