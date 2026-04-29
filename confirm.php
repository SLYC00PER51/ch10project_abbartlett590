<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Form Confirmation</title>
    <link rel="stylesheet" href="styles/main.css">
</head>
<body>

    <h1>Dynamic Form with PHP</h1>
    <p>Aaron Bartlett</p>
    <p><?php echo date("F j, Y"); ?></p>

    <?php
    // -----------------------------
    // Check if form was submitted
    // -----------------------------
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        // -----------------------------
        // Retrieve and sanitize inputs
        // -----------------------------
        $name = trim($_POST["name"]);
        $email = trim($_POST["email"]);
        $message = trim($_POST["message"]);

        // Sanitize email
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        // -----------------------------
        // Validation
        // -----------------------------
        if (empty($name) || empty($email) || empty($message)) {
            $output = "<div class='error'>Please fill in all fields.</div>";
        } else {
            $output = "<div class='success'>Form submitted successfully!</div>";
        }

        // -----------------------------
        // Display confirmation message
        // -----------------------------
        echo $output;

        // Display submitted values
        echo "<p><strong>Name:</strong> $name</p>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Message:</strong> $message</p>";
    }
    ?>

</body>
</html>
