<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

// Only a logged in student can see the dashboard.
if(!isset($_SESSION["loged_in"]))
{
    header("Location: Login.php");
    exit();
}

$db = new Database();
$User = $db->getUser($_SESSION["studentID"]);

// The account was deleted from the database, so log out.
if(!$User)
{
    header("Location: ../../Controller/LogoutController.php");
    exit();
}
?>
