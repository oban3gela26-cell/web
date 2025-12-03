<?php
$username = "OBANE, GELA MAE P."; 
$greeting = "Hello";
$offer = [
	'item' => "Cafe",
	'quantity' => 3,
	'normal' => 10,
    'discount' => 20,
];

$usual_price = $offer['quantity'] * $offer['normal'];
$offer_price = $offer['quantity'] * $offer['discount'];
$saving = $usual_ptice - $offer_price;

?> 

<!DOCTYPE html>
<html lang= "en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device=width, initial-scale=1.0">
	<link rel = "stylesheet" href = "css/styles.css">	
    <title>Cafe Mayon</title>
</head>
<body>
    <?php include "inludes/header.php"; ?>
	<h1>Cafe Mayon</h1>
	<h2><?php echo $greeting, $username?></h2>
	<p>Special offer...: <?offer['quantity']?> packs of <?= offer['item']?> for <?= $offer_price ?></p>
    <p>(usual <?= $usual_price?>)</p>
</body>
<?php include "inludes/footer.php" ?>
</html>