php code

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    echo "<h3>Form Submitted</h3>";
    echo "Name: $name <br>";
    echo "Email: $email <br>";
    echo "Message: $message";
}
?>
