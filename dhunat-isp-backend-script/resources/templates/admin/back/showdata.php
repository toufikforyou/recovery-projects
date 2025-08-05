<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        die();
    }
}
require("../../../customfunction.php");

if (isset($_POST['admin_modal_id'])) {
    $adminData = new ADMINEDATA();
    $adminData->adminShowModal($_POST);
}
if (isset($_POST['update_admin_id'])) {
    $adminUpdateData = new ADMINEDATA();
    $adminUpdateData->adminUpdateShowModal($_POST);
}

if (isset($_POST['biller_modal_id'])) {
    $billerData = new BILLERDATA();
    $billerData->billerShowModal($_POST);
}
if (isset($_POST['billerUpdateModalShow'])) {
    $billerUpdateData = new BILLERDATA();
    $billerUpdateData->billerUpdateShowModal($_POST);
}

if (isset($_POST['village_Id'])) {
    $villageData = new VILLAGEDATA();
    $villageData->village_data_show($_POST);
}
if (isset($_POST['update_village_data'])) {
    $villageShowData = new VILLAGEDATA();
    $villageShowData->village_edit_data_show($_POST);
}
if (isset($_POST['customer_id'])) {
    $customerModal = new CUSTOMERDATA();
    $customerModal->customerModal($_POST);
}
if (isset($_POST['report-username'])) {
    $customerReport = new CUSTOMERDATA();
    $customerReport->reportCustomerfind($_POST);
}
if (isset($_POST['report_show_success'])) {
    $successReport = new CUSTOMERDATA();
    $successReport->successReport($_POST);
}
if (isset($_POST['report_modal_id'])) {
    $reportModalShow = new CUSTOMERDATA();
    $reportModalShow->reportModalShow($_POST);
}

if (isset($_POST['update_customer_id'])) {
    $updateCustomer = new CUSTOMERDATA();
    $updateCustomer->updateCustomer($_POST);
}

if (isset($_POST['paymentfindCustomer'])) {
    $paymentFindCst = new CUSTOMERDATA();
    $paymentFindCst->paymentFindCst($_POST);
}

if (isset($_POST['registerDataModal'])) {
    $registerUser = new CUSTOMERDATA();
    $registerUser->registerCustomerModal($_POST);
}
//========================================================================= =========================================================================== =================== BILLER SHOW DATA IN PHP CLASS ========================= =========================================================================== =========================================================================//

