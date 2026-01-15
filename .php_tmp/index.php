<?php
error_reporting(E_ALL);
ini_set("display_errors", 1);
$test = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <h1>La table des nombres pairs et impairs entre 1 et 100, inclusivement</h1>

    <table border="1">
        <tr>
            <th>Nombre</th>
            <th>Pair ou impair</th>
        </tr>

        <?php
        for ($i = 2; $i <= 10; $i++) {
            if ($i % 2 == 0) {
                $impairOuPair = "pair";
            } else {
                $impairOuPair = "impair";
            }

            echo "<tr>
            <td>$i</td>
            <td>$impairOuPair</td>
            </tr>";
        }

        ?>

    </table>
    <script>
        let test = 0;

        if (test > 10) {
            console.log("allo");
        }
    </script>
</body>

</html>