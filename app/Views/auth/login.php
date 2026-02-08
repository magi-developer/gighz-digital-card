<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authorized Login | GigHz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url("<?= base_url() ?>/assets/img/background.png");
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 20px;
            text-align: center;
        }

        .logo-box {
            /* background: white; */
            padding: 15px;
            border-radius: 12px;
            display: inline-block;
            margin-bottom: 30px;
            /* box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); */
        }

        .logo-box img {
            max-width: 180px;
            height: auto;
        }

        h2.auth-title {
            color: #d82d4b;
            font-weight: 700;
            font-size: 24px;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 20px;
            border: none;
            margin-bottom: 15px;
        }

        .forgot-link {
            display: block;
            text-align: right;
            color: #d82d4b;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 30px;
            font-weight: 500;
        }

        .btn-login {
            background-color: #d82d4b;
            color: white;
            border: none;
            width: 60%;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #b5223c;
            color: white;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="logo-box">
            <img  src="<?= base_url() ?>/assets/img/GigHz-Logo.png" alt="GigHz Logo">
        </div>

        <h2 class="auth-title">Authorized login</h2>

        <?php if (session()->getFlashdata('msg')): ?>
            <div class="alert alert-danger"><?= session()->getFlashdata('msg') ?></div>
        <?php endif; ?>

        <form id="loginForm">
            <div id="responseMessage" style="display:none; margin-bottom:10px;"></div>

            <input type="text" id="username" name="username" class="form-control" placeholder="User name">
            <input type="password" id="password" name="password" class="form-control" placeholder="Password">

            <a href="#" class="forgot-link">Forgot Password</a>

            <button type="submit" class="btn-login" id="btnLogin">Login</button>
        </form>
    </div>

    <script>
        $(document).ready(function() {
            $('#loginForm').on('submit', function(e) {
                e.preventDefault(); // Stop page from reloading

                // 1. Validation: Check if fields have value
                let username = $('#username').val().trim();
                let password = $('#password').val().trim();
                let $msg = $('#responseMessage');

                if (username === "" || password === "") {
                    $msg.html('<span style="color: white; background: rgba(0,0,0,0.2); padding: 5px; border-radius: 5px;">Please fill in all fields.</span>').fadeIn();
                    return; // Stop the function here
                }

                // 2. AJAX Request
                $.ajax({
                    url: "<?= base_url('login/auth') ?>",
                    type: "POST",
                    data: {
                        username: username,
                        password: password
                    },
                    dataType: "json",
                    beforeSend: function() {
                        $('#btnLogin').text('Checking...').prop('disabled', true);
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            // Redirect on success
                            window.location.href = "<?= base_url('/') ?>";
                        } else {
                            // Show error popup using the design we made earlier
                            showPopup('error', 'Login Failed', response.message);
                            $('#btnLogin').text('Login').prop('disabled', false);
                        }
                    },
                    error: function() {
                        showPopup('error', 'Server Error', 'Could not connect to the server.');
                        $('#btnLogin').text('Login').prop('disabled', false);
                    }
                });
            });
        });
    </script>

</body>

</html>