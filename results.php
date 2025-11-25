<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Results</title>
</head>
<body>
    <?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST['studentEmail']);
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $servername = "localhost";
            $username = "root";
            $password = "mysql";
            $dbname = "taus_data";

            $conn = mysqli_connect($servername, $username, $password, $dbname);

            if (!$conn) {
                die("<div class='message'>Connection failed: " . mysqli_connect_error() . "</div>"); 
            }

            $email_escaped = mysqli_real_escape_string($conn, $email);

            $sql = "SELECT firstName, lastName, email FROM tbl_student WHERE email = '$email_escaped'";
            $result = mysqli_query($conn, $sql);

            if (!$result) {
                die("<div class='message'>Query failed: " . mysqli_error($conn) . "</div>");
            }

            if (mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                echo "<div class='message'>";
                echo "Student Found:<br>";
                echo "Name: " . $row['firstName'] . " " . $row['lastName'] . "<br>";
                echo "Email: " . $row['email'];
                echo "</div";
            } else {
                echo "<div class='message'>Email not found</div>";
            }

            mysqli_close($conn);
        } else {
            echo "<div class='message'>Invalid email address</div>";
        }
    } else {
        echo "<div class='message'>Invalid request method</div>";
    }

    echo "<br><a href='index.php'>Return</a>";
    ?>
 
</body>
</html>