class BILLERDATA
{
    function billerUpdateShowModal($data)
    {
        $biller_id = string($data['billerUpdateModalShow']);
        $sql = "SELECT `BILLER_ID`,`MOBAIL`,`EMAIL`,`BILLER`,`NAME`,`FATHER`,`MOTHER`,`ACCOUNT`,`CREATE_DATE`,`UPDATE_DATE` FROM `biller` WHERE `BILLER_ID`='$biller_id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
?>
<div class="modal-header">
    <h5 class="modal-title text"><i class="fas fa-user-friends"></i> Update Profile</h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="formItems">
        <div class="card">
            <div class="card-body">
                <div class="formStyle">
                    <form id="updateBiller" method="POST">
                        <input type="hidden" name="biller-update-id" id="billerID"
                            value="<?php echo $row['BILLER_ID']; ?>">
                        <div class="form-style">
                            <input type="name" name="full-name" id="fullName" value="<?php echo $row['NAME']; ?>"
                                placeholder="আপনার পুরো নাম লিখুন">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <input type="name" name="father-name" id="fatherName" value="<?php echo $row['FATHER']; ?>"
                                placeholder="পিতার পুরো নাম লিখুন">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <input type="name" name="mother-name" id="motherName" value="<?php echo $row['MOTHER']; ?>"
                                placeholder="মাতার পুরো নাম লিখুন">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <input type="number" name="mobailNumber" id="phoneNumber"
                                value="<?php echo "0" . $row['MOBAIL']; ?>" placeholder="মোবাইল নাম্বার লিখুন।">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <select name="account" id="account">
                                <?php
                                                if ($row['ACCOUNT'] === '1') {
                                                    echo '<option value="1">Active</option><option value="2">InActive</option>';
                                                } else {
                                                    echo '<option value="2">InActive</option><option value="1">Active</option>';
                                                }
                                                ?>
                            </select>
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>

                        <?php
                                        $accessBillerId = $row['BILLER_ID'];
                                        $billeraccessSql = "SELECT `VILLAGE_ID`,`VILLAGE`,`BILLER_ID` FROM `biller_access` WHERE `BILLER_ID`='$accessBillerId'";
                                        $accessResult = query($billeraccessSql);
                                        if (rows($accessResult) > 0) {
                                            while ($accesRow = fetch($accessResult)) {
                                                echo '<div class="formCheck">
                                                <input name="village[]" id=' . $accesRow['VILLAGE_ID'] . ' type="checkbox" value=' . $accesRow['VILLAGE_ID'] . ' checked>
                                                <label for=' . $accesRow['VILLAGE_ID'] . '>' . $accesRow['VILLAGE'] . '</label>
                                                </div>';
                                            }
                                        } else {
                                            $villageSql = "SELECT `VILLAGE_ID`,`VILLAGE` FROM `village`";
                                            $villageResult = query($villageSql);
                                            if (rows($villageResult) > 0) {
                                                while ($vlgRow = fetch($villageResult)) {
                                                    echo '<div class="formCheck">
                                                    <input name="village[]" id=' . $vlgRow['VILLAGE_ID'] . ' type="checkbox" value=' . $vlgRow['VILLAGE_ID'] . '>
                                                    <label for=' . $vlgRow['VILLAGE_ID'] . '>' . $vlgRow['VILLAGE'] . '</label>
                                                </div>';
                                                }
                                            }
                                        }

                                        ?>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button id="update_billerModal" type="button" class="btn btn-success"><i class="far fa-paper-plane"></i>
        আপডেট করুন</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>
<script>
$(document).ready(function() {
    $("#update_billerModal").on('click', function() {
        const updateData = $("#updateBiller").serialize();
        billerUpdate();
    });
});
</script>
<?php
            }
        }
    }
    function billerShowModal($data)
    {
        $biller_id = string($data['biller_modal_id']);

        $sql = "SELECT `BILLER_ID`,`MOBAIL`,`EMAIL`,`BILLER`,`NAME`,`FATHER`,`MOTHER`,`VILLAGE`,`DATE_BIRTH`,`ACCOUNT`,`ADDED_BY`,`CREATE_DATE`,`UPDATE_DATE` FROM `biller` WHERE `BILLER_ID`='$biller_id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) { ?>

<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-user-friends"></i> Biller Profile
            Overview</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <tbody>
                            <tr>
                                <td>BILLER NAME</td>
                                <td style="text-transform: uppercase; color: green;"><?php echo $row['NAME']; ?></td>
                            </tr>
                            <tr>
                                <td>BILLER ID</td>
                                <td style="color:red; font-weight:bold;"><?php echo $row['BILLER_ID']; ?></td>
                            </tr>
                            <tr>
                                <td>FATHER NAME</td>
                                <td><?php echo $row['FATHER']; ?></td>
                            </tr>
                            <tr>
                                <td>MOTHER NAME</td>
                                <td><?php echo $row['MOTHER']; ?></td>
                            </tr>
                            <?php
                                            if ($row['VILLAGE'] !== '0') {
                                                $village_id = $row['VILLAGE'];
                                                $sql2 = "SELECT * FROM `address` WHERE `VILLAGE_ID`='$village_id'";
                                                $result2 = query($sql2);
                                                if ($result) {
                                                    while ($row2 = fetch($result2)) {
                                                        echo '<tr>
                                                        <td>DIVITION</td>
                                                        <td>' . $row2['DIVISION'] . '</td>
                                                        </tr>
                                                        <tr>
                                                        <td>DISTRICT</td>
                                                        <td>' . $row2['ZILA'] . '</td>
                                                        </tr>
                                                        <tr>
                                                        <td>UPAZILA</td>
                                                        <td>' . $row2['UPAZILA'] . '</td>
                                                        </tr>
                                                        <tr>
                                                        <td>UNION</td>
                                                        <td>' . $row2['UNION_NAME'] . '</td>
                                                        </tr>
                                                        <tr>
                                                        <td>VILLAGE</td>
                                                        <td>' . $row2['VILLAGE'] . " (" . $row2['POST_CODE'] . ")" . '</td>
                                                        </tr>';
                                                    }
                                                }
                                            }
                                            ?>
                            <tr>
                                <td>PHONE NUMBER</td>
                                <td style="color:red; font-weight:bold;">0<?php echo $row['MOBAIL']; ?></td>
                            </tr>
                            <tr>
                                <td>DATE OF BIRTH</td>
                                <td style="color: green;">
                                    <?php
                                                    if ($row['DATE_BIRTH'] === "0000-00-00") {
                                                        echo "";
                                                    } else {
                                                        echo $row['DATE_BIRTH'];
                                                    } ?>
                                </td>
                            </tr>
                            <tr>
                                <td>ACCOUNT STATUS</td>
                                <?php
                                                if ($row['ACCOUNT'] === '1') {
                                                    echo '<td style="color:green;font-weight:bold;">Active</td>';
                                                } else {
                                                    echo '<td style="color:red;font-weight:bold;">InActive</td>';
                                                }
                                                ?>
                            </tr>
                            <tr>
                                <td>JOIN DATE</td>
                                <td>
                                    <?php echo dateTime("d-F-Y h:i A", $row['CREATE_DATE']); ?>
                                </td>
                            </tr>
                            <tr>
                                <td>UPDATE DATE</td>
                                <td>
                                    <?php echo dateTime("d-F-Y h:i A", $row['UPDATE_DATE']); ?>
                                </td>
                            </tr>
                            <?php
                                            if ($row['BILLER_ID'] !== '0') {
                                                $biller_access_id = $row['BILLER_ID'];
                                                $sql2 = "SELECT * FROM `biller_access` WHERE `BILLER_ID`='$biller_access_id'";
                                                $accessBillerResult = query($sql2);
                                                if (rows($accessBillerResult)) {
                                                    echo '<tr><th colspan="2" style="color: green; text-align: center; text-transform: uppercase;">BILLER ACCESS</th></tr><tr><td colspan="2">';
                                                    while ($accessRow = fetch($accessBillerResult)) {
                                                        echo $accessRow['VILLAGE'] . ", ";
                                                    }
                                                    echo '</td></tr>';
                                                }
                                            }

                                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button data-id="<?php echo $row['BILLER_ID']; ?>" type="button" class="btn btn-danger"><i
            class="fas fa-trash-alt"></i>
        DELETE</button>
    <button data-id="<?php echo $row['BILLER_ID']; ?>" type="button" class="btn btn-success editBiller"><i
            class="fas fa-edit"></i>
        EDIT</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>
<script>
$(document).ready(function() {
    $(".editBiller").on('click', function() {
        const billerId = $(this).attr("data-id");
        biller_update_modal_show(billerId);
    });
});
</script>
<?php
            }
        } else { ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-circle"></i> No Biller in database</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<?php
        }
    }
}

//========================================================================= =========================================================================== =================== ADMIN SHOW DATA IN PHP CLASS ========================== =========================================================================== =========================================================================//

