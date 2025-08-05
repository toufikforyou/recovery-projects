<?php require_once("../resources/connection.php"); ?>
<?php
if (isset($_SESSION['user_t']) || isset($_COOKIE['user_t'])) {
    address("index.php");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin LogIn</title>
    <!-- This link is Script same link -->
    <?php include(A_FONT . DS . "head_tag.php"); ?>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <link rel="stylesheet" href="css/login.css">
</head>

<body>
    <header id="topMenu">
        <div class="header-digain">
            <div class="top-menu">
                <div class="companyLogo">
                    <a href="index.php">
                        <img src="images/company logo.png" alt="COMPANY LOGO">
                    </a>
                </div>
            </div>
        </div>
    </header>
    <section id="logInForm">
        <div class="loginForm">
            <div class="formItems">
                <div class="card">
                    <div class="card-body">
                        <div class="formStyle">
                            <form id="logInUser" method="POST">
                                <div class="form-style">
                                    <input name="username" id="username" type="number"
                                        placeholder="মোবাইল অথবা ইউজার আইডি">
                                    <i class="fas fa-check-circle"></i>
                                    <i class="fas fa-exclamation-circle"></i>
                                    <small></small>
                                </div>
                                <div class="form-style">
                                    <input name="password" id="password" type="password" placeholder="পাসওয়ার্ড">
                                    <i class="fas fa-check-circle"></i>
                                    <i class="fas fa-exclamation-circle"></i>
                                    <small></small>
                                </div>
                                <div class="formChekbox">
                                    <input name="remember" class="form-check-input" type="checkbox" value="save"
                                        id="remember">
                                    <label class="form-check-label" for="remember">আমাকে মনে রাখুন।</label>
                                </div>
                                <div class="form-button">
                                    <button id="login" type="submit"><i class="far fa-paper-plane"></i> লগইন</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
    $(document).ready(function() {
        $("#username").focus();
        // JAVASCRIPT LOGIN CHACK CODE
        $("#logInUser").on('submit', function(event) {
            event.preventDefault();
            // LOGIN CHACK FUNCTION CALL IN JAVASCRIPT
            logIN();
        });
    });
    </script>

    <?php include(A_FONT . DS . "script_tag.php"); ?>
</body>

</html>