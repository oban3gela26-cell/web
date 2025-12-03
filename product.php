<?php 

$name = "Gela Mae";
$greeting = "Hello";

if ($name) {
    $greeting .= " , ". $name;

}

$product = "Cafe";
$cost = 10;
$total = [];

for ($i = 1; $i <=10; $i++){
    $subtotal = $cost * $i;

    $discount = ($cost / 100) * (4 * $i);

    $total  [$i] = $subtotal - $discount;

}
?>

<!DOCTYPE html>
<html lang= "en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device=width, initial-scale=1.0">
    <title>Cafe Mayon</title>
</head>
<body>
    <?php require "includes/header.php"; ?>

    <h1><?= $greeting ?></h1>
    <h2>Our Product: <?= $product?></h2>
    <table>
        <tr>
            <th>Packs</th>
            <th>Price</th>
        </tr>
    </table>

<?php
foreach ($total as $quantity => $price){
    echo "<tr>";

    echo  "<td>" . $quantity. " " .($quantity > 1 ? "packs" :
    "packs") . "</td>";

    echo "<td>" . number_format($price, 2)  . "</td>";

    echo "</tr>";
      }
?>
</table>
</body>
<?php include "includes/footer.php" ?>
</html>