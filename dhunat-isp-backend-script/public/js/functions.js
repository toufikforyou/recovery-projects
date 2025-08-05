// INDEX PAGE TOTAL USER
indexuser();
setInterval(function(){
    indexuser();
},10000);
function indexuser(){
    $.ajax({
        url:"../resources/templates/admin/back/indexreport.php",
        method: "POST",
        data:{totalsmg:"1"},
        success:function(data){
            $("#total-massage").html(data);
        }
    });
    $.ajax({
        url:"../resources/templates/admin/back/indexreport.php",
        method: "POST",
        data:{dishuser:"1"},
        success:function(data){
            $("#total-user").html(data);
        }
    });
    $.ajax({
        url:"../resources/templates/admin/back/indexreport.php",
        method: "POST",
        data:{pendinguser:"1"},
        success:function(data){
            $("#requestion-user").html(data);
        }
    });
    $.ajax({
        url:"../resources/templates/admin/back/indexreport.php",
        method: "POST",
        data:{adminuser:"1"},
        success:function(data){
            $("#admin-user").html(data);
        }
    });
    $.ajax({
        url:"../resources/templates/admin/back/indexreport.php",
        method: "POST",
        data:{billeruser:"1"},
        success:function(data){
            $("#biller-user").html(data);
        }
    });
    $.ajax({
        url:"../resources/templates/admin/back/indexreport.php",
        method: "POST",
        data:{totalreport:"1"},
        success:function(data){
            $("#line-report").html(data);
        }
    });
}
// POPUP MASSAGE IN ALL PAGE
function successalert(text) {
    $("body").prepend(`<div class="popup-success">` + text + `</div>`);
    setTimeout(function () {
        $(".popup-success").remove();
    }, 5000);
}

function erroralert(text) {
    $("body").prepend(`<div class="popup-error">` + text + `</div>`);
    setTimeout(function () {
        $(".popup-error").remove();
    }, 5000);
}

function deleteRegisterCustomer(id){
    $.ajax({
        url: "../resources/templates/admin/back/deletedata.php",
        method: "POST",
        data: {
            registerCustomerDelete : id
        },
        beforeSend: function() {
            $("#declineCustomer").attr('disabled', true);
            $("#declineCustomer").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
        },
        success: function(data) {
            $("#declineCustomer").attr('disabled', false);
            $("#declineCustomer").html('<i class="fas fa-window-close"></i> Decline');
            
            if(data === 'success'){
                successalert("CUSTOMER DELETE SUCCESSFULLY!");
                $('#onlineCustomerData').modal('hide');
            }else if (data === 'error'){
                erroralert("CUSTOMER DELETE ERROR!");
            }else{
                alert(data);
            }
        }
    });
}

function searchReport(){
    const username = $("#username").val().trim();
    if (username === '') {
        $("#username").focus();
        error($("#username"), 'মোবাইল / কাস্টুমার আইডি');
    }else{
        success($("#username"));
        // ajax code
        $.ajax({
            url: "../resources/templates/admin/back/showdata.php",
            method: "POST",
            data: $("#searchReport").serialize(),
            beforeSend: function () {
                $("#findCUSTOMER").attr('disabled', true);
                $("#findCUSTOMER").html(
                    '<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function (data) {
                $("#findCUSTOMER").attr('disabled', false);
                $("#findCUSTOMER").html(
                    '<i class="fas fa-search"></i> সার্চ করুন');

                if(data === 'errorfound'){
                    erroralert("Customer not found!");
                    $("#foundReport").html('');
                }else{
                    $("#foundReport").html(data);
                    $("#searchReport").trigger('reset');
                    $("#report").focus();
                }
            }
        });
    }
}
// REPORT DATA SHOW IN JAVASCRIPT
function report_show(report_id){
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            report_modal_id: report_id
        },
        beforeSend: function() {

        },
        success: function(data) {
            $("#reportDataModal").html(data);
            $('#reportDish').modal('show');
        }
    });
}
function reportdataSuccess(cus_id){
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            report_show_success: cus_id
        },
        beforeSend: function() {

        },
        success: function(data) {
            $("#reportSuccess").html(data);
            $('#reportSuccessModal').modal('show');
        }
    });
}
function chackReport(report_id){
    $.ajax({
        url: "../resources/templates/admin/back/update_data.php",
        method: "POST",
        data: {
            checkReport : report_id
        },
        beforeSend: function() {
            $("#checkProblem").attr('disabled', true);
                $("#checkProblem").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
        },
        success: function(data) {
            $("#checkProblem").attr('disabled', false);
            if(data === 'success'){
            $("#checkProblem").html('<i class="fas fa-recycle fa-spin"></i> CHECKING');
            $("#checkProblem").attr('id', 'checkingSuccess');
            $('#reportDish').modal('hide');
            }else{
                alert(data);
            }
            
        }
    });
}
function solvedReport(report_id){
    $.ajax({
        url: "../resources/templates/admin/back/update_data.php",
        method: "POST",
        data: {
            solvedReport : report_id
        },
        beforeSend: function() {
            $("#checkingSuccess").attr('disabled', true);
                $("#checkingSuccess").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
        },
        success: function(data) {
            $("#checkingSuccess").attr('disabled', false);
            if(data === 'success'){
            $("#checkingSuccess").html('<i class="fas fa-check-square"></i> SOLVED');
            $("#checkingSuccess").attr('id', 'solvedReport');
            $('#reportDish').modal('hide');
            }else{
                alert(data);
            }
            
        }
    });
}

