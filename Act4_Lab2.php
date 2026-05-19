<form method="POST">
    Number: <input type="number" name="number" id="number" required>
    <button type="submit" name="submit" id="submit">Check</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $number = $_POST['number'];

    if ($number >= 0) {
        echo "Positive number";
    } else {
        echo "Negative number";
    }
}
?>