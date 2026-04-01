<?php
require 'config/User.php';

$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = new User(
        $_POST['firstname'],
        $_POST['lastname'],
        $_POST['phone'],
        $_POST['address']
    );

    $result = $user->tampilkan();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Sederhana</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container">
    <h2>Form</h2>

    <form method="POST">
        <input type="text" name="firstname" placeholder="Firstname" required>
        <input type="text" name="lastname" placeholder="Lastname" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <textarea name="address" placeholder="Address" required></textarea>

        <button type="submit">Submit</button>
    </form>

    <?php if ($result != ""): ?>
        <div class="result">
            <?= $result ?>
            <br><br>
            <a href="">Reset</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>