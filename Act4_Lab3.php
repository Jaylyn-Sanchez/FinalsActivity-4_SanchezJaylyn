<form method="POST">
    Input your Grade: <input type="number" name="grade" id="grade" required>
    <button type="submit" name="submit" id="submit">Check Grade</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $grade = $_POST['grade'];

    if ($grade >= 90 && $grade <= 100) {
        echo "Excellent";
    } elseif ($grade >= 80) {
        echo "Good";
    } elseif ($grade >= 70) {
        echo "Average";
    } else {
        echo "Failed";
    }
}
?>