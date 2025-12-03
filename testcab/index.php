<?php include "includes/header.php" ?>

<?php
$username = "Kurt";
$greetings = "Hello";
$product = [
    "GTX 1050",
    5,
    20,
    15,
];
$usualprice = $product[1] * $product[2];
$productprice = $product[1] * $product[3];
$saves = $usualprice - $productprice;
?>
<div class ="container">
    <h1><?=$greetings?></h1>
    <div class ="saving-circle">
        <p>You Saved: PHP:<?=$saves?></p>
    </div>
<p>
    Buy a total of <?=$product[1]?> <strong><?=$product[0]?></strong>
    and get a discount!
</p>
<p>
    Discounted Price: <strong>PHP:<?=$productprice?></strong>
    <br>
    Normal Price:<strong>PHP:<?=$usualprice?></strong>
</p>
</div>
<?php include "includes/footer.php" ?>
