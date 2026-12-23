<?php
include "../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>StudyBuddy - Registration</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <img src="../Images/StudyBuddyLogo.png" alt="StudyBuddy logo" width="76" height="72">
        <h1>StudyBuddy Student Registration</h1>

        <!-- multipart/form-data is needed to send a file -->
        <form method="post" action="" enctype="multipart/form-data">
            <label for="Name">Name</label>
            <input type="text" id="Name" name="Name" value="<?php echo htmlspecialchars($Name) ?>">
            <span class="error"><?php echo $NameError ?></span>

            <label for="studentID">Student ID</label>
            <input type="text" id="studentID" name="studentID" placeholder="26-12345-3" value="<?php echo htmlspecialchars($StudentID) ?>" oninput="CheckUser()">
            <span id="userresponse" class="error"><?php echo $StudentIDError ?></span>

            <label for="Email">Email</label>
            <input type="email" id="Email" name="Email" value="<?php echo htmlspecialchars($Email) ?>">
            <span class="error"><?php echo $EmailError ?></span>

            <label for="Phone">Phone</label>
            <input type="tel" id="Phone" name="Phone" value="<?php echo htmlspecialchars($Phone) ?>">
            <span class="error"><?php echo $PhoneError ?></span>

            <label for="Program">Program</label>
            <select id="Program" name="Program">
                <option value="">Select a program</option>
                <option value="CSE" <?php if($Program == "CSE") echo "selected" ?>>Computer Science and Engineering</option>
                <option value="EEE" <?php if($Program == "EEE") echo "selected" ?>>Electrical and Electronic Engineering</option>
                <option value="BBA" <?php if($Program == "BBA") echo "selected" ?>>Business Administration</option>
            </select>
            <span class="error"><?php echo $ProgramError ?></span>

            <label for="Semester">Current Semester (1-12)</label>
            <input type="number" id="Semester" name="Semester" value="<?php echo htmlspecialchars($Semester) ?>">
            <span class="error"><?php echo $SemesterError ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" value="">
            <span class="error"><?php echo $PasswordError ?></span>

            <label for="ConfirmPassword">Confirm Password</label>
            <input type="password" id="ConfirmPassword" name="ConfirmPassword" value="">
            <span class="error"><?php echo $ConfirmPasswordError ?></span>

            <label for="attachment">Attachment (optional, PDF or image, max 5 MB)</label>
            <input type="file" id="attachment" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.gif,.webp">
            <span class="error"><?php echo $AttachmentError ?></span>

            <span class="error"><?php echo $RegistrationError ?></span>

            <input type="submit" id="submit" value="Register">
        </form>

        <p>If you have already registered <a href="Login.php">Log In</a></p>
        <script src="../JS/CheckUser.js"></script>
    </body>
</html>
