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
                <span><i style="margin-right: 10px;" class="far fa-edit"></i>Edit Account</span>
            </div>
            <!--== CONTENT ==-->
            <div class="userForm">
                <div class="formItems">
                    <div class="card">
                        <div class="card-body">
                            <div class="formStyle">
                                <form id="updateAccount" method="POST">
                                    <div class="form-style">
                                        <input type="name" name="fullName" id="fullName"
                                            placeholder="আপনার পুরো নাম লিখুন" value="Toufik Hasan">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="name" name="fatherName" id="fatherName"
                                            placeholder="পিতার নাম লিখুন" value="">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="name" name="motherName" id="motherName"
                                            placeholder="মাতার নাম লিখুন" value="">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="date" name="dateofbirth" id="dateofbirth" max="2010-11-30">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <select name="village" id="village">
                                            <option disabled selected>গ্রাম নির্বাচন করুন</option>
                                            <option value="1001">পারুলকান্দি</option>
                                            <option value="1002">চরকাদাহ্</option>
                                            <option value="1003">নাটাবাড়ী</option>
                                            <option value="1004">পাঁচগাছি</option>
                                        </select>
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-button">
                                        <button type="submit">
                                            <i class="far fa-paper-plane"></i> রেজিষ্টেশন করুন
                                        </button>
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
        $("#updateAccount").on('submit', function(event) {
            event.preventDefault();
            // FUNCTION CALL IN JAVASCRIPT
            updateAccount();

        });
    });
    </script>

    <?php include(A_FONT . DS . "script_tag.php"); ?>
</body>

</html>