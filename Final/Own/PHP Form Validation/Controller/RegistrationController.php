
<?php

function validateName($Name)
{
    if ($Name == "")
    {
        return "Name is required";
    }

    if (!preg_match("/^[a-zA-Z. ]{3,50}$/", $Name))
    {
        return "Name must contain 3-50 letters, spaces or dots";
    }

    return "";
}

function validatePhone($Phone)
{
    if ($Phone == "")
    {
        return "Phone is required";
    }

    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';

    if (!preg_match($pattern, $Phone))
    {
        return "Enter a valid phone number";
    }

    return "";
}

function validateEmail($Email)
{
    if ($Email == "")
    {
        return "Email is required";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a valid email address";
    }

    return "";
}

function validateUserName($UserName)
{
    if ($UserName == "")
    {
        return "Username is required";
    }

    if (!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
    {
        return "Username must be 4-20 letters, numbers or underscores";
    }

    return "";
}

function validatePassword($Password)
{
    if ($Password == "")
    {
        return "Password is required";
    }

    if (strlen($Password) < 8)
    {
        return "Password must be at least 8 characters";
    }

    if (!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Use uppercase, lowercase, number and special character";
    }

    return "";
}

function validateRePassword($Password, $RePassword)
{
    if ($RePassword == "")
    {
        return "Please re-enter your password";
    }

    if ($Password !== $RePassword)
    {
        return "Passwords do not match";
    }

    return "";
}


// Initialize input variables

$Name = "";
$Phone = "";
$Email = "";
$UserName = "";
$Password = "";
$RePassword = "";


// Initialize error variables

$NameError = "";
$PhoneError = "";
$EmailError = "";
$UserNameError = "";
$PasswordError = "";
$RePasswordError = "";

$Success = "";


// Collect submitted data

if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    $Name = trim($_POST["Name"] ?? "");
    $Phone = trim($_POST["Phone"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $RePassword = $_POST["repassword"] ?? "";


    // Call validation functions

    $NameError = validateName($Name);
    $PhoneError = validatePhone($Phone);
    $EmailError = validateEmail($Email);
    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);
    $RePasswordError = validateRePassword($Password, $RePassword);


    // Check successful validation

    if ($NameError == "" &&
        $PhoneError == "" &&
        $EmailError == "" &&
        $UserNameError == "" &&
        $PasswordError == "" &&
        $RePasswordError == "")
    {
        $Success = "Registration successful!";
    }
}

?>