function showRegisterModal(id){
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            registerDataModal: id
        },
        beforeSend: function() {

        },
        success: function(data) {
            $("#registerUserModal").html(data);
            $('#onlineCustomerData').modal('show');
        }
    });
}

// ADMIN REGISTRATION FUNCTION IN NEW ADMIN PAGE

function adminRegister() {
    const fullName = $("#fullName").val().trim();
    const mobail = $("#mobail").val().trim();
    const password = $("#password").val().trim();
    const cfmPassword = $("#cfmPassword").val().trim();

    if (fullName === '') {
        $("#fullName").focus();

        error($("#fullName"), 'নাম ফাঁকা রাখা যাবে না।');

    } else if (mobail === '') {
        success($("#fullName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বার ফাঁকা রাখা যাবে না।');
    } else if (!bdphone(mobail)) {
        success($("#fullName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বারটি সঠিক নয়।');
    } else if (password === '') {
        success($("#mobail"));
        $("#password").focus();

        error($("#password"), 'পাসওয়ার্ড ফাঁকা রাখা যাবে না।');
    } else if (password.length < 8) {
        success($("#mobail"));
        $("#password").focus();

        error($("#password"), 'পাসওয়ার্ড কমপক্ষে ৮টি হতে হবে।');
    } else if (!pass(password)) {
        success($("#mobail"));
        $("#password").focus();

        error($("#password"), 'পাসওয়ার্ড ইংরেজিতে কনফর্ম করুন।');
    } else if (password !== cfmPassword) {
        success($("#password"));
        $("#cfmPassword").focus();

        error($("#cfmPassword"), 'পাসওয়ার্ড কনফর্ম সঠিক নয়।');
    } else {
        success($("#fullName"));
        success($("#mobail"));
        success($("#password"));
        success($("#cfmPassword"));

        $.ajax({
            url: "../resources/templates/admin/back/registration.php",
            method: "POST",
            data: $("#adminRegister").serialize(),
            beforeSend: function () {
                $("#newAdmin").attr('disabled', true);
                $("#newAdmin").html(
                    '<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function (data) {
                $("#newAdmin").attr('disabled', false);
                $("#newAdmin").html(
                    '<i class="far fa-paper-plane"></i> রেজিষ্টেশন করুন');
                if (data === 'insert_success') {
                    successalert("Admin Registration Successfully!");
                    $("#adminRegister").trigger('reset');
                } else if (data === 'match_mobail') {
                    erroralert("User alredy registered!");
                } else if (data === 'insert_error') {
                    erroralert("Data saved error!");
                } else if (data === 'error_password') {
                    erroralert("Password and password wrong!");
                } else {
                    alert(data);
                }
            }
        });
    }
}
// BILER DATA SHOW MODAL IN JAVASCRIPT
function billerDataShow(biller_id){
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            biller_modal_id: biller_id
        },
        beforeSend: function() {

        },
        success: function(data) {
            $("#billerShowData").html(data);
            $('#billerData').modal('show');
        }
    });
}
// BILER UPDATE DATA SHOW MODAL IN JAVASCRIPT
function biller_update_modal_show(billerId){
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            billerUpdateModalShow: billerId
        },
        beforeSend: function() {

        },
        success: function(data) {
            $("#billerUpdateModal").html(data);
            $("#billerUpdate").modal('show');
        }
    });
}
// BILLER UPDATE FUNCTION IN BILLER PAGE

