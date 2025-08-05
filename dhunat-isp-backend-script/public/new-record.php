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
                <span><i style="margin-right: 10px;" class="fas fa-plus-circle"></i>New Village</span>
            </div>
            <!--== CONTENT ==-->
            <div class="userForm">
                <div class="formItems">
                    <div class="card">
                        <div class="card-body">
                            <div class="formStyle">
                                <form id="newVillage" method="POST">
                                    <div class="form-style">
                                        <select name="divition" id="divisions" onchange="division_list();">
                                            <option id="input-reg" disabled selected>Select Division</option>
                                            <option id="input-reg" value="Barishal">Barishal</option>
                                            <option id="input-reg" value="Chattogram">Chattogram</option>
                                            <option id="input-reg" value="Dhaka">Dhaka</option>
                                            <option id="input-reg" value="Khulna">Khulna</option>
                                            <option id="input-reg" value="Mymensingh">Mymensingh</option>
                                            <option id="input-reg" value="Rajshahi">Rajshahi</option>
                                            <option id="input-reg" value="Rangpur">Rangpur</option>
                                            <option id="input-reg" value="Sylhet">Sylhet</option>
                                        </select>
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <select name="district" id="distr" onchange="zilaList();"></select>
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <select name="upzila" id="polic_sta" onchange="upzilaList();"></select>
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <select name="union" id="union_list"></select>
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="text" name="village" id="village" placeholder="গ্রামের নাম লিখুন">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>
                                    <div class="form-style">
                                        <input type="number" name="post_code" id="post_code"
                                            placeholder="পোষ্ট কোড লিখুন">
                                        <i class="fas fa-check-circle"></i>
                                        <i class="fas fa-exclamation-circle"></i>
                                        <small></small>
                                    </div>

                                    <div class="form-button">
                                        <button id="newvillage" type="submit"><i class="far fa-paper-plane"></i> যোগ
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

        $("#newVillage").on('submit', function(event) {
            event.preventDefault();
            // FUNCTION CALL IN JAVASCRIPT CODE
            villageRegistration();

        });
    });
    </script>

    <script src="js/country.js"></script>
    <?php include(A_FONT . DS . "script_tag.php"); ?>
</body>

</html>