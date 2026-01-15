<?php
//tableau prix
$noms = ["Tomates", "Patate", "Poivron", "Aubergine"];
$prix = [45, 42, 3, 44];
// $i = 0;

//Trouver le plus petit prix et l'afficher dans la page Web

// $recherche = $prix[0];

// for ($i = 0; $i < count($prix); $i++) {
//     $element = $prix[$i];
//     // echo "$i, $element, $recherche <br>";

//     //SI element est plus petit que recherche
//     if ($element < $recherche) {
//         //// recherche <- element
//         $recherche = $element;
//     }
// }


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
    <h1>On coupe les prix en deux</h1>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prix</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($i = 0; $i < count($prix); $i++): ?>
                <tr>
                    <td><?= $noms[$i]; ?></td>
                    <td><?= $prix[$i]; ?>$</td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>



</body>

</html>