function billerUpdate() {
    const fullName = $("#fullName").val().trim();
    const phoneNumber = $("#phoneNumber").val().trim();

    if (fullName === '') {
        $("#fullName").focus();

        error($("#fullName"), "আপনার পুরো নাম লিখুন।")
    } else if (phoneNumber === '') {
        success($("#fullName"));
        $("#phoneNumber").focus();

        error($("#phoneNumber"), "আপনার মোবাইল নাম্বার লিখুন।")
    } else if (!bdphone(phoneNumber)) {
        success($("#fullName"));
        $("#phoneNumber").focus();

        error($("#phoneNumber"), "মোবাইল নাম্বার সঠিক নয়।")
    } else {
        success($("#fullName"));
        success($("#fatherName"));
        success($("#motherName"));
        success($("#phoneNumber"));
        success($("#account"));

        //ajax code update user admin account
        $.ajax({
            url: "../resources/templates/admin/back/update_data.php",
            method: "POST",
            data: $("#updateBiller").serialize(),
            beforeSend: function() {
                $("#update_billerModal").attr('disabled', true);
                $("#update_billerModal").html(
                    '<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function(data) {
                $("#update_billerModal").attr('disabled', false);
                $("#update_billerModal").html(
                    '<i class="far fa-paper-plane"></i> আপডেট করুন');
                alert(data);
            }
        });
    }
}

// ADMIN DATA SHOW MODAL IN JAVASCRIPT
function adminDataShow(admin_id){
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            admin_modal_id: admin_id
        },
        beforeSend: function() {

        },
        success: function(data) {
            $("#adminShowData").html(data);
            $("#adminData").modal('show');
        }
    });
}
// ADMIN UPDATE DATA SHOW IN JAVASCRIPT
function admin_update_data(admin_id) {
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            update_admin_id: admin_id
        },
        beforeSend: function() {

        },
        success: function(data) {
            $("#adminUpdateData").html(data);
            $("#adminUpdate").modal('show');
        }
    });
}

// LOGIN STATUS CHACK FUNCTION IN LOGIN PAGE

