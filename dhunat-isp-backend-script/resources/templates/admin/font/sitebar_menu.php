<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        die();
    }
}
?>
<section id="siteBarMenu">
    <div class="sitebar-item">
        <ul class="navigation-main">
            <li style="background: #00a667;">
                <span style="color:white;"><strong>Control Panel</strong></span>
                <i style="color: white;text-align: center; display:none;" class="fas fa-ellipsis-h iconStyle"></i>
            </li>


            <a href="index.php">
                <li>
                    <i class="fas fa-hourglass-half fa-spin iconStyle"></i><span>Dashboard</span>
                </li>
            </a>
            <li id="dishNETWORK" style="cursor:pointer;"><i class="fas fa-satellite iconStyle"></i><span>Dish
                    Network</span>
                <i style="float: right;" class="fas fa-chevron-down iconStyle"></i>
            </li>
            <div class="dishNETWORK" style="display:none;">
                <div class="side-bar-menu">
                    <ul>
                        <a href="new-customer.php">
                            <li id="dropdownList"><i class="fas fa-plus-circle iconStyle"></i><span>New
                                    Customer</span></li>
                        </a>
                        <a href="customer-online.php">
                            <li id="dropdownList"><i class="fab fa-pagelines iconStyle"></i><span>Register
                                    Customer</span>
                            </li>
                        </a>
                        <a href="customer-dish.php">
                            <li id="dropdownList"><i class="fas fa-users iconStyle"></i><span>All
                                    Customer</span>
                            </li>
                        </a>
                        <a href="payment-dish.php">
                            <li id="dropdownList"><i class="fas fa-file-invoice iconStyle"></i><span>Payment
                                    Now</span>
                            </li>
                        </a>
                    </ul>
                </div>
            </div>
            <li id="adminUSER" style="cursor:pointer;"><i
                    class="fas fa-users-cog iconStyle"></i><span>Administors</span>
                <i style="float: right;" class="fas fa-chevron-down iconStyle"></i>
            </li>
            <div class="adminUSER" style="display:none;">
                <div class="side-bar-menu">
                    <ul>
                        <a href="new-admin.php">
                            <li id="dropdownList"><i class="fas fa-plus-circle iconStyle"></i><span>New
                                    User</span></li>
                        </a>
                        <a href="admin.php">
                            <li id="dropdownList"><i class="fas fa-users-cog iconStyle"></i><span>All
                                    User</span></li>
                        </a>
                        <a href="history-fees.php">
                            <li id="dropdownList"><i class="fas fa-file-invoice iconStyle"></i><span>Debit and
                                    Credit</span>
                            </li>
                        </a>
                    </ul>
                </div>
            </div>
            <li id="billerUSER" style="cursor:pointer;">
                <i class="fas fa-user-friends iconStyle"></i>
                <span>Biller User</span>
                <i style="float: right;" class="fas fa-chevron-down iconStyle"></i>
            </li>
            <div class="billerUSER" style="display:none;">
                <div class="side-bar-menu">
                    <ul>
                        <a href="new-biller.php">
                            <li id="dropdownList"><i class="fas fa-plus-circle iconStyle"></i><span>New
                                    Biller</span></li>
                        </a>
                        <a href="biller.php">
                            <li id="dropdownList"><i class="fas fa-user-friends iconStyle"></i><span>All
                                    Biller</span></li>
                        </a>
                        <a href="payment-biller.php">
                            <li id="dropdownList"><i class="fas fa-history iconStyle"></i><span>Payment
                                    History</span>
                            </li>
                        </a>
                    </ul>
                </div>
            </div>
            <li id="newRecord" style="cursor:pointer;"><i class="fas fa-wave-square iconStyle"></i><span>Record</span>
                <i style="float: right;" class="fas fa-chevron-down iconStyle"></i>
            </li>
            <div class="newRecord" style="display:none;">
                <div class="side-bar-menu">
                    <ul>
                        <a href="new-record.php">
                            <li id="dropdownList"><i class="fas fa-plus-circle iconStyle"></i><span>New
                                    Record</span></li>
                        </a>
                        <a href="record.php">
                            <li id="dropdownList">
                                <i class="fas fa-wave-square iconStyle"></i>
                                <span>All Record</span>
                            </li>
                        </a>
                    </ul>
                </div>
            </div>
            <li id="reportNETWORK" style="cursor:pointer;">
                <i class="fas fa-exclamation-triangle iconStyle"></i>
                <span>Report Dish</span>
                <i style="float: right;" class="fas fa-chevron-down iconStyle"></i>
            </li>
            <div class="reportNETWORK" style="display:none;">
                <div class="side-bar-menu">
                    <ul>
                        <a href="new-report.php">
                            <li id="dropdownList"><i class="fas fa-plus-circle iconStyle"></i><span>New
                                    Report</span></li>
                        </a>
                        <a href="report.php">
                            <li id="dropdownList">
                                <i class="fas fa-exclamation-triangle iconStyle"></i>
                                <span>All Report</span>
                            </li>
                        </a>
                        <a href="report-history.php">
                            <li id="dropdownList">
                                <i class="fas fa-history iconStyle"></i>
                                <span>Report history</span>
                            </li>
                        </a>
                    </ul>
                </div>
            </div>
            <a href="tootls.php">
                <li>
                    <i class="fas fa-cog fa-pulse iconStyle"></i><span>Tools</span>
                </li>
            </a>
            <a href="contact-info.php">
                <li><i class="fas fa-envelope-open-text iconStyle"></i><span>Contact Info</span></li>
            </a>
            <li style="background: #00a667;">
                <span style="color:white;"><strong>Admin Account</strong></span>
                <i style="color: white;text-align: center; display:none;" class="fas fa-ellipsis-h iconStyle"></i>
            </li>

            <a href="profile.php">
                <li><i class="fas fa-user iconStyle"></i><span>My Profile</span></li>
            </a>

            <a href="edit-account.php">
                <li><i class="far fa-edit iconStyle"></i><span>Edit Account</span></li>
            </a>

            <a href="change-passcord.php">
                <li><i class="fas fa-key iconStyle"></i><span>Setting</span></li>
            </a>
            <div class="devoloper">
                <?php include(A_FONT . DS . "devoloper.php"); ?>
            </div>
        </ul>
    </div>
</section>