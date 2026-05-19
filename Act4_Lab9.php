<form method="POST">

    Input purchase amount: <input type="number" name="amount" id="amount" required>

    <button type="submit" name="submit" id="submit">
        Calculate
    </button>

</form>

<?php
if (isset($_POST['submit'])) {

    $amount = $_POST['amount'];

    if ($amount >= 1000) {
        $discount = $amount * 0.20;
    } elseif ($amount >= 500) {
        $discount = $amount * 0.10;
    } else {
        $discount = 0;
    }

    $total = $amount - $discount;

    echo "Discount: $discount <br>";
    echo "Total: $total";
}
?>