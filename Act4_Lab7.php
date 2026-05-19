<form method="POST">
    Year: <input type="number" name="year" id="year" required>

    <button type="submit" name="submit" id="submit">
        Check
    </button>
</form>

<?php
if (isset($_POST['submit'])) {

    $year = $_POST['year'];

    if (($year % 4 == 0 && $year % 100 != 0) || ($year % 400 == 0)) {
        echo "Leap Year";
    } else {
        echo "Not a Leap Year";
    }
}
?>