<?php
require "../../Controller/DashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>StudyBuddy - Student Dashboard</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <div class="header">
            <img src="../Images/StudyBuddyLogo.png" alt="StudyBuddy logo" width="76" height="72">
            <h1>StudyBuddy</h1>
        </div>

        <div class="topnav">
            <a href="Dashboard.php">Dashboard</a>
            <a href="../../Controller/LogoutController.php">Log Out</a>
        </div>

        <div class="page">
            <h2>Student Dashboard</h2>
            <p>Welcome, <b><?php echo htmlspecialchars($User["name"]) ?></b></p>

            <table>
                <tr>
                    <th>Student ID</th>
                    <td><?php echo htmlspecialchars($User["student_id"]) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo htmlspecialchars($User["email"]) ?></td>
                </tr>
                <tr>
                    <th>Phone</th>
                    <td><?php echo htmlspecialchars($User["phone"]) ?></td>
                </tr>
                <tr>
                    <th>Program</th>
                    <td><?php echo htmlspecialchars($User["program"]) ?></td>
                </tr>
                <tr>
                    <th>Current Semester</th>
                    <td><?php echo htmlspecialchars($User["semester"]) ?></td>
                </tr>
                <tr>
                    <th>Attachment</th>
                    <td><?php echo $User["attachment_path"] ? "Uploaded" : "No file" ?></td>
                </tr>
            </table>
        </div>
    </body>
</html>
