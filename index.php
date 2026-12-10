
<?php
// Student Information
$name = "Shibendu Sparsha";
$id = "23-XXXXX-1";
$department = "Computer Science & Engineering";
$university = "American International University-Bangladesh";
$cgpa = 3.31;

// Course Information
$courses = [
    "Database Management System",
    "Data Communication",
    "Web Technologies",
    "Machine Learning",
    "Operating System"
];

// Marks
$marks = [85, 78, 92, 88, 81];

$total = 0;

foreach ($marks as $mark) {
    $total += $mark;
}

$average = $total / count($marks);

if ($cgpa >= 3.50) {
    $status = "Excellent";
} elseif ($cgpa >= 3.00) {
    $status = "Good";
} else {
    $status = "Needs Improvement";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Information System</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f4f8;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 700px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        h1 {
            color: #2563eb;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #2563eb;
            color: white;
        }

        .result {
            background: #e8f0ff;
            padding: 15px;
            margin-top: 20px;
            border-radius: 8px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Student Information System</h1>

    <h2>Student Details</h2>

    <p><b>Name:</b> <?php echo $name; ?></p>
    <p><b>ID:</b> <?php echo $id; ?></p>
    <p><b>Department:</b> <?php echo $department; ?></p>
    <p><b>University:</b> <?php echo $university; ?></p>
    <p><b>CGPA:</b> <?php echo $cgpa; ?></p>

    <h2>Course Information</h2>

    <table>
        <tr>
            <th>Course Name</th>
            <th>Marks</th>
        </tr>

        <?php
        for ($i = 0; $i < count($courses); $i++) {
            echo "<tr>";
            echo "<td>" . $courses[$i] . "</td>";
            echo "<td>" . $marks[$i] . "</td>";
            echo "</tr>";
        }
        ?>

    </table>

    <div class="result">

        <h2>Academic Result</h2>

        <p>Total Marks: <?php echo $total; ?></p>

        <p>Average Marks: <?php echo $average; ?></p>

        <p>Academic Status: <?php echo $status; ?></p>

    </div>

</div>

</body>
</html>
