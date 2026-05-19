<form method="POST">
    
     ------Menu System------ <br><br>
    Input number(1-3): <input type="number" name="menu" id="menu" required>

    <button type="submit" name="submit" id="submit">
        Select
    </button>

</form>

<?php
if (isset($_POST['submit'])) {

    $menu = $_POST['menu'];

    switch ($menu) {

        case 1:
            echo "Add";
            break;

        case 2:
            echo "Edit";
            break;

        case 3:
            echo "Delete";
            break;

        default:
            echo "Invalid Selection";
    }
}
?>