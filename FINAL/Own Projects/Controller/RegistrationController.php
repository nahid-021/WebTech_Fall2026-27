<?php
function validateName($Name)
{
    if ($Name == "") {
        return "Name is required";
    }
    if (!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name)) {
        return "name must start with a letter";
    }
    return "";
}

function validateEmail($Email)
{
    if ($Email == "") {
        return "Email is required";
    }
    if (!filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        return "Enter a valid Email";
    }
    return "";
}

function validateWebsite($Website)
{
    if ($Website == "") {
        return "Website is required";
    }
    if (!filter_var($Website, FILTER_VALIDATE_URL)) {
        return "Enter a valid website";
    }
    return "";
}

function validateComment($Comment)
{
    if ($Comment == "") {
        return "Enter a comment";
    }
    return "";
}

function validateGender($Gender)
{
    if ($Gender == "") {
        return "Gender is required";
    }
    if (!in_array($Gender, array("male", "female", "other"))) {
        return "Enter a valid Gender";
    }
    return "";
}

$Name = $Email = $Website = $Comment = $Gender = "";
$NameError = $EmailError = $WebsiteError = $CommentError = $GenderError = "";
$isValid = false;

if (($_SERVER['REQUEST_METHOD'] ?? "") == "POST") {
    $Name = trim($_POST['name'] ?? "");
    $Email = trim($_POST['email'] ?? "");
    $Website = trim($_POST['website'] ?? "");
    $Comment = trim($_POST['comment'] ?? "");
    $Gender = $_POST['Gender'] ?? "";

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $WebsiteError = validateWebsite($Website);
    $CommentError = validateComment($Comment);
    $GenderError = validateGender($Gender);

    if ($NameError == "" && $EmailError == "" && $WebsiteError == "" && $CommentError == "" && $GenderError == "") {
        $isValid = true;
    }
}
?>