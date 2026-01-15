<?php

//Tableau
$tab = ["Patate", "Carotte", "Tomate", "Tomate", "Tomate", "Tomate", "Tomate", "Tomate", "Tomate", "Navet", "Champignon",];
//          0          1         2         3         4
//Récupérer et afficher le premier élément

//// **Accéder à un élément
// echo $tab[0];
// echo $tab[1];
// echo $tab[2];

// echo $tab[count($tab) - 1];//Retrouve le dernier élément d'un tableau

// $longeurTab = count($tab);
// echo "La longueur est $longeurTab";

//Parcourir un tableau
// for ($i = 0; $i < count($tab); $i++) {
//     $legume = $tab[$i];
//     echo $legume . "<br>";
// }

// foreach ($tab as $legume) {
//     echo $legume . "<br>";
// }


// **Trouver un élément random
// $indexLegumeAleatoire = random_int(0, count($tab) - 1);
// $legumeAleatoire = $tab[$indexLegumeAleatoire];
// echo $legumeAleatoire;

//Générer du HTML à partir d'un tableau

// Manipulation des tableaux
//// Ajouter à la fin 
// $nouveauTotal = array_push($tab, "Radis", "Aubergine", );

//// Supprimer à la fin 
// $dernierElement = array_pop($tab);

//// Supprimer à une position spécifique
// $suppression = array_splice($tab, 2, 1);

// for ($i = 0; $i < count($tab); $i++) {
//     $legume = $tab[$i];
//     if ($legume == "Tomate") {
//         array_splice($tab, $i, 1);
//         $i--;
//     }
// }

// foreach ($tab as $legume) {
//     echo $legume . "<br>";
// }



//Trouver le min/max
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <ul>
        <?php foreach ($tab as $legume): ?>
            <li> <?= $legume; ?> </li>
        <?php endforeach; ?>
    </ul>
</body>

</html>