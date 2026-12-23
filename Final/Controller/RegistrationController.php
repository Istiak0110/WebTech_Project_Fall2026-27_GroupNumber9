<?php
require_once __DIR__ . "/../Model/db.php";

function validateName($Name)
{
    if($Name == "")
    {
        return "Name Is Required";
    }
    if(!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name))
    {
        return "Name Must be 3-50 letters (Space and dot will be allowed)";
    }
    return "";
}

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

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email Is Required";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a Valid Email Address";
    }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Phone Is Required";
    }
    if(!preg_match('/^(?:\+?88)?01[3-9]\d{8}$/', $Phone))
    {
        return "Enter a Valid Phone Number";
    }
    return "";
}

function validateProgram($Program)
{
    if($Program == "")
    {
        return "Program Is Required";
    }
    if(!preg_match("/^(CSE|EEE|BBA)$/", $Program))
    {
        return "Select a Valid Program";
    }
    return "";
}

function validateSemester($Semester)
{
    if($Semester == "")
    {
        return "Semester Is Required";
    }
    if(!preg_match("/^([1-9]|1[0-2])$/", $Semester))
    {
        return "Semester Must be from 1 to 12";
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
    // Requires: 1 lowercase, 1 uppercase, 1 number, 1 special char
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Password needs an uppercase, a lowercase, a number and a special character";
    }
    return "";
}

function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
    {
        return "Confirm Password Is Required";
    }
    if($Password != $ConfirmPassword)
    {
        return "Passwords Do Not Match";
    }
    return "";
}

// The file is optional. &$extension sends the file type back to the caller.
function validateAttachment($file, &$extension)
{
    $extension = "";
    if($file === null || $file["error"] === UPLOAD_ERR_NO_FILE)
    {
        return "";
    }
    if($file["error"] !== UPLOAD_ERR_OK)
    {
        return "The attachment could not be uploaded";
    }
    if($file["size"] > 5 * 1024 * 1024)
    {
        return "The attachment must be no larger than 5 MB";
    }

    // Read the real type from the file itself, because a file name can be changed.
    $fileInfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $fileInfo->file($file["tmp_name"]);
    $allowedTypes = [
        "application/pdf" => "pdf",
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/gif" => "gif",
        "image/webp" => "webp"
    ];
    if(!isset($allowedTypes[$mimeType]))
    {
        return "Only PDF and image files (JPEG, PNG, GIF, WebP) are allowed";
    }

    $extension = $allowedTypes[$mimeType];
    return "";
}

// Add one activity to the JSON file.
function appendActivity($activity)
{
    $activityFile = __DIR__ . "/../storage/activity.json";
    $activities = json_decode(file_get_contents($activityFile), true);
    if(!is_array($activities))
    {
        return false;
    }
    $activities[] = $activity;
    $json = json_encode($activities, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    return file_put_contents($activityFile, $json, LOCK_EX) !== false;
}

$Name = "";
$StudentID = "";
$Email = "";
$Phone = "";
$Program = "";
$Semester = "";
$Password = "";
$ConfirmPassword = "";

$NameError = "";
$StudentIDError = "";
$EmailError = "";
$PhoneError = "";
$ProgramError = "";
$SemesterError = "";
$PasswordError = "";
$ConfirmPasswordError = "";
$AttachmentError = "";
$RegistrationError = "";

// AJAX request from CheckUser.js: answer only about the student ID, then stop.
if(isset($_POST["checkUser"]))
{
    $StudentID = trim($_POST["studentID"] ?? "");
    $StudentIDError = validateStudentID($StudentID);
    if($StudentIDError == "")
    {
        $db = new Database();
        if($db->userExist($StudentID, ""))
        {
            $StudentIDError = "Student ID Already Exist";
        }
    }
    echo $StudentIDError == "" ? "<span class='success'>Student ID Available</span>" : $StudentIDError;
    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["Name"] ?? "");
    $StudentID = trim($_POST["studentID"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Program = $_POST["Program"] ?? "";
    $Semester = trim($_POST["Semester"] ?? "");
    $Password = $_POST["password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";
    $attachment = $_FILES["attachment"] ?? null;
    $AttachmentExtension = "";

    $NameError = validateName($Name);
    $StudentIDError = validateStudentID($StudentID);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $ProgramError = validateProgram($Program);
    $SemesterError = validateSemester($Semester);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
    $AttachmentError = validateAttachment($attachment, $AttachmentExtension);

    if($NameError == "" && $StudentIDError == "" && $EmailError == "" && $PhoneError == "" && $ProgramError == ""
        && $SemesterError == "" && $PasswordError == "" && $ConfirmPasswordError == "" && $AttachmentError == "")
    {
        $db = new Database();
        if($db->userExist($StudentID, ""))
        {
            $StudentIDError = "Student ID Already Exist";
        }
        else if($db->userExist("", $Email))
        {
            $EmailError = "Email Already Exist";
        }
        else
        {
            // Save the file with a random name. Only its path goes to the database.
            $storedPath = null;
            if($AttachmentExtension != "")
            {
                $fileName = bin2hex(random_bytes(16)) . "." . $AttachmentExtension;
                if(move_uploaded_file($attachment["tmp_name"], __DIR__ . "/../storage/uploads/" . $fileName))
                {
                    $storedPath = "storage/uploads/" . $fileName;
                }
                else
                {
                    $AttachmentError = "Unable to save the attachment";
                }
            }

            if($AttachmentError == "")
            {
                if($db->createUser($Name, $StudentID, $Email, $Phone, $Program, $Semester, $Password, $storedPath))
                {
                    $activitySaved = appendActivity([
                        "event" => "user_registered",
                        "studentID" => $StudentID,
                        "attachment_path" => $storedPath,
                        "timestamp" => date(DATE_ATOM)
                    ]);

                    if($activitySaved)
                    {
                        header("Location: Login.php");
                        exit();
                    }
                    $RegistrationError = "Registration was saved, but its activity could not be recorded.";
                }
                else
                {
                    $RegistrationError = "Registration Failed";
                }
            }
        }
    }
}
?>
