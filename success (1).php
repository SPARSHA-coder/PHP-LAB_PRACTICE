<?php
session_start();

// Data na thakle (direct URL e ashle) form-e pathao
if (!isset($_SESSION["fullname"])) {
    header("Location: RegistrationForm.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Registration Successful</title>
</head>
<body>

  <h1 style="color:green;">Registration Successful!</h1>

  <ul>
    <li>Name: <?php echo htmlspecialchars($_SESSION["fullname"]); ?></li>
    <li>Email: <?php echo htmlspecialchars($_SESSION["email"]); ?></li>

    <li>Age:
      <?php
      if ($_SESSION["age"] != "") {
          echo htmlspecialchars($_SESSION["age"]);
      } else {
          echo "Not provided";
      }
      ?>
    </li>

    <li>Date of Birth:
      <?php
      if ($_SESSION["dob"] != "") {
          echo htmlspecialchars($_SESSION["dob"]);
      } else {
          echo "Not provided";
      }
      ?>
    </li>

    <li>Gender: <?php echo htmlspecialchars(ucfirst($_SESSION["gender"])); ?></li>
    <li>City: <?php echo htmlspecialchars(ucfirst($_SESSION["city"])); ?></li>

    <li>Hobbies:
      <?php
      if (count($_SESSION["hobbies"]) > 0) {
          echo htmlspecialchars(implode(", ", $_SESSION["hobbies"]));
      } else {
          echo "None";
      }
      ?>
    </li>

    <li>About:
      <?php
      if ($_SESSION["about"] != "") {
          echo nl2br(htmlspecialchars($_SESSION["about"]));
      } else {
          echo "Not provided";
      }
      ?>
    </li>
  </ul>

  <a href="RegistrationForm.html">Register another student</a>

</body>
</html>
