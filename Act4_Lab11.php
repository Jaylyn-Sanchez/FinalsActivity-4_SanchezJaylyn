<form method="POST">

    Input number of day(1-7): <input type="number" name="day" id="day" min="1" max="7" required>

    <button type="submit" name="submit" id="submit">
        Show Day
    </button>

</form>

<?php
if (isset($_POST['submit'])) {

    $day = $_POST['day'];

    switch ($day) {

        case 1:
            echo "Monday";
            break;

        case 2:
            echo "Tuesday";
            break;

        case 3:
            echo "Wednesday";
            break;

        case 4:
            echo "Thursday";
            break;

        case 5:
            echo "Friday";
            break;

        case 6:
            echo "Saturday";
            break;

        case 7:
            echo "Sunday";
            break;

        default:
            echo "Invalid Input";
    }
}
?>