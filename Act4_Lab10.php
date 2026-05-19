<form method="POST">

    Username: <input type="text" name="username" id="username" required> <br><br>

    Password: <input type="password" name="password" id="password" required> <br><br>

    <button type="submit" name="submit" id="submit">
        Login
    </button>

</form>

<?php
if (isset($_POST['submit'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == "adminlyn" && $password == "1234num") {
        echo "Login Successful";
    } else {
        echo "Invalid Username or Password";
    }
}
?>