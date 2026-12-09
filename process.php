<?php
session_start();

// Form submit na korle direct form-e pathao
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: RegistrationForm.html");
    exit();
}

// Input gulo nao
$fullname = trim($_POST["fullname"]);
$email    = trim($_POST["email"]);
$password = $_POST["password"];
$age      = trim($_POST["age"]);
$dob      = trim($_POST["dob"]);
$gender   = isset($_POST["gender"]) ? $_POST["gender"] : "";
$city     = $_POST["city"];
$hobbies  = isset($_POST["hobbies"]) ? $_POST["hobbies"] : [];
$about    = trim($_POST["about"]);

$errors = [];

// ----- Full Name -----
if ($fullname == "") {
    $errors[] = "Full name is required.";
} else if (strlen($fullname) < 3) {
    $errors[] = "Full name must be at least 3 characters.";
} else if (!preg_match("/^[A-Za-z .'-]+$/", $fullname)) {
    $errors[] = "Full name can contain only letters and spaces.";
}

// ----- Email -----
if ($email == "") {
    $errors[] = "Email is required.";
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email format is invalid.";
}

// ----- Password -----
if ($password == "") {
    $errors[] = "Password is required.";
} else if (strlen($password) < 8) {
    $errors[] = "Password must be at least 8 characters.";
} else if (!preg_match("/[A-Z]/", $password)) {
    $errors[] = "Password must contain at least one uppercase letter.";
} else if (!preg_match("/[a-z]/", $password)) {
    $errors[] = "Password must contain at least one lowercase letter.";
} else if (!preg_match("/[0-9]/", $password)) {
    $errors[] = "Password must contain at least one number.";
}

// ----- Age (optional) -----
if ($age != "") {
    if (!is_numeric($age)) {
        $errors[] = "Age must be a number.";
    } else if ($age < 1 || $age > 100) {
        $errors[] = "Age must be between 1 and 100.";
    }
}

// ----- Date of Birth (optional) -----
if ($dob != "") {
    if (strtotime($dob) === false) {
        $errors[] = "Date of birth is invalid.";
    } else if (strtotime($dob) > time()) {
        $errors[] = "Date of birth cannot be in the future.";
    }
}

// ----- Gender -----
if ($gender == "") {
    $errors[] = "Please select a gender.";
} else if ($gender != "male" && $gender != "female" && $gender != "other") {
    $errors[] = "Invalid gender selected.";
}

// ----- City -----
if ($city != "dhaka" && $city != "khulna" && $city != "rajshahi" && $city != "sylhet") {
    $errors[] = "Please select a valid city.";
}

// ----- About (optional) -----
if (strlen($about) > 500) {
    $errors[] = "About Yourself must be 500 characters or fewer.";
}

// ----- Final decision -----
if (count($errors) > 0) {
    // Error ache -> error gulo dekhao
    echo "<h1>Registration Failed</h1>";
    echo "<ul style='color:red;'>";
    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul>";
    echo "<a href='RegistrationForm.html'>Go back to the form</a>";
} else {
    // Error nai -> data session-e rekhe success page-e pathao
    $_SESSION["fullname"] = $fullname;
    $_SESSION["email"]    = $email;
    $_SESSION["age"]      = $age;
    $_SESSION["dob"]      = $dob;
    $_SESSION["gender"]   = $gender;
    $_SESSION["city"]     = $city;
    $_SESSION["hobbies"]  = $hobbies;
    $_SESSION["about"]    = $about;

    header("Location: success.php");
    exit();
}
?>
