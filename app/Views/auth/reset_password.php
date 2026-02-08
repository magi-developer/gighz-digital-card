<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-container">
            <div class="logo-box">
                <img src="<?= base_url('images/gighz_logo.png') ?>" alt="GigHz Logo">
            </div>

            <h2 class="auth-title">Reset Password</h2>
            <div id="msg"></div>

            <form id="emailForm">
                <?= csrf_field() ?>
                <div class="input-group">
                    <input type="email" name="email" id="email" placeholder="Enter Registered Email" required>
                </div>
                <button type="submit" class="btn-login">Send OTP</button>
            </form>

            <form id="otpForm" style="display:none;">
                <?= csrf_field() ?>
                <input type="hidden" name="target_email" id="target_email">

                <div class="input-group">
                    <input type="text" name="otp" placeholder="Enter 6-Digit OTP" required maxlength="6">
                </div>
                <div class="input-group">
                    <input type="password" name="new_password" id="new_password" placeholder="New Password" required>
                </div>
                <div class="input-group">
                    <input type="password" id="c_password" placeholder="Confirm New Password" required>
                </div>
                <button type="submit" class="btn-login">Update Password</button>
            </form>
        </div>
    </div>


    <script>
        $(document).ready(function() {
            // Handle Step 1: Send Email
            $('#emailForm').on('submit', function(e) {
                e.preventDefault();
                const email = $('#email').val();

                $.post("<?= base_url('auth/sendOtp') ?>", $(this).serialize(), function(res) {
                    if (res.status === 'success') {
                        $('#msg').html('<div class="alert alert-success">' + res.message + '</div>');
                        $('#target_email').val(email);
                        $('#emailForm').hide();
                        $('#otpForm').fadeIn();
                    } else {
                        $('#msg').html('<div class="alert alert-danger">' + res.message + '</div>');
                    }
                });
            });

            // Handle Step 2: Reset Password
            $('#otpForm').on('submit', function(e) {
                e.preventDefault();
                if ($('#new_password').val() !== $('#c_password').val()) {
                    alert("Passwords do not match!");
                    return;
                }

                $.post("<?= base_url('auth/verifyAndReset') ?>", $(this).serialize(), function(res) {
                    if (res.status === 'success') {
                        $('#msg').html('<div class="alert alert-success">' + res.message + '</div>');
                        setTimeout(() => {
                            window.location.href = "<?= base_url('login') ?>";
                        }, 2000);
                    } else {
                        $('#msg').html('<div class="alert alert-danger">' + res.message + '</div>');
                    }
                });
            });
        });
    </script>
</body>

</html>