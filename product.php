<?php include "includes/header.php" ?>
<?php
$name = "Kurt";
$greeting = "Hello!";
$product = "GTX 1050";
$cost = 10;
$totals = [];
for ($i = 1; $i <= 15; $i++) {
    $subtotal = $cost * $i;
    $off = ($cost / 100) * ($i * 4);
    $totals[$i] = $subtotal - $off;
}
?>
<h1><?= $greeting ?></h1>
<h2>Product: <?= $product ?></h2>

<table>
    <tr>
        <th>Amount For Items</th>
        <th>Final Price</th>
    </tr>

    <?php foreach ($totals as $amount => $price): ?>
        <tr>
            <td>
                <?= $amount ?> pack<?= ($amount == 1);?>
            </td>
            <td>PHP<?= number_format($price, 2) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php include "includes/footer.php" ?>
