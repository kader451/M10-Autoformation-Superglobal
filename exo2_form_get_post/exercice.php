<form method = "post">
Nom : <input type="nom" name= "nom">
Email : <input type= "email" name="email">

    <button type="submit">Envoyer</button>


</form>

<?php
if(!empty($_POST['email']) && !empty($_POST['nom'])){
    echo "Ton nom est " . ($_POST['nom']) .  " et Ton email est: " . htmlspecialchars($_POST['email']) ;
}

?>
 <br>

<form method = "get">
Nom : <input type="nom" name= "nom">
Email : <input type= "email" name="email">

    <button type="submit">Envoyer</button>


</form>

<?php
if(!empty($_GET['email']) && !empty($_GET['nom'])){
    echo "Ton nom est " . ($_GET['nom']) .  " et Ton email est: " . htmlspecialchars($_GET['email']) ;
}

?>


<!-- Quand j'utilise le GET, l'URL change et ce que je met dans les inputs se voient dans l'URL contrairement au POST mais le resulat ets le meme. -->