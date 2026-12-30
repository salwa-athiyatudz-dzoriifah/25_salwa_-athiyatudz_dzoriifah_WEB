
<!DOCTYPE html>
<html>
<head>
    <title>Form Validasi AJAX</title>
    <script src="jquery/jquery-4.1.0.min.js"></script>
</head>
<body>

<h2>Form Input dengan Validasi</h2>

<form id="myForm">

    Nama:
    <input type="text" id="nama" name="nama">
    <span id="nama-error" style="color:red;"></span>
    <br><br>

    Email:
    <input type="text" id="email" name="email">
    <span id="email-error" style="color:red;"></span>
    <br><br>

    Password:
    <input type="password" id="password" name="password">
    <span id="password-error" style="color:red;"></span>
    <br><br>

    <input type="submit" value="Submit">

</form>

<div id="hasil"></div>

<script>
$(document).ready(function() {

    $("#myForm").submit(function(event) {

        event.preventDefault();

        var nama = $("#nama").val();
        var email = $("#email").val();
        var password = $("#password").val();

        var valid = true;

        $("#nama-error").text("");
        $("#email-error").text("");
        $("#password-error").text("");
        $("#hasil").html("");

        if (nama == "") {
            $("#nama-error").text("Nama harus diisi.");
            valid = false;
        }

        if (email == "") {
            $("#email-error").text("Email harus diisi.");
            valid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            $("#email-error").text("Format email tidak valid.");
            valid = false;
        }

        if (password.length < 8) {
            $("#password-error").text("Password minimal 8 karakter.");
            valid = false;
        }

        if (valid) {

            $.ajax({
                url: "proses_validasi.php",
                type: "POST",
                data: $(this).serialize(),

                success: function(response) {
                    $("#hasil").html(response);
                },

                error: function() {
                    $("#hasil").html("Terjadi kesalahan saat mengirim data.");
                }
            });

        }

    });

});
</script>

</body>
</html>
