<!DOCTYPE html>
<html>

<head>
    <title>Register</title>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <style>
        :root {
            --brand-red: #d82344;
            --soft-gradient: linear-gradient(180deg, #ff9aa2 0%, #ffffff 100%);
        }

        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: url("<?= base_url() ?>/assets/img/background.png");
            background-size: cover;
        }

        .auth-wrapper {
            /* background: var(--soft-gradient); */
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .auth-container {
            width: 100%;
            max-width: 380px;
            padding: 20px;
            text-align: center;
        }

        .logo-box {
            /* background: white; */
            padding: 15px;
            border-radius: 15px;
            display: inline-block;
            /* border: 2px solid #ffccd5; */
            margin-bottom: 40px;
            /* box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); */
        }

        .logo-box img {
            width: 180px;
        }

        .auth-title {
            color: var(--brand-red);
            font-weight: bold;
            font-size: 24px;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        input {
            width: 100%;
            padding: 15px 20px;
            border-radius: 12px;
            border: none;
            background: white;
            font-size: 16px;
            color: #555;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            box-sizing: border-box;
        }

        input:focus {
            outline: 2px solid #ffccd5;
        }

        .btn-login {
            width: 100%;
            background-color: var(--brand-red);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-login:hover {
            background-color: #b01b35;
        }

        .auth-footer {
            margin-top: 20px;
        }

        .auth-footer a {
            color: var(--brand-red);
            text-decoration: none;
            font-weight: bold;
        }

        /* Alert Styles */
        .alert {
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .alert-danger {
            background: #ffdada;
            color: #d82344;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">
        <div class="auth-container">
            <div class="logo-box">
                <img src="<?= base_url() ?>/assets/img/GigHz-Logo.png" alt="GigHz Logo">
            </div>

            <h2 class="auth-title">User Registration</h2>

            <div id="msg"></div>

            <form id="registerForm">
                <?= csrf_field() ?>

                <div class="input-group">
                    <input type="text" name="username" id="username" placeholder="User name" required>
                </div>

                <div class="input-group">
                    <input type="email" name="email" id="email" placeholder="Email" required>
                </div>

                <div class="input-group">
                    <input type="password" name="password" id="password" placeholder="Password" required>
                </div>

                <div class="input-group">
                    <input type="password" id="confirm_password" placeholder="Confirm Password" required>
                </div>

                <button type="submit" class="btn-login">Register</button>
            </form>

            <div class="auth-footer">
                <p>Already have an account? <a href="<?= base_url('login') ?>">Login</a></p>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function() {

            $('#registerForm').submit(function(e) {
                e.preventDefault();

                let username = $('#username').val().trim();
                let email = $('#email').val().trim();
                let password = $('#password').val();
                let confirm = $('#confirm_password').val();

                // jQuery Validation
                if (username === '' || email === '' || password === '' || confirm === '') {
                    $('#msg').html('<p class="error">All fields are required</p>');
                    return;
                }

                if (password.length < 6) {
                    $('#msg').html('<p class="error">Password must be at least 6 characters</p>');
                    return;
                }

                if (password !== confirm) {
                    $('#msg').html('<p class="error">Passwords do not match</p>');
                    return;
                }

                $.ajax({
                    url: "<?= base_url('register/store') ?>",
                    type: "POST",
                    data: {
                        username: username,
                        email: email,
                        password: password,
                        <?= csrf_token() ?>: "<?= csrf_hash() ?>"
                    },
                    dataType: "json",
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#msg').html('<p class="success">' + response.message + '</p>');
                            $('#registerForm')[0].reset();
                        } else {
                            $('#msg').html('<p class="error">' + response.message + '</p>');
                        }
                    }
                });
            });

        });
    </script>

</body>

</html>