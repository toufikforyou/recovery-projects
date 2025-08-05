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
                <span><i style="margin-right: 10px;" class="fas fa-plus-circle"></i>New Customer</span>
            </div>
            <!--== CONTENT ==-->
            <div class="userForm">
                <div class="formItems">
                    <div class="card">
                        <div class="card-body">
                            <div class="formStyle">
                                <form id="newCustumer" method="POST">
                                    <div class="form-style">
                                        <input type="name" name="fullName" id="fullName"
                                            placeholder="কাস্টমারের পুরো নাম লিখুন">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="name" name="fatherName" id="fatherName"
                                            placeholder="কাস্টমারের পিতার নাম লিখুন">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="number" name="customer-mobail" id="mobail"
                                            placeholder="কাস্টমারের মোবাইল নাম্বার লিখুন">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="number" name="nidNumber" id="nidNumber"
                                            placeholder="কাস্টমারের এন.আই.ডি নাম্বার লিখুন">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <select name="cstVillage" id="village">
                                            <option disabled selected>গ্রাম নির্বাচন করুন</option>
                                            <?php include(A_FONT . DS . "village.php"); ?>
                                        </select>
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-button">
                                        <button id="newCUSTOMER" type="submit"><i class="far fa-paper-plane"></i>
                                            রেজিষ্টেশন
                                            করুন</button>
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
        $("#fullName").focus();

        $("#newCustumer").on('submit', function(event) {
            event.preventDefault();
            // FUNCTION CALL IN JAVASCRIPT CODE
            newCustumer();

        });
    });
    </script>
    <?php include(A_FONT . DS . "script_tag.php"); ?>
</body>

</html>