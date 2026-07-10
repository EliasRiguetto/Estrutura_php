<?php

require '../app/bootstrap.php';

use App\Database\Database;

$username = htmlspecialchars(trim($_POST['username']));
$password = $_POST['pw'];


$db = Database::getConnection();


$sql = "SELECT id, pw FROM user WHERE username = :username";

$stmt = $db->prepare($sql);

$stmt->execute([
    'username' => $username
]);


$user = $stmt->fetch(PDO::FETCH_ASSOC);


if ($user) {

    if (password_verify($password, $user['pw'])) {

        $_SESSION['user_id'] = $user['id'];

        header("Location: dashboard.php");
        exit;

    } else {

        header("Location: login.php?error=4");
        exit;

    }

} else {

    header("Location: login.php?error=5");
    exit;

}