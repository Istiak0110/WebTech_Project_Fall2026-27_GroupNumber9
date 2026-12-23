<?php
include "../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <title>StudyBuddy - Log In</title>
        <link rel="stylesheet" href="../Design/Design.css">
    </head>
    <body>
        <img src="../Images/StudyBuddyLogo.png" alt="StudyBuddy logo" width="76" height="72">
        <h1>StudyBuddy Log In</h1>

        <form method="post" action="">
            <label for="studentID">Student ID</label>
            <input type="text" id="studentID" name="studentID" value="<?php echo htmlspecialchars($StudentID) ?>">
            <span class="error"><?php echo $StudentIDError ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" value="">
            <span class="error"><?php echo $PasswordError ?></span>

            <p>
                <input type="checkbox" name="remember" id="remember"
                <?php if($Remember) echo "checked" ?>> Remember Me
            </p>

            <input type="submit" id="submit" value="Log In">
        </form>

        <p><?php echo $Message ?></p>
        <p>If you do not have an account <a href="Registration.php">Register</a></p>
    </body>
</html>
