<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        die();
    }
}

$sql = "SELECT `ADMIN_ID`,`NAME`,`PROFILE`,`ACCOUNT` FROM `admin` WHERE `ADMIN_ID` = '$user_t' AND `ACCOUNT` = '1'";
$result = query($sql);
if (rows($result) > 0) {
    $row = fetch($result);
} else {
    address("logout.php");
}

?>
<header id="topMenu">
    <div class="header-digain">
        <div class="top-menu">
            <div class="companyLogo">
                <a href="index.php">
                    <img src="images/company logo.png" alt="COMPANY LOGO">
                </a>
            </div>
            <div class="responciveIcon">
                <i class="fas fa-align-justify"></i>
            </div>
            <div class="profile">
                <div class="admin-area">
                    <div class="admin-name">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" data-toggle="dropdown"
                            aria-haspopup="true" aria-expanded="false">
                            <div class="adminImage">
                                <img src="images/<?php echo $row['PROFILE']; ?>" alt="admin-photo">
                            </div>
                            <span><?php echo $row['NAME']; ?></span>
                            <i style="color:green;" class="fas fa-check-circle"></i>
                        </a>
                        <div class="dropdown-menu menuDropdown">
                            <a class="dropdown-item" href="profile.php">My Profile</a>
                            <a class="dropdown-item" href="edit-account.php">Edit Account</a>
                            <a class="dropdown-item" href="change-passcord.php">Change Password</a>
                            <a class="dropdown-item" href="logout.php">Log Out</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>