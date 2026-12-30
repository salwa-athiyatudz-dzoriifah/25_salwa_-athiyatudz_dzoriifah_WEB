
<!DOCTYPE html>
<html>
<head>
    <title>HTML Injection</title>
</head>
<body>

<h2>Form HTML Injection</h2>

<form method="post" action="">
    <label>Masukkan teks:</label>
    <input type="text" name="input" required>
    <br><br>

    <label>Email:</label>
    <input type="text" name="email" required>
    <br><br>

    <input type="submit" value="Kirim">
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $input = $_POST['input'];

    // Mengamankan input dari HTML Injection
    $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');

    echo "<p>Hasil input: " . $input . "</p>";

    // Validasi email
    $email = $_POST['email'];

    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Email valid: " . htmlspecialchars($email);
    } else {
        echo "Email tidak valid.";
    }
}
?>

</body>
</html>
