<form method="POST">
    Input number 1:<input type="number" name="num1" id="num1" required> <br><br>

    Input number 2: <input type="number"S name="num2" id="num2" required > <br><br>

    Input number 3: <input type="number" name="num3" id="num3" required> <br><br>

    <button type="submit" name="submit" id="submit">
        Find Largest
    </button>
</form>

<?php
if (isset($_POST['submit'])) {

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $num3 = $_POST['num3'];

    if ($num1 >= $num2 && $num1 >= $num3) {
        echo "Largest Number: $num1";
    } elseif ($num2 >= $num1 && $num2 >= $num3) {
        echo "Largest Number: $num2";
    } else {
        echo "Largest Number: $num3";
    }
}
?>