function logIN() {
    const user = $("#username").val().trim();
    const pass = $("#password").val().trim();

    if (user === '') {
        $("#username").focus();

        error($("#username"), 'ইউজার আইডি অথবা মোবাইল লিখুন।');
    } else if (pass === '') {
        $("#password").focus();

        success($("#username"));

        error($("#password"), 'পাসওয়ার্ড লিখুন।');
    } else {
        success($("#username"));
        success($("#password"));

        $.ajax({
            url: "../resources/templates/admin/back/login.php",
            method: "POST",
            data: $("#logInUser").serialize(),
            beforeSend: function () {
                $("#login").attr('disabled', true);
                $("#login").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function (data) {
                $("#login").attr('disabled', false);
                $("#login").html('<i class="far fa-paper-plane"></i> লগইন');
                if (data === 'success') {
                    $("#logInUser").trigger('reset');
                    location.href = "index.php";
                    //location.reload();
                } else if (data === 'account') {
                    alert("Please activate your account!");
                } else if (data === 'error_password') {
                    $("#password").focus();
                    error($("#password"), 'ইউজার আইডি এবং পাসওয়ার্ড সঠিক নয়।');
                } else if (data === 'error_username') {
                    $("#username").focus();
                    error($("#username"), 'ইউজার আইডি খুঁজে পাইনি।');
                } else {
                    alert(data);
                }
            }
        });
    }
}

// VILLAGE REGISTRATION FUNCTION IN NEW RECORD PAGE

function villageRegistration() {
    const divisions = $("#divisions").val();
    const district = $("#distr").val();
    const upzila = $("#polic_sta").val();
    const union = $("#union_list").val();
    const village = $("#village").val().trim();

    if (divisions === null) {

        error($("#divisions"), 'বিভাগ নির্বাচন করুন।');

    } else if (district === null) {

        success($("#divisions"));

        error($("#distr"), 'জিলা নির্বাচন করুন।');

    } else if (upzila === null) {
        success($("#distr"));

        error($("#polic_sta"), 'উপজেলা নির্বাচন করুন।');
    } else if (union === null) {
        success($("#polic_sta"));

        error($("#union_list"), 'ইউনিয়ন নির্বাচন করুন।');

    } else if (village === '') {
        $("#village").focus();
        success($("#union_list"));

        error($("#village"), 'গ্রামের নাম লিখুন।');
    } else {
        success($("#divisions"));
        success($("#distr"));
        success($("#polic_sta"));
        success($("#union_list"));
        success($("#village"));
        success($("#post_code"));

        $.ajax({
            url: "../resources/templates/admin/back/registration.php",
            method: "POST",
            data: $("#newVillage").serialize(),
            beforeSend: function () {
                $("#newvillage").attr('disabled', true);
                $("#newvillage").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function (data) {
                $("#newvillage").attr('disabled', false);
                $("#newvillage").html('<i class="far fa-paper-plane"></i> যোগ করুন');

                if (data === 'success') {
                    $("#newVillage").trigger('reset');
                    successalert("Village registration successfully!");
                } else if (data === 'error') {
                    erroralert("Village save error!");
                } else if (data === 'match_village') {
                    erroralert("Village already registered!");
                } else {
                    alert(data);
                }
            }
        });

    }
}

// BELLER REGISTRATION FUNCTION IN NEW BELLER PAGE

function billerRegister() {
    const fullName = $("#fullName").val().trim();
    const mobail = $("#mobail").val().trim();
    const password = $("#password").val().trim();
    const cfmPassword = $("#cfmPassword").val().trim();

    if (fullName === '') {
        $("#fullName").focus();

        error($("#fullName"), 'বিলারের নাম ফাঁকা রাখা যাবে না।');

    } else if (mobail === '') {
        success($("#fullName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বার ফাঁকা রাখা যাবে না।');
    } else if (!bdphone(mobail)) {
        success($("#fullName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বারটি সঠিক নয়।');
    } else if (password === '') {
        success($("#mobail"));
        $("#password").focus();

        error($("#password"), 'পাসওয়ার্ড ফাঁকা রাখা যাবে না।');
    } else if (!(password.length > 7)) {
        success($("#mobail"));
        $("#password").focus();

        error($("#password"), 'পাসওয়ার্ড কমপক্ষে ৮টি হতে হবে।');

    } else if (!pass(password)) {
        success($("#mobail"));
        $("#password").focus();

        error($("#password"), 'পাসওয়ার্ড ইংরেজিতে লিখুন।');
    } else if (password !== cfmPassword) {
        success($("#password"));
        $("#cfmPassword").focus();

        error($("#cfmPassword"), 'পাসওয়ার্ড কনফর্ম সঠিক নয়।');
    } else {
        success($("#fullName"));
        success($("#mobail"));
        success($("#password"));
        success($("#cfmPassword"));
        // JAVASCRIPT CODE

        $.ajax({
            url: "../resources/templates/admin/back/registration.php",
            method: "POST",
            data: $("#billerRegister").serialize(),
            beforeSend: function () {
                $("#new-biller").attr('disabled', true);
                $("#new-biller").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function (data) {
                $("#new-biller").attr('disabled', false);
                $("#new-biller").html('<i class="far fa-paper-plane"></i> রেজিষ্টেশন করুন');

                if (data === 'insert_success') {
                    successalert("Biller Registration Successfully!");
                    $("#billerRegister").trigger('reset');
                } else if (data === 'match_mobail') {
                    erroralert("User alredy registered!");
                } else if (data === 'insert_error') {
                    erroralert("Data saved error!");
                } else if (data === 'error_password') {
                    erroralert("Password and password wrong!");
                } else {
                    alert(data);
                }
            }
        });

    }
}

// VILLAGE UPDATE FUNCTION IN JAVASCRIPT
function villageDataShow(village_Id) {
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            village_Id: village_Id
        },
        beforeSend: function() {

        },
        success: function(data) {
            $("#village_data").html(data);
            $('#villageData').modal('show');
        }
    });
}

// VILLAGE UPDATE FUNCTION IN RECORD PAGE

function updateVillage() {
    const divisions = $("#divisions").val();
    const district = $("#distr").val();
    const upzila = $("#polic_sta").val();
    const union = $("#union_list").val();
    const village = $("#village").val().trim();
    const villageID = $("#v_idx").val();

    if (divisions === null) {

        error($("#divisions"), 'বিভাগ নির্বাচন করুন।');

    } else if (district === null) {

        success($("#divisions"));

        error($("#distr"), 'জিলা নির্বাচন করুন।');

    } else if (upzila === null) {
        success($("#distr"));

        error($("#polic_sta"), 'উপজেলা নির্বাচন করুন।');
    } else if (union === null) {
        success($("#polic_sta"));

        error($("#union_list"), 'ইউনিয়ন নির্বাচন করুন।');

    } else if (village === '') {
        $("#village").focus();
        success($("#union_list"));

        error($("#village"), 'গ্রামের নাম লিখুন।');
    } else {
        success($("#divisions"));
        success($("#distr"));
        success($("#polic_sta"));
        success($("#union_list"));
        success($("#village"));

        $.ajax({
            url: "../resources/templates/admin/back/update_data.php",
            method: "POST",
            data: $("#updateVillage").serialize(),
            beforeSend: function() {
                $("#update_VILLAGE").attr('disabled', true);
                $("#update_VILLAGE").html(
                    '<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function(data) {
                $("#update_VILLAGE").attr('disabled', false);
                $("#update_VILLAGE").html(
                    '<i class="far fa-paper-plane"></i> আপডেট করুন');

                if (data === 'error') {
                    alert("Village delete error");
                    $("#villageData").modal('hide');
                    $("#villageUpdate").modal('hide');
                } else if (data === 'only') {
                    alert("only admin can be change");
                    $("#villageData").modal('hide');
                    $("#villageUpdate").modal('hide');
                } else if (data === 'match') {
                    alert("This village already submited");
                } else {
                    const updateVillage = $("#" + villageID).closest('tr');
                    updateVillage.find('td:eq(1)').html(data);

                    $("#villageData").modal('hide');
                    $("#villageUpdate").modal('hide');
                }
            }
        });
    }
}

// ADMIN UPDATE FUNCTION IN ADMIN PAGE
function adminUpdate() {
    const fullName = $("#fullName").val().trim();
    const phoneNumber = $("#phoneNumber").val().trim();

    if (fullName === '') {
        $("#fullName").focus();
        error($("#fullName"), 'আপনার নাম লিখুন।');
    } else if (phoneNumber === '') {
        success($("#fullName"));
        $("#phoneNumber").focus();
        error($("#phoneNumber"), 'মোবাইল নাম্বার লিখুন।');
    } else if (!bdphone(phoneNumber)) {
        success($("#fullName"));
        $("#phoneNumber").focus();
        error($("#phoneNumber"), 'মোবাইল নাম্বার সঠিক নয়।');
    } else {
        success($("#fullName"));
        success($("#fatherName"));
        success($("#motherName"));
        success($("#phoneNumber"));
        success($("#account"));

        //ajax code update user admin account
        $.ajax({
            url: "../resources/templates/admin/back/update_data.php",
            method: "POST",
            data: $("#updateAdminData").serialize(),
            beforeSend: function() {
                $("#adminUpdatebtn").attr('disabled', true);
                $("#adminUpdatebtn").html(
                    '<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function(data) {
                $("#adminUpdatebtn").attr('disabled', false);
                $("#adminUpdatebtn").html(
                    '<i class="far fa-paper-plane"></i> আপডেট করুন');
                alert(data);
            }
        });
    }
}
// PASSWORD CHANGE FUNCTION IN PASSWORD CHANGE PAGE

function changepasscode() {
    const oldPassword = $("#oldPassword").val().trim();
    const newPassword = $("#newPassword").val().trim();
    const cfmPassword = $("#cfmPassword").val().trim();

    if (oldPassword === '') {
        $("#oldPassword").focus();

        error($("#oldPassword"), 'পুতারন পাসওয়ার্ড লিখুন।');
    } else if (newPassword === '') {
        success($("#oldPassword"));
        $("#newPassword").focus();

        error($("#newPassword"), 'পাসওয়ার্ড তৈরি করুন।');
    } else if (newPassword.length < 8) {
        success($("#oldPassword"));
        $("#newPassword").focus();

        error($("#newPassword"), 'পাসওয়ার্ড কমপক্ষে ৮ টি হতে হবে।');
    } else if (!pass(newPassword)) {
        success($("#oldPassword"));
        $("#newPassword").focus();

        error($("#newPassword"), 'পাসওয়ার্ড ইংরেজিতে লিখুন।');
    } else if (newPassword !== cfmPassword) {
        success($("#newPassword"));
        $("#cfmPassword").focus();

        error($("#cfmPassword"), 'পাসওয়ার্ড কনফার্ম করুন।');
    } else {
        success($("#oldPassword"));
        success($("#newPassword"));
        success($("#cfmPassword"));
        // Ajax Code
        //alert("success");
    }
}

// CUSTOMER UPDATE FUNCTION IN CUSTOMER DISH PAGE

function updateCustumer() {
    const fullName = $("#fullName").val().trim();
    const fatherName = $("#fatherName").val().trim();
    const mobail = $("#mobail").val().trim();
    const village = $("#village").val();

    if (fullName === '') {
        $("#fullName").focus();

        error($("#fullName"), 'কাস্টমার নাম ফাঁকা রাখা যাবে না।');

    } else if (fatherName === '') {
        success($("#fullName"));
        $("#fatherName").focus();

        error($("#fatherName"), 'কাস্টমারের পিতার নাম লিখুন।');
    } else if (mobail === '') {
        success($("#fatherName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বার ফাঁকা রাখা যাবে না।');
    } else if (!bdphone(mobail)) {
        success($("#fatherName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বারটি সঠিক নয়।');
    } else if (village === null) {
        success($("#mobail"));

        error($("#village"), 'গ্রাম নির্বাচন করুন।');
    } else {
        success($("#fullName"));
        success($("#fatherName"));
        success($("#motherName"));
        success($("#mobail"));
        success($("#nidNumber"));
        success($("#billc"));
        success($("#village"));
        // AJAX CODE
        $.ajax({
            url: "../resources/templates/admin/back/update_data.php",
            method: "POST",
            data: $("#updateDataCustomer").serialize(),
            beforeSend: function () {
                $("#update_Customer").attr('disabled', true);
                $("#update_Customer").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function (data) {
                $("#update_Customer").attr('disabled', false);
                $("#update_Customer").html('<i class="fas fa-edit"></i> Update');

                if (data === 'error') {
                    alert("Village update error");
                } else if (data === 'only') {
                    alert("only admin can be change");
                }else if (data === 'success'){
                    successalert("Data update successfully!");
                    $("#updateDataCustomer").trigger('reset');
                    
                } else {
                    alert(data);
                }
                $("#customerData").modal('hide');
                $("#customerUpdate").modal('hide');

            }
        });

    }
}

// LINE STATUS UPDATE FUNCTION IN CUSTOMER DISH PAGE

function lineStatus() {
    const lineActive = $("#active").attr('id');
    const lineInActive = $("#inActive").attr('id');
    if (lineActive === 'active') {
        const cus_id =  $("#active").attr("data-value");
        //ajax code 
        $.ajax({
            url: "../resources/templates/admin/back/update_data.php",
            method: "POST",
            data: {
                cus_id : cus_id,
                line_status : "active"
            },
            beforeSend: function () {
                $("#active").attr('disabled', true);
                $("#active").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function (data) {
                $("#inActive").attr('disabled', false);
                $("#inActive").html('<i class="fas fa-times"></i> লাইন বন্ধ আছে।');
                $("#lineStatus").trigger('reset');
            }
        });
        $("#active").attr('class', 'btn btn-danger');
        $("#active").attr('id', 'inActive');
    }
    if (lineInActive === 'inActive') {
        const cus_id =  $("#inActive").attr("data-value");
        //ajax code
        $.ajax({
            url: "../resources/templates/admin/back/update_data.php",
            method: "POST",
            data: {
                cus_id : cus_id,
                line_status : "inActive"
            },
            beforeSend: function () {
                $("#inActive").attr('disabled', true);
                $("#inActive").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function (data) {
                $("#active").attr('disabled', false);
                $("#active").html('<i class="fas fa-check"></i> লাইন চালু আছে');
                $("#lineStatus").trigger('reset');
            }
        });

        $("#inActive").attr('class', 'btn btn-success');
        $("#inActive").attr('id', 'active');
    }
}

// ADMIN UPDATE FUNCTION IN EDIT ACCOUNT PAGE

function updateAccount() {
    const fullName = $("#fullName").val().trim();
    const fatherName = $("#fatherName").val().trim();
    const motherName = $("#motherName").val().trim();
    const dateofbirth = $("#dateofbirth").val().trim();
    const village = $("#village").val();

    if (fullName === '') {

        error($("#fullName"), 'আপনার নাম লিখুন।');
    } else if (fatherName === '') {
        success($("#fullName"));
        $("#fatherName").focus();

        error($("#fatherName"), 'পিতার নাম লিখুন।');
    } else if (motherName === '') {
        success($("#fatherName"));
        $("#motherName").focus();

        error($("#motherName"), 'মাতার নাম লিখুন।');
    } else if (dateofbirth === '') {
        success($("#motherName"));

        error($("#dateofbirth"), 'জন্ম তারিখ নির্বাচন করুন।');
    } else if (village === null) {

        success($("#dateofbirth"));

        error($("#village"), 'গ্রাম নির্বাচন করুন।');
    } else {
        success($("#fullName"));
        success($("#fatherName"));
        success($("#motherName"));
        success($("#dateofbirth"));
        success($("#village"));
    }
}

// CUSTOMER REGISTRATION FUNCTION IN NEW CUSTOMER PAGE

function newCustumer() {
    const fullName = $("#fullName").val().trim();
    const fatherName = $("#fatherName").val().trim();
    const mobail = $("#mobail").val().trim();
    const village = $("#village").val();

    if (fullName === '') {
        $("#fullName").focus();

        error($("#fullName"), 'কাস্টমার নাম ফাঁকা রাখা যাবে না।');

    } else if (fatherName === '') {
        success($("#fullName"));
        $("#fatherName").focus();

        error($("#fatherName"), 'কাস্টমারের পিতার নাম লিখুন।');
    } else if (mobail === '') {
        success($("#fatherName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বার ফাঁকা রাখা যাবে না।');
    } else if (!bdphone(mobail)) {
        success($("#fatherName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বারটি সঠিক নয়।');
    } else if (village === null) {
        success($("#mobail"));
        $("#nidNumber").focus();

        error($("#village"), 'গ্রাম নির্বচন করুন।');
    } else {
        success($("#fullName"));
        success($("#fatherName"));
        success($("#mobail"));
        success($("#nidNumber"));
        success($("#village"));
        // AJAX CODE


        $.ajax({
            url: "../resources/templates/admin/back/registration.php",
            method: "POST",
            data: $("#newCustumer").serialize(),
            beforeSend: function() {
                $("#newCUSTOMER").attr('disabled', true);
                $("#newCUSTOMER").html(
                    '<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function(data) {
                $("#newCUSTOMER").attr('disabled', false);
                $("#newCUSTOMER").html(
                    '<i class="far fa-paper-plane"></i> রেজিষ্টেশন করুন');

                if (data === 'insert_success') {
                    successalert("Customer Registration Successfully!");
                    $("#newCustumer").trigger('reset');
                } else if (data === 'match_mobail') {
                    erroralert("Customer alredy registered!");
                } else if (data === 'insert_error') {
                    erroralert("Data saved error!");
                } else {
                    alert(data);
                }
            }
        });
    }
}

// BILL UPDATE FUNCTION IN NEW RECORD PAGE

function billUpdate() {
    const billFixed = $("#billFixed").val().trim();

    if (billFixed === '') {
        $("#billFixed").focus();
        error($("#billFixed"), 'টাকার পরিমান লিখুন।');
    } else if (billFixed < 50) {
        $("#billFixed").focus();
        error($("#billFixed"), 'টাকার পরিমান সর্বনিম্ন ৫০ হতে হবে।');
    } else {
        success($("#billFixed"));
        // ajax code
    }
}

// NEW REPORT FUNCTION IN NEW REPORT PAGE

function newReport(data) {
    const fullName = $("#fullName").val().trim();
    const mobail = $("#mobail").val().trim();
    const customer_id = $("#customerId").val();
    const report = $("#report").val().trim();

    if (fullName === '') {
        $("#fullName").focus();

        error($("#fullName"), 'অভিযোগকারীর নাম লিখুন।');

    } else if (mobail === '') {
        success($("#fullName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বার ফাঁকা রাখা যাবে না।');
    } else if (!bdphone(mobail)) {
        success($("#fullName"));
        $("#mobail").focus();

        error($("#mobail"), 'মোবাইল নাম্বারটি সঠিক নয়।');
    } else if (customer_id === null) {
        $("#report").focus();
        success($("#mobail"));

        error($("#customerId"), 'গ্রাম নির্বাচন করুন।');
    } else if (report === '') {
        success($("#customerId"));

        error($("#report"), 'অভিযোগ লিখুন');

    } else {
        success($("#fullName"));
        success($("#mobail"));
        success($("#customerId"));
        success($("#report"));
        //ajax code
        
        $.ajax({
            url: "../resources/templates/admin/back/registration.php",
            method: "POST",
            data: data,
            beforeSend: function() {
                $("#reportBtn").attr('disabled', true);
                $("#reportBtn").html(
                    '<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function(data) {
                $("#reportBtn").attr('disabled', false);
                $("#reportBtn").html(
                    '<i class="far fa-paper-plane"></i> রেজিষ্টেশন করুন');

                if (data === 'insert_success') {
                    successalert("Report Save Successful!");
                    $("#newReport").trigger('reset');
                    $("#foundReport").html('');
                } else if (data === 'insert_error') {
                    erroralert("Data saved error!");
                } else {
                    alert(data);
                }
            }
        });
    }
}
// CUSTOMER SHOW DATA IN JAVASCRIPT
function customerShowModal(customer_id) {
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            customer_id: customer_id
        },
        beforeSend: function() {

        },
        success: function(data) {
            $(".customerData").html(data);
            $('#customerData').modal('show');
        }
    });
}
// CUSTOMER SHOW DATA IN JAVASCRIPT
function customer_update_data(customer_id) {
    $.ajax({
        url: "../resources/templates/admin/back/showdata.php",
        method: "POST",
        data: {
            update_customer_id: customer_id
        },
        beforeSend: function() {

        },
        success: function(data) {
            $("#updateCustomer").html(data);
            $("#customerUpdate").modal('show');
        }
    });
}
// FIND CUSTOMER FUNCTION IN PAYMENT DISH PAGE

function findCustomerBill() {
    const username = $("#username").val().trim();
    if (username === '') {
        $("#username").focus();

        error($("#username"), 'মোবাইল নাম্বার লিখুন।');
    } else {
        success($("#username"));

        //ajax
        $.ajax({
            url: "../resources/templates/admin/back/showdata.php",
            method: "POST",
            data: {paymentfindCustomer: username},
            beforeSend: function() {
                $("#findCUSTOMER").attr('disabled', true);
                $("#findCUSTOMER").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function(data) {
                $("#findCUSTOMER").attr('disabled', false);
                $("#findCUSTOMER").html('<i class="fas fa-search"></i> সার্চ করুন');
                if(data === 'error'){
                    erroralert("CUSTOMER NOT FOUND");
                }else{
                    $("#searchCustomer").trigger('reset');
                    $("#paymentCustomer").html(data);
                }
            }
        });
    }
}

// BILL PAYMENT CUSTOMER FUNCTION IN PAYMENT DISH PAGE

function paymentBill() {
    $("#money").focus();
    const money = $("#money").val().trim();
    if (money === '') {
        $("#money").focus();

        error($("#money"), 'টাকার পরিমান লিখুন');
    } else {
        success($("#money"));
        //ajax
        $.ajax({
            url: "../resources/templates/admin/back/registration.php",
            method: "POST",
            data: $("#paymentBillCustomer").serialize(),
            beforeSend: function() {
                $("#paymentDish").attr('disabled', true);
                $("#paymentDish").html('<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
            },
            success: function(data) {
                $("#paymentDish").attr('disabled', false);
                $("#paymentDish").html('<i class="fas fa-shopping-cart"></i> পেমেন্ট করুন');
                
                if(data === 'success'){
                    $("#paymentBillCustomer").trigger('reset');
                    $("#paymentCustomer").html('');
                    successalert("PAYMENT SUCCESSFUL");
                }else if(data === 'error' || data === 'payment_error'){
                    erroralert("PAYMENT ERROR");
                }else{
                    alert(data);
                }
            }
        });
    }
}








//==========THIS IS MASSAGE AND NUMBER VALIDATION CODE==========//
//==========THIS IS MASSAGE AND NUMBER VALIDATION CODE==========//
//==========THIS IS MASSAGE AND NUMBER VALIDATION CODE==========//
//==========THIS IS MASSAGE AND NUMBER VALIDATION CODE==========//


// LOGIN PAGE FUNCTION JAVASCRIPT CODE //
function success(success) {
    success.parent().removeClass("error");
    success.parent().addClass("form-style success");
    success.parent().children('small').text('');
}
function error(error, msg) {
    const formStyle = error.parent();
    const small = formStyle.children('small');
    small.text(msg);
    formStyle.removeClass("success");
    formStyle.addClass("form-style error");
}

// PHONE NUMBER VALIDATION JAVASCRIPT CODE //
function bdphone(mobail) {
    const number = /^01[3-9]\d{8}$/g;
    if (mobail.match(number)) {
        return true;
    } else {
        return false;
    }

}
function email(eml) {
    const email = /^[a-zA-Z0-9.!#$%&'*+/=?^_`{|}~-]+@[a-zA-Z0-9-]+(?:\.[a-zA-Z0-9-]+)*$/g;
    if (eml.match(email)) {
        return true;
    } else {
        return false;
    }
}
function pass(pwd) {
    const pass = /^[a-zA-Z0-9.!#$%&'<>" *+/=?^_`:\{|}~-]+$/g;
    if (pwd.match(pass)) {
        return true;
    } else {
        return false;
    }
}
// PHONE NUMBER VALIDATION JAVASCRIPT //
