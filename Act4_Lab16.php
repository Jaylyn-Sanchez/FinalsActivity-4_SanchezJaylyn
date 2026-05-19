<form method="POST">

    Input color: <input type="text" name="color" id="color" placeholder= "red, orange, green" required>

    <button type="submit" name="submit" id="submit">
        Check
    </button>

</form>

<?php
if (isset($_POST['submit'])) {

    $color = strtolower($_POST['color']);

    switch ($color) {

        case "red":
            echo "Stop";
            break;

        case "orange":
            echo "Ready";
            break;

        case "green":
            echo "Go";
            break;

        default:
            echo "Invalid Color";
    }
}
?>