class ADMINEDATA
{
    function adminShowModal($data)
    {
        $admin_id = string($data['admin_modal_id']);

        $sql = "SELECT `ADMIN_ID`,`MOBAIL`,`EMAIL`,`ADMIN`,`NAME`,`FATHER`,`MOTHER`,`VILLAGE`,`DATE_BIRTH`,`ACCOUNT`,`ADDED_BY`,`CREATE_DATE`,`UPDATE_DATE` FROM `admin` WHERE `ADMIN_ID`='$admin_id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) { ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-users-cog"></i> Admin Profile
            Overview</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <tbody>
                            <tr>
                                <td>Admin Name</td>
                                <td style="font-weight: 600; color: green;"><?php echo $row['NAME']; ?>
                                    (<?php echo $row['ADMIN_ID']; ?>)</td>
                            </tr>
                            <tr>
                                <td>Father Name</td>
                                <td><?php echo $row['FATHER']; ?></td>
                            </tr>
                            <tr>
                                <td>Mother Name</td>
                                <td><?php echo $row['MOTHER']; ?></td>
                            </tr>
                            <?php
                                            if ($row['VILLAGE'] !== '0') {
                                                $village_id = $row['VILLAGE'];
                                                $sql2 = "SELECT * FROM `address` WHERE `VILLAGE_ID`='$village_id'";
                                                $result2 = query($sql2);
                                                if ($result) {
                                                    while ($row2 = fetch($result2)) {
                                                        echo '<tr>
                                                        <td>Divition</td>
                                                        <td>' . $row2['DIVISION'] . '</td>
                                                        </tr>
                                                        <tr>
                                                        <td>District</td>
                                                        <td>' . $row2['ZILA'] . '</td>
                                                        </tr>
                                                        <tr>
                                                        <td>Upazila</td>
                                                        <td>' . $row2['UPAZILA'] . '</td>
                                                        </tr>
                                                        <tr>
                                                        <td>Union</td>
                                                        <td>' . $row2['UNION_NAME'] . '</td>
                                                        </tr>
                                                        <tr>
                                                        <td>Village</td>
                                                        <td>' . $row2['VILLAGE'] . " (" . $row2['POST_CODE'] . ")" . '</td>
                                                        </tr>';
                                                    }
                                                }
                                            }
                                            ?>
                            <tr>
                                <th>Phone Number</th>
                                <td style="color:red; font-weight:bold;"><?php echo "0" . $row['MOBAIL']; ?></td>
                            </tr>
                            <tr>
                                <td>Account Status</td>
                                <?php
                                                if ($row['ACCOUNT'] === '1') {
                                                    echo '<th style="color:green;font-weight:bold;">Active</th>';
                                                } else {
                                                    echo '<th style="color:red;font-weight:bold;">InActive</th>';
                                                }
                                                ?>
                            </tr>
                            <tr>
                                <td>Date of bitrh</td>
                                <td style="color: green;"><?php
                                                                            if ($row['DATE_BIRTH'] === "0000-00-00") {
                                                                                echo "";
                                                                            } else {
                                                                                echo $row['DATE_BIRTH'];
                                                                            } ?></td>
                            </tr>
                            <tr>
                                <td>Last Update</td>
                                <td title="<?php echo dateTime("d-F-Y h:i A", $row['CREATE_DATE']); ?>">
                                    <?php echo dateTime("d-F-Y h:i A", $row['UPDATE_DATE']); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-danger"><i class="fas fa-trash-alt"></i>
        DELETE</button>
    <button data-id="<?php echo $row['ADMIN_ID']; ?>" type="button" class="btn btn-success editAdmin"><i
            class="fas fa-edit"></i>
        EDIT</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>
<script>
$(document).ready(function() {
    // ADMIN UPDATE DATA SHOW MODAL IN JAVASCRIPT
    $(".editAdmin").on('click', function() {
        const adminEdit_id = $(this).attr("data-id");
        admin_update_data(adminEdit_id);
    });
});
</script>
<?php
            }
        } else {
            ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-circle"></i> No admin in database</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<?php
        }
    }





    function adminUpdateShowModal($data)
    {
        $admin_id = string($data['update_admin_id']);
        $sql = "SELECT `ADMIN_ID`,`MOBAIL`,`EMAIL`,`ADMIN`,`NAME`,`FATHER`,`MOTHER`,`MOTHER`,`DATE_BIRTH`,`ACCOUNT`,`ADDED_BY`,`CREATE_DATE`,`UPDATE_DATE` FROM `admin` WHERE `ADMIN_ID`='$admin_id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) { ?>
<div class="modal-header">
    <h5 class="modal-title text"><i class="fas fa-users-cog"></i> Update Profile</h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="userForm">
        <div class="formItems">
            <div class="card">
                <div class="card-body">
                    <div class="formStyle">
                        <form id="updateAdminData" method="POST">
                            <input type="hidden" name="admin-update-id" id="adminID"
                                value="<?php echo $row['ADMIN_ID']; ?>">
                            <div class="form-style">
                                <input type="name" name="full-name" id="fullName" value="<?php echo $row['NAME']; ?>"
                                    placeholder="আপনার পুরো নাম লিখুন">
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-style">
                                <input type="name" name="father-name" id="fatherName"
                                    value="<?php echo $row['FATHER']; ?>" placeholder="পিতার পুরো নাম লিখুন।">
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-style">
                                <input type="name" name="mother-name" id="motherName"
                                    value="<?php echo $row['MOTHER']; ?>" placeholder="মাতার পুরো নাম লিখুন।">
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-style">
                                <input type="number" name="mobailNumber" id="phoneNumber"
                                    value='<?php echo "0" . $row['MOBAIL']; ?>' placeholder="মোবাইল নাম্বার লিখুন।">
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-style">
                                <select name="account" id="account">
                                    <?php
                                                    if ($row['ACCOUNT'] === '1') {
                                                        echo '<option value="1">Active</option><option value="2">InActive</option>';
                                                    } else {
                                                        echo '<option value="2">InActive</option><option value="1">Active</option>';
                                                    }
                                                    ?>
                                </select>
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-button">
                                <button id="adminUpdatebtn" type="submit"><i class="far fa-paper-plane"></i>
                                    আপডেট করুন</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
$(document).ready(function() {
    // UPDATE SUBMIT JAVASCRIPT CODE
    $("#updateAdminData").on('submit', function(event) {
        event.preventDefault();
        // FUNCTION CALL
        adminUpdate();
    });
});
</script>
<?php
            }
        } else { ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-circle"></i> No admin in database</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<?php
        }
    }
}
//========================================================================= =========================================================================== =================== CUSTOMER SHOW DATA IN PHP CLASS ======================= =========================================================================== =========================================================================//
class CUSTOMERDATA
{
    function successReport($data){
        $report_success = string($data['report_show_success']);
        
        $sql = "SELECT `NAME`,`MOBAIL`,`village`.`VILLAGE`,`REPORT_ID`,`REPORT`,`success_report`.`DATE`,`success_report`.`UPDATE_DATE` FROM `success_report` INNER JOIN `customer` ON `customer`.`CUSTOMER_ID` = `success_report`.`REPORT_ID` INNER JOIN `village` ON `customer`.`VILLAGE` = `village`.`VILLAGE_ID` WHERE `success_report`.`ID`='$report_success'";

        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
            ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-triangle"></i> Solved Report</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <tbody>
                        <tr>
                            <th>Reporter Name</th>
                            <th style="text-transform: uppercase; color: green;"><?php echo $row['NAME']; ?></th>
                        </tr>
                        <tr>
                            <th>Mobail</th>
                            <th style="color:red; font-weight:bold;">0<?php echo $row['MOBAIL']; ?></th>
                        </tr>
                        <tr>
                            <th>Village</th>
                            <td><?php echo $row['VILLAGE']; ?></td>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <th><?php echo dateTime("d-M-Y h:i a", $row['DATE']); ?></th>
                        </tr>
                        <tr>
                            <th>Solved Date</th>
                            <th><?php echo dateTime("d-M-Y h:i a", $row['UPDATE_DATE']); ?></th>
                        </tr>
                        <tr>
                            <th colspan="4" style="text-align: center; color: indianred;">Problem
                                <span style="color:green;font-weight:600;">Solved</span>
                            </th>
                        </tr>
                        <tr>
                            <th colspan="4" rowspan="4">
                                <?php echo htmlentities($row['REPORT']); ?>
                            </th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>

<script>
$(document).ready(function() {
    $("#checkProblem").on('click', function() {
        const chack_report_id = $(this).attr('data-id');
        chackReport(chack_report_id);
        reloadpage(1000);
    });
    $("#checkingSuccess").on('click', function() {
        const success_report_id = $(this).attr('data-id');
        solvedReport(success_report_id);
        reloadpage(2000);
    });

    function reloadpage(data) {
        setTimeout(function() {
            location.reload();
        }, data);
    }
});
</script>
<?php
            }
        } else {
            ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-circle"></i> No village in database</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<?php
        }

    }

    function registerCustomerModal($data)
    {
        $userid = string($data['registerDataModal']);

        $sql = "SELECT `register_customer`.`ID`,`register_customer`.`NAME`,`MOBAIL`,`register_customer`.`FATHER`,`register_customer`.`MOTHER`,`register_customer`.`NID`,`village`.`VILLAGE`,`register_customer`.`DATE`,`DIVISION`,`ZILA`,`UPAZILA`,`UNION_NAME`,`POST_CODE` FROM `register_customer` INNER JOIN `village` ON `register_customer`.`VILLAGE`=`village`.`VILLAGE_ID` WHERE `REGISTER_CUSTOMER`.`ID`='$userid' LIMIT 1";

        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
            ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-satellite"></i> Customer Profile
            Overview</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <tbody>
                            <tr>
                                <th>Customer Name</th>
                                <th colspan="3" style="text-transform: uppercase; color: green;">
                                    <?php echo $row['NAME']; ?></th>
                            </tr>
                            <tr>
                                <th>Father Name</th>
                                <td><?php echo $row['FATHER']; ?></td>
                                <th>Mother Name</th>
                                <td><?php echo $row['MOTHER']; ?></td>
                            </tr>
                            <tr>
                                <th>Divition</th>
                                <td><?php echo $row['DIVISION']; ?></td>
                                <th>District</th>
                                <td><?php echo $row['ZILA']; ?></td>
                            </tr>
                            <tr>
                                <th>Upazila</th>
                                <td><?php echo $row['UPAZILA']; ?></td>
                                <th>Union</th>
                                <td><?php echo $row['UNION_NAME']; ?></td>
                            </tr>
                            <tr>
                                <th>Village</th>
                                <td><?php echo $row['VILLAGE']; ?></td>
                                <th>Phone Number</th>
                                <th style="color:red; font-weight:bold;">0<?php echo $row['MOBAIL']; ?></th>
                            </tr>
                            <tr>
                                <th>Nid Number</th>
                                <th style="color: green;"><?php echo $row['NID']; ?></th>
                                <th>Join Date</th>
                                <th><?php echo dateTime("d-M-Y", $row['DATE']); ?></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button id="declineCustomer" data-id="<?php echo $row['ID']; ?>" type="button" class="btn btn-danger"><i
            class="fas fa-window-close"></i>
        Decline</button>
    <button data-id="<?php echo $row['ID']; ?>" type="button" class="btn btn-success"><i class="fas fa-check"></i>
        Accept</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>
<script>
$(document).ready(function() {
    $("#declineCustomer").on('click', function() {
        if (confirm("ARE YOU SURE THIS CUSTOMER DELETE?")) {
            const customer_id = $(this).attr('data-id');

            deleteRegisterCustomer(customer_id);
        }
    })
});
</script>

<?php
            }
        } else {
            ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-circle"></i> No Registation in database</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<?php
        }
    }

    function paymentFindCst($data)
    {
        $userid = string($data['paymentfindCustomer']);


        $sql = "SELECT `customer`.`CUSTOMER_ID`,`customer`.`NAME`,`customer`.`MOBAIL`,`customer`.`VILLAGE`,`village`.`VILLAGE` FROM `customer` INNER JOIN `village` ON `customer`.`VILLAGE`=`village`.`VILLAGE_ID` WHERE `CUSTOMER_ID`='$userid' OR `MOBAIL`='$userid' LIMIT 1";

        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
            ?>
<br>
<form id="paymentBillCustomer" method="POST">
    <div class="find-customer">
        <input type="hidden" name="payment_customer_id" value="<?php echo $row['CUSTOMER_ID'] ?>">
        <div class="form-style">
            <input id="customer-id" type="number" value="<?php echo $row['CUSTOMER_ID'] ?>" disabled>
        </div>
        <div class="form-style">
            <input type="name" value="<?php echo $row['NAME'] ?>" disabled>
        </div>
        <div class="form-style">
            <input type="number" value="0<?php echo $row['MOBAIL'] ?>" disabled>
        </div>
        <div class="form-style">
            <input type="name" value="<?php echo $row['VILLAGE'] ?>" disabled>
        </div>
        <div class="form-style">
            <input name="payment" type="number" id="money" placeholder="টাকার পরিমান লিখুন">
            <i class="fas fa-check-circle"></i>
            <i class="fas fa-exclamation-circle"></i>
            <small></small>
        </div>
        <div class="form-button">
            <button id="paymentDish" type="submit"><i class="fas fa-shopping-cart"></i> পেমেন্ট
                করুন</button>
        </div>
    </div>
</form>
<script>
$(document).ready(function() {
    $("#money").focus();

    $("#paymentBillCustomer").on('submit', function(event) {
        event.preventDefault();
        // FUNCTION CALL IN JAVASCRIPT CODE
        paymentBill();
    });

});
</script>
<?php
            }
        } else {
            echo "error";
        }
    }
    function reportModalShow($data)
    {
        $report_modal_id = string($data['report_modal_id']);

        $sql = "SELECT `report`.`ID`,`report`.`REPORT_ID`,`report`.`STATUS`,`report`.`REPORT`,`report`.`OWNER`,`report`.`ADDED_BY`,`report`.`DATE`,`customer`.`NAME`,`customer`.`MOBAIL`,`customer`.`ACCOUNT`,`customer`.`VILLAGE`,`village`.`VILLAGE`,`village`.`DIVISION`,`village`.`ZILA`,`village`.`UPAZILA`,`village`.`UNION_NAME` FROM `report` INNER JOIN `customer` ON `report`.`REPORT_ID` = `customer`.`CUSTOMER_ID` INNER JOIN `village` ON `customer`.`VILLAGE` = `village`.`VILLAGE_ID` WHERE `report`.`ID`='$report_modal_id'";

        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
            ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-triangle"></i> Report
            Dish
            Network</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <tbody>
                            <tr>
                                <th>Reporter Name</th>
                                <th style="text-transform: uppercase; color: green;"><?php echo $row['NAME']; ?></th>
                                <th>Number</th>
                                <th style="color:red; font-weight:bold;">0<?php echo $row['MOBAIL']; ?></th>
                            </tr>
                            <tr>
                                <th>UserId</th>
                                <td style="color: red;"><?php echo $row['REPORT_ID']; ?></td>
                                <th>Account Statas</th>
                                <th style="color:green;font-weight:bold;">
                                    <?php
                                                    if ($row['ACCOUNT'] === '1') {
                                                        echo '<span style="color:green;font-weight:bold;">Active</span>';
                                                    } else {
                                                        echo '<span style="color:red;font-weight:bold;">InActive</span>';
                                                    }
                                                    ?>
                                </th>
                            </tr>
                            <tr>
                                <th>Divition</th>
                                <td><?php echo $row['DIVISION']; ?></td>
                                <th>District</th>
                                <td><?php echo $row['ZILA']; ?></td>
                            </tr>
                            <tr>
                                <th>Upazila</th>
                                <td><?php echo $row['UPAZILA']; ?></td>
                                <th>Union</th>
                                <td><?php echo $row['UNION_NAME']; ?></td>
                            </tr>
                            <tr>
                                <th>Village</th>
                                <td><?php echo $row['VILLAGE']; ?></td>
                                <th>Date</th>
                                <th><?php echo dateTime("d-M-Y h:i a", $row['DATE']); ?></th>
                            </tr>

                            <tr>
                                <th colspan="4" style="text-align: center; color: indianred;">Problem
                                    Details</th>
                            </tr>
                            <tr>
                                <th colspan="4" rowspan="4">
                                    <?php echo htmlentities($row['REPORT']); ?>
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <?php
                    if ($row['STATUS'] === "Pending") {
                        echo '<button id="checkProblem" data-id="' . $row['ID'] . '" type="button" class="btn btn-success"><i class="fas fa-recycle"></i> CHECK</button>';
                    } elseif ($row['STATUS'] === "Chacking") {
                        echo '<button id="checkingSuccess" data-id="' . $row['ID'] . '" type="button" class="btn btn-success"><i class="fas fa-recycle fa-spin"></i> CHECKING</button>';
                    } else {
                        echo '<button type="button" class="btn btn-success checkProblem"><i class="fas fa-check-square"></i> SOLVED</button>';
                    }
                    ?>
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>

<script>
$(document).ready(function() {
    $("#checkProblem").on('click', function() {
        const chack_report_id = $(this).attr('data-id');
        chackReport(chack_report_id);
        reloadpage(1000);
    });
    $("#checkingSuccess").on('click', function() {
        const success_report_id = $(this).attr('data-id');
        solvedReport(success_report_id);
        reloadpage(2000);
    });

    function reloadpage(data) {
        setTimeout(function() {
            location.reload();
        }, data);
    }
});
</script>
<?php
            }
        } else {
            ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-circle"></i> No village in database</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<?php
        }
    }

    function reportCustomerfind($data)
    {
        $cstReportId = string($data['report-username']);

        $sql = "SELECT `CUSTOMER_ID`,`MOBAIL`,`NAME`,`VILLAGE` FROM `customer` WHERE (`CUSTOMER_ID` = '$cstReportId' OR `MOBAIL` = '$cstReportId') LIMIT 1";

        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
            ?>
<form id="newReport" method="POST">
    <input type="hidden" name="report-customer" value="<?php echo $row['CUSTOMER_ID']; ?>">
    <div class="form-style">
        <input type="name" name="fullName" id="fullName" value="<?php echo $row['NAME']; ?>"
            placeholder="অভিযোগকারীর পুরো নাম লিখুন" disabled>
    </div>
    <div class="form-style">
        <input type="number" value="0<?php echo $row['MOBAIL']; ?>" id="mobail"
            placeholder="অভিযোগকারীর মোবাইল নাম্বার লিখুন" disabled>
    </div>
    <div class="form-style">
        <input type="number" value="<?php echo $row['CUSTOMER_ID']; ?>" id="customerId" disabled>
    </div>
    <div class="form-style">
        <textarea name="report" id="report" rows="5"
            placeholder="অভিযোগ লিখুনঃ লেখার নিয়ম -  প্রথমে আপনার সমস্যাটি লিখুন এর পর আপনি কার বাসার সাথে থাকেন যাকে আমরা সহজে চিনতে পারি। যেমন:- মসজিদ।"></textarea>
        <i class="fas fa-check-circle"></i>
        <i class="fas fa-exclamation-circle"></i>
        <small></small>
    </div>

    <div class="form-button">
        <button id="reportBtn" type="submit"><i class="far fa-paper-plane"></i> অভিযোগ করুন</button>
    </div>
</form>
<script>
$(document).ready(function() {
    $("#fullName").focus();
    $("#newReport").on('submit', function(event) {
        event.preventDefault();
        // FUNCTION CALL IN JAVASCRIPT CODE
        const data = $("#newReport").serialize();
        newReport(data);

    });
});
</script>
<?php
            }
        } else {
            echo "errorfound";
        }
    }
    function updateCustomer($data)
    {
        $customer_id = string($data['update_customer_id']);
        $sql = "SELECT `CUSTOMER_ID`,`BILL_%`,`MOBAIL`,`NID`,`EMAIL`,`LINE_STATUS`,`NAME`,`FATHER`,`MOTHER`,`VILLAGE`,`DATE_BIRTH`,`ACCOUNT`,`ADDED_BY`,`CREATE_DATE`,`UPDATE_DATE` FROM `customer` WHERE `CUSTOMER_ID`='$customer_id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) { ?>
<div class="modal-body">
    <div class="formItems">
        <div class="card">
            <div class="card-body">
                <div class="formStyle">
                    <form id="updateDataCustomer" method="POST">
                        <input type="hidden" name="customerUpdate_id" value="<?php echo $row['CUSTOMER_ID']; ?>">
                        <div class="form-style">
                            <input type="name" name="fullName" id="fullName" placeholder="কাস্টমারের পুরো নাম লিখুন"
                                value="<?php echo $row['NAME']; ?>">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <input type="name" name="fatherName" id="fatherName"
                                placeholder="কাস্টমারের পিতার নাম লিখুন" value="<?php echo $row['FATHER']; ?>">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <input type="name" name="motherName" id="motherName"
                                placeholder="কাস্টমারের মাতার নাম লিখুন" value="<?php echo $row['MOTHER']; ?>">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <input type="number" name="cus-mobail" id="mobail"
                                placeholder="কাস্টমারের মোবাইল নাম্বার লিখুন"
                                value="<?php echo "0" . $row['MOBAIL']; ?>">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <input type="number" name="nidNumber" id="nidNumber"
                                placeholder="কাস্টমারের এন.আই.ডি নাম্বার লিখুন"
                                value="<?php if ($row['NID'] !== '0') {
                                                                                                                                                            echo $row['NID'];
                                                                                                                                                        } ?>">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <input id="billc" value="<?php if ($row['BILL_%'] !== '0') {
                                                                            echo $row['BILL_%'];
                                                                        } ?>" name="bill_%" type="number"
                                placeholder="কাস্টমার বিল %">
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                        <div class="form-style">
                            <select name="customer_village" id="village">
                                <?php if ($row['VILLAGE']) {
                                                    $vlg_id = $row['VILLAGE'];
                                                    $sql1 = "SELECT `VILLAGE`,`VILLAGE_ID` FROM `village` WHERE `VILLAGE_ID`= '$vlg_id'";
                                                    $result1 = query($sql1);
                                                    if (rows($result1) > 0) {
                                                        while ($rowx = fetch($result1)) {

                                                            echo "<option value=" . $rowx['VILLAGE_ID'] . " selected>" . $rowx['VILLAGE'] . "</option>";
                                                        }
                                                    }
                                                }
                                                echo "<option disabled>গ্রাম নির্বাচন করুন</option>";
                                                include(A_FONT . DS . "village.php"); ?>
                            </select>
                            <i class="fas fa-check-circle"></i>
                            <i class="fas fa-exclamation-circle"></i>
                            <small></small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button id="update_Customer" type="button" class="btn btn-success"><i class="fas fa-edit"></i>
        Update</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>
