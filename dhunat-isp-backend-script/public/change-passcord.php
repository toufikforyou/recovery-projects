<?php require_once("../resources/connection.php"); ?>
<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        address("logout.php");
    }
}
extract($_COOKIE);
extract($_SESSION);

?>

<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <?php include(A_FONT . DS . "head_tag.php"); ?>
    <?php include(A_FONT . DS . "custom_style.php"); ?>
</head>

<body>
    <?php include(A_FONT . DS . "header.php"); ?>
    <section id="mainSection">
        <?php include(A_FONT . DS . "sitebar_menu.php"); ?>
        <!-- This section is dashboard control in html tags -->
        <section id="contentBody">
            <div class="contentHeader">
                <span><i style="margin-right: 10px;" class="fas fa-key"></i>Change Password</span>
            </div>
            <!--== CONTENT ==-->
            <div class="userForm">
                <div class="formItems">
                    <div class="card">
                        <div class="card-body">
                            <div class="formStyle">
                                <form id="changePassword" method="POST">
                                    <div class="form-style">
                                        <input type="password" name="oldPassword" id="oldPassword"
                                            placeholder="পুরাতন পাসওয়ার্ড লিখুন">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="password" name="newPassword" id="newPassword"
                                            placeholder="পাসওয়ার্ড তৈরি করুন">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="password" name="cfmPassword" id="cfmPassword"
                                            placeholder="পাসওয়ার্ড কনফার্ম করুন">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-button">
                                        <button type="submit"><i class="fas fa-key"></i> পরিবর্তন করুন</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </section>
    </section>
    <script>
    $(document).ready(function() {
        $("#oldPassword").focus();
        //CHANGE PASSWORD IN JAVASCRIPT CODE

        $("#changePassword").on('submit', function(event) {
            event.preventDefault();
            // JAVASCRIPT FUNCTION CALL IN CODE
            changepasscode();
        });

    });
    </script>

    <?php include(A_FONT . DS . "script_tag.php"); ?>
</body>

</html>