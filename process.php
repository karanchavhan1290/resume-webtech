<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = htmlspecialchars(trim($_POST["name"] ?? ""));
    $usn      = htmlspecialchars(strtoupper(trim($_POST["usn"] ?? "")));
    $dob      = htmlspecialchars(trim($_POST["dob"] ?? ""));
    $gender   = htmlspecialchars(trim($_POST["gender"] ?? ""));
    $email    = htmlspecialchars(trim($_POST["email"] ?? ""));
    $mobile   = htmlspecialchars(trim($_POST["mobile"] ?? ""));
    $address  = htmlspecialchars(trim($_POST["address"] ?? ""));
    $course   = htmlspecialchars(trim($_POST["course"] ?? ""));
    $semester = htmlspecialchars(trim($_POST["semester"] ?? ""));

    // Handle optional track checkboxes safely
    $tracksList = "None selected";
    if (!empty($_POST["tracks"]) && is_array($_POST["tracks"])) {
        $cleanTracks = array_map("htmlspecialchars", $_POST["tracks"]);
        $tracksList = implode(", ", $cleanTracks);
    }

    // Format DOB cleanly if valid
    $formattedDob = $dob;
    if (!empty($dob)) {
        $timestamp = strtotime($dob);
        if ($timestamp !== false) {
            $formattedDob = date("d-m-Y", $timestamp);
        }
    }

    // Generate acknowledgement reference ID and timestamp
    date_default_timezone_set("Asia/Kolkata");
    $regId = "VTU-" . date("Y") . "-" . rand(1000, 9999);
    $submittedOn = date("d M Y, h:i A");
} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Acknowledgement - <?php echo $usn; ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="page-header no-print">
        <div class="header-wrap">
            <span class="badge">VTU Web Technology &bull; Assignment 2</span>
            <h1>Student Academic Registration Portal</h1>
            <p>Registration Confirmation &amp; Acknowledgement Slip</p>
        </div>
    </header>

    <main class="container">
        <div class="success-banner">
            <div class="status-tag">SUBMITTED</div>
            <h2>Registration Successful!</h2>
            <p>Your academic registration details have been verified and recorded.</p>
        </div>

        <div class="receipt-meta">
            <span><strong>Acknowledgement ID:</strong> <?php echo $regId; ?></span>
            <span><strong>Date &amp; Time:</strong> <?php echo $submittedOn; ?></span>
        </div>

        <table class="summary-table">
            <thead>
                <tr>
                    <th colspan="2">Submitted Student Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>Student Full Name</th>
                    <td><?php echo $name; ?></td>
                </tr>
                <tr>
                    <th>University Seat Number (USN)</th>
                    <td><strong><?php echo $usn; ?></strong></td>
                </tr>
                <tr>
                    <th>Date of Birth</th>
                    <td><?php echo $formattedDob; ?></td>
                </tr>
                <tr>
                    <th>Gender</th>
                    <td><?php echo $gender; ?></td>
                </tr>
                <tr>
                    <th>Branch / Course</th>
                    <td><?php echo $course; ?></td>
                </tr>
                <tr>
                    <th>Semester</th>
                    <td><?php echo $semester; ?> Semester</td>
                </tr>
                <tr>
                    <th>Preferred Lab / Elective Tracks</th>
                    <td><?php echo $tracksList; ?></td>
                </tr>
                <tr>
                    <th>Email Address</th>
                    <td><?php echo $email; ?></td>
                </tr>
                <tr>
                    <th>Mobile Number</th>
                    <td><?php echo $mobile; ?></td>
                </tr>
                <tr>
                    <th>Permanent Address</th>
                    <td><?php echo nl2br($address); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="buttons no-print">
            <button type="button" class="btn-submit" onclick="window.print()">Print / Save Acknowledgement</button>
            <button type="button" class="btn-secondary" onclick="window.location.href='index.php'">Back to Registration</button>
        </div>
    </main>

    <footer class="page-footer no-print">
        <p>&copy; 2026 Student Academic Portal &bull; Developed by Karan Chavhan</p>
    </footer>

</body>
</html>