<script>
$(document).ready(function() {
    $("#update_Customer").on('click', function(event) {
        event.preventDefault();
        updateCustumer();
    });

});
</script>
<?php
            }
        }
    }

    function customerModal($data)
    {
        $customer_id = string($data['customer_id']);
        $sql = "SELECT `CUSTOMER_ID`,`BILL_%`,`MOBAIL`,`NID`,`EMAIL`,`LINE_STATUS`,`NAME`,`FATHER`,`MOTHER`,`VILLAGE`,`DATE_BIRTH`,`ACCOUNT`,`ADDED_BY`,`CREATE_DATE`,`UPDATE_DATE` FROM `customer` WHERE `CUSTOMER_ID`='$customer_id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {

            ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-satellite"></i> Customer Profile
            Overview</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <div class="lineStatus">
                    <form id="lineStatus" method="POST">
                        <div class="lineStatusbtn">
                            <div class="activebtn">
                                <?php
                                                if ($row['LINE_STATUS'] === '1') {
                                                    echo '<button data-value=' . $row['CUSTOMER_ID'] . ' id="active" type="submit" class="btn btn-success">
                                                    <i class="fas fa-check"></i>
                                                    লাইন চালু আছে
                                                </button>';
                                                } else {
                                                    echo '<button data-value=' . $row['CUSTOMER_ID'] . ' id="inActive" type="submit" class="btn btn-danger">
                                                    <i class="fas fa-times"></i>
                                                লাইন বন্ধ আছে
                                                </button>';
                                                }
                                                ?>
                            </div>
                        </div>
                    </form>

                </div>

                <br>
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <tbody>
                            <tr>
                                <th>Customer Name</th>
                                <th style="text-transform: uppercase; color: green;"><?php echo $row['NAME']; ?></th>
                                <th>Customer ID</th>
                                <th><span style="color:red; font-weight:bold;"><?php echo $row['CUSTOMER_ID'];
                                                                                                if ($row['BILL_%'] !== '0') {
                                                                                                    echo " ( " . $row['BILL_%'] . "% )";
                                                                                                } ?></span>
                                </th>
                            </tr>
                            <tr>
                                <th>Father Name</th>
                                <td><?php echo $row['FATHER']; ?></td>
                                <th>Phone Number</th>
                                <th style="color:red; font-weight:bold;"><?php echo "0" . $row['MOBAIL']; ?></th>
                            </tr>
                            <tr>
                                <th>Mother Name</th>
                                <td><?php echo $row['MOTHER']; ?></td>
                                <th>Nid Number</th>
                                <th style="color: green;"><?php if ($row['NID'] !== '0') {
                                                                                echo $row['NID'];
                                                                            } ?></th>
                            </tr>
                            <?php
                                            if ($row['VILLAGE']) {
                                                $vlg_id = $row['VILLAGE'];
                                                $sql1 = "SELECT * FROM `village` WHERE `VILLAGE_ID`= '$vlg_id'";
                                                $result1 = query($sql1);
                                                if (rows($result1) > 0) {
                                                    while ($rowx = fetch($result1)) {
                                            ?>
                            <tr>
                                <th>Divition</th>
                                <td><?php echo $rowx['DIVISION']; ?></td>
                                <th>District</th>
                                <td><?php echo $rowx['ZILA']; ?></td>
                            </tr>
                            <tr>
                                <th>Upazila</th>
                                <td><?php echo $rowx['UPAZILA']; ?></td>
                                <th>Union</th>
                                <td><?php echo $rowx['UNION_NAME']; ?></td>

                            </tr>
                            <tr>
                                <th>Village</th>
                                <td colspan="3"><?php echo $rowx['VILLAGE'] . " (" . $rowx['POST_CODE'] . ")"; ?></td>
                            </tr>
                            <?php
                                                    }
                                                }
                                            }

                                            ?>
                            <tr>
                                <th>Account</th>
                                <th>
                                    <?php
                                                    if ($row['ACCOUNT'] === '1') {
                                                        echo '<span style="color:green;font-weight:bold;">Active</span>';
                                                    } else {
                                                        echo '<span style="color:red;font-weight:bold;">InActive</span>';
                                                    }
                                                    ?>
                                </th>
                                <th>Added By</th>
                                <th><?php echo admin_name($row['ADDED_BY']); ?></th>
                            </tr>
                            <tr>
                                <th>Create Date</th>
                                <th><?php echo dateTime("d-F-Y h:i a", $row['CREATE_DATE']); ?></th>
                                <th>Last Update</th>
                                <th><?php echo dateTime("d-F-Y h:i a", $row['UPDATE_DATE']); ?></th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button id="<?php echo $row['CUSTOMER_ID']; ?>" type="button" class="btn btn-danger"><i
            class="fas fa-trash-alt"></i>
        DELETE</button>
    <button id="<?php echo $row['CUSTOMER_ID']; ?>" type="button" class="btn btn-success editCustomer"><i
            class="fas fa-edit"></i>
        EDIT</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>
<script>
$(document).ready(function() {
    $("#lineStatus").on('submit', function(event) {
        event.preventDefault();
        lineStatus();
    });
    $(".editCustomer").on('click', function() {
        const customer_id = $(this).attr('id');

        customer_update_data(customer_id);
        // $("#customerUpdate").modal('show');
    });
});
</script>

<?php
            }
        }
    }
}

