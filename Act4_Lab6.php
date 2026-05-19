<form method="POST">
    Password: <input type="password" name="password" id="password" required>

    <button type="submit" name="submit" id="submit">
        Login
    </button>
</form>

<?php
if (isset($_POST['submit'])) {

    $password = $_POST['password'];

    if ($password == "admin123") {
        echo "Access Granted";
    } else {
        echo "Access Denied";
    }
}
?>