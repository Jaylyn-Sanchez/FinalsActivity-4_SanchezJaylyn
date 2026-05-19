<form method="POST">

    Input number: <input type="number" name="num1" id="num1" required> <br><br>

    Input another number: <input type="number" name="num2" id="num2" required> <br><br>

    Input Operator: <input type="text" name="operator" id="operator"
    placeholder="+ - * /" required> <br><br>

    <button type="submit" name="submit" id="submit">
        Calculate
    </button>

</form>

<?php
if (isset($_POST['submit'])) {

    $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
    $operator = $_POST['operator'];

    switch ($operator) {

        case "+":
            echo $num1 + $num2;
            break;

        case "-":
            echo $num1 - $num2;
            break;

        case "*":
            echo $num1 * $num2;
            break;

        case "/":

            if ($num2 != 0) {
                echo $num1 / $num2;
            } else {
                echo "Cannot divide by zero";
            }

            break;

        default:
            echo "Invalid Operator";
    }
}
?>