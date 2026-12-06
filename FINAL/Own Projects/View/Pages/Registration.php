<?php
include "../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration</title>
</head>
<body>
    <h1>PHP form validation</h1>

    <form method="post" action="">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($Name, ENT_QUOTES, 'UTF-8'); ?>">
        <span class="error">
            <?php echo htmlspecialchars($NameError, ENT_QUOTES, 'UTF-8'); ?>
        </span>
        <br><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($Email, ENT_QUOTES, 'UTF-8'); ?>">
        <span class="error">
            <?php echo htmlspecialchars($EmailError, ENT_QUOTES, 'UTF-8'); ?>
        </span>
        <br><br>

        <label for="website">Website:</label>
        <input type="url" id="website" name="website" value="<?php echo htmlspecialchars($Website, ENT_QUOTES, 'UTF-8'); ?>">
        <span class="error">
            <?php echo htmlspecialchars($WebsiteError, ENT_QUOTES, 'UTF-8'); ?>
        </span>
        <br><br>

        <label for="comment">Comment:</label>
        <textarea id="comment" name="comment" rows="3" cols="40"><?php echo htmlspecialchars($Comment, ENT_QUOTES, 'UTF-8'); ?></textarea>
        <span class="error">
            <?php echo htmlspecialchars($CommentError, ENT_QUOTES, 'UTF-8'); ?>
        </span>
        <br><br>

        <label for="gender">Gender:</label>
        <input type="radio" id="male" name="Gender" value="male" <?php if ($Gender == "male") echo "checked"; ?>> Male
        <input type="radio" id="female" name="Gender" value="female" <?php if ($Gender == "female") echo "checked"; ?>> Female
        <input type="radio" id="other" name="Gender" value="other" <?php if ($Gender == "other") echo "checked"; ?>> Other
        <span class="error">
            <?php echo htmlspecialchars($GenderError, ENT_QUOTES, 'UTF-8'); ?>
        </span>
        <br><br>

        <input type="submit" id="submit" value="Submit">
    </form>
</body>
</html>