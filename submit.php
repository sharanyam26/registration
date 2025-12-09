<?php
// Sanitize Input
function clean($data) {
    return htmlspecialchars(trim($data));
}

$name   = clean($_POST['fullname']);
$email  = clean($_POST['email']);
$gender = clean($_POST['gender']);
$course = clean($_POST['course']);
$address = clean($_POST['address']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Application Submitted</title>
    <style>
        body {
            font-family: Arial;
            background: #222;
            padding: 40px;
            color: #fff;
        }

        .result-box {
            background: #333;
            padding: 25px;
            border-radius: 12px;
            width: 50%;
            margin: auto;
            box-shadow: 0 0 12px rgba(0,0,0,0.6);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #1abc9c;
        }

        .field {
            margin-bottom: 18px;
            font-size: 18px;
        }

        .label {
            font-weight: bold;
            color: #1abc9c;
        }
    </style>
</head>

<body>

<div class="result-box">
    <h2>Application Received Successfully</h2>

    <div class="field"><span class="label">Full Name:</span> <?php echo $name; ?></div>
    <div class="field"><span class="label">Email:</span> <?php echo $email; ?></div>
    <div class="field"><span class="label">Gender:</span> <?php echo $gender; ?></div>
    <div class="field"><span class="label">Course Applied:</span> <?php echo $course; ?></div>
    <div class="field"><span class="label">Address:</span> <?php echo nl2br($address); ?></div>

    <br><br>
    <center>
        <a href="index.html" style="
            text-decoration:none;
            background:#1abc9c;
            padding:10px 20px;
            border-radius:8px;
            color:white;
        ">
            Go Back to Form
        </a>
    </center>
</div>

</body>
</html>