//========================================================================= =========================================================================== =================== VILLAGE SHOW DATA IN PHP CLASS ======================== =========================================================================== =========================================================================//
class VILLAGEDATA
{
    function village_data_show($data)
    {
        $v_id = string($data['village_Id']);

        $sql = "SELECT * FROM `village` WHERE `VILLAGE_ID`='$v_id'";
        $result = query($sql);
        if (rows($result) > 0) {
            $host = new HOST_ADMIN();
            while ($row = fetch($result)) { ?>

<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-wave-square"></i> Village
            Overview</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <tbody>
                            <tr>
                                <th>Divition</th>
                                <td><?php echo $row['DIVISION']; ?></td>
                            </tr>
                            <tr>
                                <th>District</th>
                                <td><?php echo $row['ZILA']; ?></td>
                            </tr>
                            <tr>
                                <th>Upazila</th>
                                <td><?php echo $row['UPAZILA']; ?></td>
                            </tr>
                            <tr>
                                <th>Union</th>
                                <td><?php echo $row['UNION_NAME']; ?></td>
                            </tr>
                            <tr>
                                <th>Village</th>
                                <th style="text-transform: uppercase; color: green;"><?php echo $row['VILLAGE']; ?>
                                </th>
                            </tr>
                            <tr>
                                <th>Post Code</th>
                                <td><?php echo $row['POST_CODE']; ?>
                                </td>
                            </tr>
                            <tr>
                                <th>Added By</th>
                                <td style="text-transform: uppercase; color: green;">
                                    <?php
                                                    if (empty($row['ADDED_BY'])) {
                                                    } else {
                                                        if ($host->thisAdmin($row['ADDED_BY']) === false) {
                                                            echo "";
                                                        } else {
                                                            echo $host->thisAdmin($row['ADDED_BY'])['NAME'];
                                                        }
                                                    }
                                                    ?>
                                </td>
                            </tr>
                            <tr>
                                <th>On Update</th>
                                <th title="<?php echo dateTime("d-F-Y", $row['DATE']); ?>">
                                    <?php echo dateTime("d-F-Y", $row['UPDATE_DATE']); ?>
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal-footer">
    <button id="<?php echo $row['VILLAGE_ID']; ?>" type="button" class="btn btn-danger deleteVillage"><i
            class="fas fa-trash-alt"></i>
        DELETE</button>
    <button id="<?php echo $row['VILLAGE_ID']; ?>" type="button" class="btn btn-success editVillage"><i
            class="fas fa-edit"></i>
        EDIT</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>
<script>
$(document).ready(function() {
    $(".editVillage").on('click', function() {
        const village_edit_show = $(this).attr('id');
        //const parent_edit_id = $("#" + village_edit_id);
        $.ajax({
            url: "../resources/templates/admin/back/showdata.php",
            method: "POST",
            data: {
                update_village_data: village_edit_show
            },
            beforeSend: function() {

            },
            success: function(data) {
                $("#villageUpdateData").html(data);
                $('#villageUpdate').modal('show');
            }
        });

    });
    $(".deleteVillage").on('click', function() {
        if (confirm("Are you sure?")) {
            const village_delete_id = $(this).attr('id');
            const parent_delete_id = $("#" + village_delete_id);

            $.ajax({
                url: "../resources/templates/admin/back/deletedata.php",
                method: "POST",
                data: {
                    village_delete_id: village_delete_id
                },
                beforeSend: function() {
                    $(".deleteVillage").attr('disabled', true);
                    $(".deleteVillage").html(
                        '<i class="fas fa-spinner fa-pulse"></i> অপেক্ষা করুন...');
                },
                success: function(data) {
                    $(".deleteVillage").attr('disabled', false);
                    $(".deleteVillage").html(
                        '<i class="fas fa-trash-alt"></i> DELETE');

                    if (data === 'success') {
                        alert("Village delete successfully");
                        parent_delete_id.parent().parent().remove();
                    } else {
                        alert(data);
                    }
                    $("#villageData").modal('hide');
                }
            });
        }

    });
});
</script>
<?php
            }
        } else {
            ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-circle"></i> No village in database</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<?php
        }
    }


