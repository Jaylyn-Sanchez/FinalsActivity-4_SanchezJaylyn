<form method="POST">

    Age: <input type="number" name="age" id="age" required> <br><br>

    Nationality: <input type="text" name="citizen" id="citizen" required> <br><br>

    <button type="submit" name="submit" id="submit">
        Check
    </button>

</form>

<?php
if (isset($_POST['submit'])) {

    $age = $_POST['age'];
    $citizen = $_POST['citizen'];

    if ($age >= 18) {

        if (strtolower($citizen) == "filipino") {
            echo "Eligible to Vote";
        } else {
            echo "Not Eligible";
        }

    } else {
        echo "Not Eligible";
    }
}
?>