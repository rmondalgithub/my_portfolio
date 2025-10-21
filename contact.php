<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
.success-message {
    max-width: 600px;
    margin: 50px auto;
    background-color: #68f5a7ff;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    font-family: Arial;
    color: green;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.error-message {
    color: red;
    text-align: center;
    font-family: Arial;
}
</style>
</head>
<body>
    <?php
include 'db.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = nl2br(htmlspecialchars($_POST['Message']));

    $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
    echo "<div class='success-message'>
            <h2>Thank you, $name!</h2>
            <p>We received your message.</p>
          </div>";
} else {
    echo "<p class='error-message'>No form submitted.</p>";
}

    $stmt->close();
    $conn->close();
}
?>
</body>
</html>