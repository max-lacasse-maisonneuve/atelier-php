<?php
$produits = [
    [
        "prenom" => "Maxime",
        "nom" => "Lacasse",
        "age" => "41",
        "ville" => "Montreal",
        "srcImage" => "mlg.png"
    ],
    [
        "prenom" => "Mathieu",
        "nom" => "Lacasse2",
        "age" => "41",
        "ville" => "Montreal"
    ],
    [
        "prenom" => "Maxime",
        "nom" => "Germain",
        "age" => "41",
        "ville" => "Montreal"
    ]

];

array_push($produits, [
    "prenom" => "Maxime4",
    "nom" => "Germain",
    "age" => "41",
    "ville" => "Montreal"
]);

$dernier = array_pop($produits);
array_splice($produits, 1, 0, [
    [
        "prenom" => "Nouveau produit",
        "nom" => "Germain",
        "age" => "41",
        "ville" => "Montreal"
    ]
]);
// echo "<pre>";
// var_dump(value: $produits);
// echo "</pre>";
// die();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!--Short code-->
    <?php foreach ($produits as $p): ?>
        <!--Destructuring-->
        <?php
        ["prenom" => $prenom] = $p;
        ?>

        <?php //if ($p["prenom"] == "Maxime"): ?>
        <tr>
            <?= $p["prenom"]; ?>
            <?= $p["nom"]; ?>
        </tr>
        <?php //endif; ?>
    <?php endforeach; ?>

</body>

</html>