<form method="POST">
    Input a number: <input type="number" name="number" id="number" required>
    <button type="submit" name="submit" id="submit">Check</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $number = $_POST['number'];

    if ($number % 2 == 0) {
        echo "Even Number";
    } else {
        echo "Odd Number";
    }
}
?>