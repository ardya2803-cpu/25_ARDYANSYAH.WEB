<!DOCTYPE html>
<html>
<head>
    <title>HTML Injection - Input Aman</title>
</head>
<body>
    <h2>Praktikum 4 - HTML Injection</h2>

    <!-- Form supaya $_POST['input'] dan $_POST['email'] ada isinya -->
    <form method="post" action="">
        <label for="input">Input:</label>
        <input type="text" name="input" id="input"><br><br>

        <label for="email">Email:</label>
        <input type="text" name="email" id="email"><br><br>

        <input type="submit" value="Kirim">
    </form>
    <hr>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Langkah 2: escape input supaya tag HTML/JS tidak dieksekusi browser
        $input = $_POST['input'];
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        echo "Input aman: " . $input . "<br><br>";

        // Langkah 6: memeriksa apakah input adalah email yang valid
        $email = $_POST['email'];
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            // Lanjutkan dengan pengolahan email yang aman
            echo "Email valid: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
        } else {
            // Tangani input yang tidak valid
            echo "Email tidak valid!";
        }
    }
    ?>
</body>
</html>
