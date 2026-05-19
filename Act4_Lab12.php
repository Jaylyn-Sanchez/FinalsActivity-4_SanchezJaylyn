<form method="POST">

    Input letter grade(A, B, C, D, F): <input type="text" name="grade" id="grade" required>

    <button type="submit" name="submit" id="submit">
        Check
    </button>

</form>

<?php
if (isset($_POST['submit'])) {

    $grade = strtoupper($_POST['grade']);

    switch ($grade) {

        case "A":
            echo "Excellent";
            break;

        case "B":
            echo "Good";
            break;

        case "C":
            echo "Average";
            break;

        case "D":
            echo "Poor";
            break;

        case "F":
            echo "Failed";
            break;

        default:
            echo "Invalid Grade";
    }
}
?>