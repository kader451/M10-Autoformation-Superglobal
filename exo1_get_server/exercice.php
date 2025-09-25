<?php
echo "Ville : " . htmlspecialchars($_GET['ville']) . "<br>";
echo "Pays : " . htmlspecialchars($_GET['pays']) . "<br>";

echo "Méthode : " . $_SERVER['REQUEST_METHOD'] . "<br>";
echo "Script : " . $_SERVER['PHP_SELF'] . "<br>";
?>
