
<?php
include "../../Controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PHP Form Validation</title>

    <link rel="stylesheet" href="../Design/Design.css">
</head>

<body>

    <div class="container">

        <h1>Registration Form</h1>

        <p class="subtitle">
            Create your account by filling in the details below.
        </p>

        <p class="required">* All fields are required</p>

        <form method="post" action="" novalidate>

            <label for="Name">Full Name *</label>

            <input type="text" id="Name" name="Name"
                placeholder="Enter your full name"
                value="<?php echo htmlspecialchars($Name); ?>">

            <span class="error">
                <?php echo $NameError; ?>
            </span>


            <label for="Phone">Phone Number *</label>

            <input type="tel" id="Phone" name="Phone"
                placeholder="01XXXXXXXXX"
                value="<?php echo htmlspecialchars($Phone); ?>">

            <span class="error">
                <?php echo $PhoneError; ?>
            </span>


            <label for="Email">Email Address *</label>

            <input type="email" id="Email" name="Email"
                placeholder="example@email.com"
                value="<?php echo htmlspecialchars($Email); ?>">

            <span class="error">
                <?php echo $EmailError; ?>
            </span>


            <label for="username">Username *</label>

            <input type="text" id="username" name="username"
                placeholder="Choose a username"
                value="<?php echo htmlspecialchars($UserName); ?>">

            <span class="error">
                <?php echo $UserNameError; ?>
            </span>


            <label for="password">Password *</label>

            <input type="password" id="password" name="password"
                placeholder="Enter your password">

            <span class="helper">
                Minimum 8 characters with uppercase, lowercase,
                number and special character.
            </span>

            <span class="error">
                <?php echo $PasswordError; ?>
            </span>


            <label for="repassword">Re-enter Password *</label>

            <input type="password" id="repassword" name="repassword"
                placeholder="Confirm your password">

            <span class="error">
                <?php echo $RePasswordError; ?>
            </span>


            <input type="submit" id="submit" value="Register">


            <?php if ($Success != "") { ?>

                <p class="success">
                    <?php echo $Success; ?>
                </p>

            <?php } ?>

        </form>

    </div>

</body>

</html>