    // EDIT DATA FUNCTION IN PHP

    function village_edit_data_show($data)
    {
        $v_id = string($data['update_village_data']);

        $sql = "SELECT * FROM `village` WHERE `VILLAGE_ID`='$v_id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) { ?>

<div class="modal-header">
    <h5 class="modal-title text"><i class="fas fa-wave-square"></i> Update Village</h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
<div class="modal-body">
    <div class="userForm">
        <div class="formItems">
            <div class="card">
                <div class="card-body">
                    <div class="formStyle">
                        <form id="updateVillage" method="POST">
                            <div class="form-style">
                                <select name="divition" id="divisions" onchange="division_list();">
                                    <option selected value="<?php echo $row['DIVISION']; ?>">
                                        <?php echo $row['DIVISION']; ?></option>
                                    <option value="Barishal">Barishal
                                    </option>
                                    <option value="Chattogram">Chattogram
                                    </option>
                                    <option value="Dhaka">Dhaka</option>
                                    <option value="Khulna">Khulna</option>
                                    <option value="Mymensingh">Mymensingh
                                    </option>
                                    <option value="Rajshahi">Rajshahi
                                    </option>
                                    <option value="Rangpur">Rangpur</option>
                                    <option value="Sylhet">Sylhet</option>
                                </select>
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-style">
                                <select name="district" id="distr" onchange="zilaList();">
                                    <option selected value="<?php echo $row['ZILA']; ?>">
                                        <?php echo $row['ZILA']; ?></option>
                                </select>
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-style">
                                <select name="upzila" id="polic_sta" onchange="upzilaList();">
                                    <option selected value="<?php echo $row['UPAZILA']; ?>">
                                        <?php echo $row['UPAZILA']; ?>
                                    </option>
                                </select>
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-style">
                                <select name="union" id="union_list">
                                    <option selected value="<?php echo $row['UNION_NAME']; ?>">
                                        <?php echo $row['UNION_NAME']; ?>
                                </select>
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-style">
                                <input type="text" name="village" id="village" value="<?php echo $row['VILLAGE']; ?>"
                                    placeholder="গ্রামের নাম লিখুন">
                                <i class="fas fa-check-circle"></i>
                                <i class="fas fa-exclamation-circle"></i>
                                <small></small>
                            </div>
                            <div class="form-style">
                                <input type="text" name="post_code" id="postCode"
                                    value="<?php echo $row['POST_CODE']; ?>" placeholder="পোষ্ট কোড লিখুন">
                            </div>
                            <input id="v_idx" type="hidden" name="village_update_id"
                                value="<?php echo $row['VILLAGE_ID']; ?>">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
            }
        } else { ?>
<div class="modal-header">
    <h5 class="modal-title text"><strong><i class="fas fa-exclamation-circle"></i> No village in database</strong>
    </h5>
    <div class="close" data-dismiss="modal" aria-label="Close" style="cursor: pointer;">
        <span aria-hidden="true"><i class="fas fa-times"></i></span>
    </div>
</div>
</script>
<?php
        } ?>
<div class="modal-footer">
    <button id="update_VILLAGE" type="button" class="btn btn-success"><i class="far fa-paper-plane"></i>
        আপডেট করুন</button>
    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times"></i>
        Close</button>
</div>
<script>
$(document).ready(function() {
    // VILLAGE UPDATE FUNCTION IN JAVASCRIPT
    $("#update_VILLAGE").on('click', function(event) {
        event.preventDefault();
        // FUNCTION CALL IN JAVASCRIPT CODE
        updateVillage();
    });
});
<?php
        } // Function braket
    } // VILLAGE UPDATE // CLASSS
            ?>