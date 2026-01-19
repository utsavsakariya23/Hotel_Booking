<?php
include 'include/db_connection.php'; // Include your database connection file
$con = getDBConnection();
$nameErr = $emailErr = $messageErr = $topicErr = "";
$name = $email = $message = $topic = "";
$successMsg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and clean inputs
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = cleanInput($_POST["name"]);
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $nameErr = "Only letters and spaces allowed";
        }
    }

    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = cleanInput($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }

    if (empty($_POST["topic"])) {
        $topicErr = "Please select a topic";
    } else {
        $topic = cleanInput($_POST["topic"]);
    }

    if (empty($_POST["message"])) {
        $messageErr = "Message is required";
    } else {
        $message = cleanInput($_POST["message"]);
    }

    // If no errors, save to database
    if (empty($nameErr) && empty($emailErr) && empty($messageErr) && empty($topicErr)) {
        // Prepare and execute the SQL statement
        $stmt = $con->prepare("INSERT INTO user_enquiries (name, email, subject, message, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->bind_param("ssss", $name, $email, $topic, $message);
        
        if ($stmt->execute()) {
            $successMsg = "Thank you! Your message has been received. We'll get back to you soon.";
            // Clear form fields after successful submission
            $name = $email = $message = $topic = "";
        } else {
            $successMsg = "There was an error submitting your message. Please try again later.";
        }
        $stmt->close();
    }
}

function cleanInput($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Inquiry</title>
    <style>
        body {
            background-color: #f5ebdb;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            max-width: 500px;
        }

        .contact-form {
            background:rgb(255, 255, 255);
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 100%;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-family: inherit;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-top: 5px;
        }

        .button-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-top: 20px;
        }

        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

        button {
            background-color: #5a5a5a;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #444;
        }

        .back-button {
            background-color: #b38b6d;
        }

        .back-button:hover {
            background-color: #8a6b50;
        }

        .success {
            color: green;
            margin-top: 15px;
            font-weight: bold;
        }

        h2 {
            color: #5a5a5a;
            margin-bottom: 20px;
            font-family: 'Playfair Display', serif;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="contact-form">
            <h2>User Inquiry</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="name">Name:</label>
                    <input type="text" name="name" id="name" value="<?php echo htmlspecialchars($name); ?>">
                    <div class="error"><?php echo $nameErr; ?></div>
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" name="email" id="email" value="<?php echo htmlspecialchars($email); ?>">
                    <div class="error"><?php echo $emailErr; ?></div>
                </div>

                <div class="form-group">
                    <label for="topic">Topic:</label>
                    <select name="topic" id="topic">
                        <option value="">Select a topic</option>
                        <option value="General Inquiry" <?php if ($topic == "General Inquiry") echo "selected"; ?>>General Inquiry</option>
                        <option value="Support" <?php if ($topic == "Support") echo "selected"; ?>>Support</option>
                        <option value="Feedback" <?php if ($topic == "Feedback") echo "selected"; ?>>Feedback</option>
                        <option value="Booking Question" <?php if ($topic == "Booking Question") echo "selected"; ?>>Booking Question</option>
                        <option value="Other" <?php if ($topic == "Other") echo "selected"; ?>>Other</option>
                    </select>
                    <div class="error"><?php echo $topicErr; ?></div>
                </div>

                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea name="message" id="message" rows="4"><?php echo htmlspecialchars($message); ?></textarea>
                    <div class="error"><?php echo $messageErr; ?></div>
                </div>

                <div class="button-container">
                    <button type="submit">Submit</button>
                    <a href="homepage.php"><button type="button" class="back-button">Back to Home</button></a>
                </div>
            </form>
            <?php if (!empty($successMsg)): ?>
                <div class="success"><?php echo $successMsg; ?></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>