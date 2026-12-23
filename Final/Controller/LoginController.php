<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

function validateStudentID($StudentID)
{
    if($StudentID == "")
    {
        return "Student ID Is Required";
    }
    if(!preg_match("/^[0-9]{2}-[0-9]{5}-[1-3]$/", $StudentID))
    {
        return "Student ID Must be like 26-12345-3";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }
    if(strlen($Password) < 8)
    {
        return "Password Must be at least 8 characters";
    }
    return "";
}

$StudentID = "";
$Password = "";
$StudentIDError = "";
$PasswordError = "";

$Message = "";
$Remember = false;

// Fill the student ID from the cookie if Remember Me was checked last time.
if(isset($_COOKIE["remember_user"]))
{
    $StudentID = $_COOKIE["remember_user"];
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $StudentID = trim($_POST["studentID"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $StudentIDError = validateStudentID($StudentID);
    $PasswordError = validatePassword($Password);

    if($StudentIDError == "" && $PasswordError == "")
    {
        $db = new Database();
        $User = $db->loginUser($StudentID, $Password);

        if($User)
        {
            // New session id after login, so an old stolen id does not work.
            session_regenerate_id(true);
            $_SESSION["loged_in"] = true;
            $_SESSION["studentID"] = $StudentID;

            if($Remember)
            {
                // Keep the student ID for 3 days.
                setcookie("remember_user", $StudentID, time() + 86400 * 3, "/");
            }
            else
            {
                // A past time deletes the cookie.
                setcookie("remember_user", "", time() - 86400 * 3, "/");
            }

            // Login is okay, so open the dashboard.
            header("Location: Dashboard.php");
            exit();
        }
        else
        {
            $Message = "Wrong Student ID or Password";
        }
    }
}
?>
