<?php
// ---------- Helpers ----------
function old($key, $default = '') {
    return isset($_POST[$key]) ? htmlspecialchars($_POST[$key], ENT_QUOTES, 'UTF-8') : $default;
}

function err($errors, $key) {
    return isset($errors[$key]) ? '<span style="color:red;">' . htmlspecialchars($errors[$key]) . '</span>' : '';
}

// ---------- Allowed values ----------
$allowedGenders = ['male', 'female', 'other'];
$allowedCities  = ['dhaka', 'khulna', 'rajshahi', 'sylhet'];
$allowedHobbies = ['reading', 'cricket', 'music'];

$errors  = [];
$success = false;

// ---------- Validation ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Trim text inputs
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $age      = trim($_POST['age'] ?? '');
    $dob      = trim($_POST['dob'] ?? '');
    $gender   = $_POST['gender'] ?? '';
    $city     = $_POST['city'] ?? '';
    $hobbies  = $_POST['hobbies'] ?? [];
    $about    = trim($_POST['about'] ?? '');

    // Full name: required, letters/spaces/dot/hyphen/apostrophe, 3-100 chars
    if ($fullname === '') {
        $errors['fullname'] = 'Full name is required.';
    } elseif (!preg_match("/^[A-Za-z][A-Za-z\s.'-]{2,99}$/", $fullname)) {
        $errors['fullname'] = 'Name must be 3-100 characters and contain only letters, spaces, . - \'';
    }

    // Email: required, valid format
    if ($email === '') {
        $errors['email'] = 'Email is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Password: required, min 8, upper + lower + digit
    if ($password === '') {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    } elseif (!preg_match('/[A-Z]/', $password) ||
              !preg_match('/[a-z]/', $password) ||
              !preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'Password must contain an uppercase letter, a lowercase letter and a number.';
    }

    // Age: optional, integer 1-100
    if ($age !== '') {
        $ageInt = filter_var($age, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
        if ($ageInt === false) {
            $errors['age'] = 'Age must be a whole number between 1 and 100.';
        }
    }

    // Date of birth: optional, valid date, not in the future
    if ($dob !== '') {
        $d = DateTime::createFromFormat('Y-m-d', $dob);
        if (!$d || $d->format('Y-m-d') !== $dob) {
            $errors['dob'] = 'Please enter a valid date.';
        } elseif ($d > new DateTime('today')) {
            $errors['dob'] = 'Date of birth cannot be in the future.';
        } elseif (!isset($errors['age']) && $age !== '') {
            // Age and DOB should match
            $calcAge = $d->diff(new DateTime('today'))->y;
            if ($calcAge !== (int)$age) {
                $errors['dob'] = "Date of birth does not match the age you entered.";
            }
        }
    }

    // Gender: must be one of the allowed values
    if ($gender === '') {
        $errors['gender'] = 'Please select a gender.';
    } elseif (!in_array($gender, $allowedGenders, true)) {
        $errors['gender'] = 'Invalid gender selected.';
    }

    // City: must be one of the allowed values
    if (!in_array($city, $allowedCities, true)) {
        $errors['city'] = 'Please select a valid city.';
    }

    // Hobbies: optional, but each must be allowed
    if (!is_array($hobbies)) {
        $errors['hobbies'] = 'Invalid hobbies data.';
    } else {
        foreach ($hobbies as $h) {
            if (!in_array($h, $allowedHobbies, true)) {
                $errors['hobbies'] = 'Invalid hobby selected.';
                break;
            }
        }
    }

    // About: optional, max 500 chars
    if (mb_strlen($about) > 500) {
        $errors['about'] = 'About Yourself must be 500 characters or fewer.';
    }

    // No errors -> success
    if (empty($errors)) {
        $success = true;
        // Hash the password before storing it anywhere (e.g. database)
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        // TODO: save $fullname, $email, $hashedPassword, ... into the database here
    }
}

$selectedHobbies = (isset($_POST['hobbies']) && is_array($_POST['hobbies'])) ? $_POST['hobbies'] : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration Form</title>
</head>
<body>

  <h1>Student Registration Form</h1>

  <?php if ($success): ?>
    <p style="color:green;"><strong>Registration successful!</strong></p>
    <ul>
      <li>Name: <?= htmlspecialchars($fullname) ?></li>
      <li>Email: <?= htmlspecialchars($email) ?></li>
      <li>Age: <?= $age !== '' ? htmlspecialchars($age) : 'Not provided' ?></li>
      <li>Date of Birth: <?= $dob !== '' ? htmlspecialchars($dob) : 'Not provided' ?></li>
      <li>Gender: <?= htmlspecialchars(ucfirst($gender)) ?></li>
      <li>City: <?= htmlspecialchars(ucfirst($city)) ?></li>
      <li>Hobbies: <?= !empty($hobbies) ? htmlspecialchars(implode(', ', $hobbies)) : 'None' ?></li>
      <li>About: <?= $about !== '' ? nl2br(htmlspecialchars($about)) : 'Not provided' ?></li>
    </ul>
  <?php else: ?>

  <?php if (!empty($errors)): ?>
    <p style="color:red;">Please fix the errors below and submit again.</p>
  <?php endif; ?>

  <form action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" method="post" novalidate>

    <p>
      <label for="fullname">Full Name:</label>
      <input type="text" id="fullname" name="fullname" placeholder="Enter your full name" value="<?= old('fullname') ?>" required>
      <?= err($errors, 'fullname') ?>
    </p>

    <p>
      <label for="email">Email:</label>
      <input type="email" id="email" name="email" placeholder="example@email.com" value="<?= old('email') ?>" required>
      <?= err($errors, 'email') ?>
    </p>

    <p>
      <label for="password">Password:</label>
      <input type="password" id="password" name="password" required>
      <?= err($errors, 'password') ?>
    </p>

    <p>
      <label for="age">Age:</label>
      <input type="number" id="age" name="age" min="1" max="100" value="<?= old('age') ?>">
      <?= err($errors, 'age') ?>
    </p>

    <p>
      <label for="dob">Date of Birth:</label>
      <input type="date" id="dob" name="dob" value="<?= old('dob') ?>">
      <?= err($errors, 'dob') ?>
    </p>

    <p>
      Gender:
      <input type="radio" id="male" name="gender" value="male" <?= (($_POST['gender'] ?? '') === 'male') ? 'checked' : '' ?>>
      <label for="male">Male</label>

      <input type="radio" id="female" name="gender" value="female" <?= (($_POST['gender'] ?? '') === 'female') ? 'checked' : '' ?>>
      <label for="female">Female</label>

      <input type="radio" id="other" name="gender" value="other" <?= (($_POST['gender'] ?? '') === 'other') ? 'checked' : '' ?>>
      <label for="other">Other</label>
      <?= err($errors, 'gender') ?>
    </p>

    <p>
      <label for="city">City:</label>
      <select id="city" name="city">
        <?php foreach ($allowedCities as $c): ?>
          <option value="<?= $c ?>" <?= (($_POST['city'] ?? '') === $c) ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
        <?php endforeach; ?>
      </select>
      <?= err($errors, 'city') ?>
    </p>

    <p>
      Hobbies:
      <?php foreach ($allowedHobbies as $h): ?>
        <input type="checkbox" id="<?= $h ?>" name="hobbies[]" value="<?= $h ?>" <?= in_array($h, $selectedHobbies, true) ? 'checked' : '' ?>>
        <label for="<?= $h ?>"><?= ucfirst($h) ?></label>
      <?php endforeach; ?>
      <?= err($errors, 'hobbies') ?>
    </p>

    <p>
      <label for="about">About Yourself:</label><br>
      <textarea id="about" name="about" rows="5" cols="40" placeholder="Write a few lines about yourself"><?= old('about') ?></textarea>
      <?= err($errors, 'about') ?>
    </p>

    <p>
      <button type="submit">Submit</button>
      <button type="reset">Reset</button>
    </p>

  </form>

  <?php endif; ?>

</body>
</html>
