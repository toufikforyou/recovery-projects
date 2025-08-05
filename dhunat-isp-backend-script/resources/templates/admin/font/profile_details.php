<?php
$sql = "SELECT `ADMIN_ID`,`MOBAIL`,`ADMIN`,`NAME`,`FATHER`,`MOTHER`,`VILLAGE`,`DATE_BIRTH`,`ACCOUNT`,`PROFILE`,`ADDED_BY`,`CREATE_DATE`,`UPDATE_DATE` FROM `admin` WHERE `ADMIN_ID`='$user_t'";
$result = query($sql);
if (rows($result) > 0) {
    while ($row = fetch($result)) {
?>

<div class="profile-section">
    <div class="bacground-img"
        style="background-image: linear-gradient(150deg, rgba(63, 174, 255, .3)15%, rgba(63, 174, 255, .3)70%, rgba(63, 174, 255, .3)94%), url(images/bacground_profile.jpeg);">
    </div>
    <div class="social-prof">
        <div class="wrapper">
            <img src="images/<?php echo $row['PROFILE']; ?>" alt="" class="user-profile" />
            <div class="name">
                <h3 style="text-transform:uppercase;"><?php echo $row['NAME']; ?></h3>
            </div>
            <p>I'm
                <?php
                        if ($row['ADMIN'] === '1' || $row['ADMIN'] === '2') {
                            echo "ADMIN";
                        } else if ($row['ADMIN'] === '3') {
                            echo "MODERATOR";
                        } else {
                            address("logout.php");
                        }
                        ?></p>
        </div>
    </div>
</div>
<div class="social-about">
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <tbody>
                <tr>
                    <td title="<?php echo admin_name($row['ADDED_BY']); ?>">Account ID</td>
                    <th style="color:green; font-weight:bold;">
                        <?php echo $row['ADMIN_ID']; ?>
                    </th>
                </tr>
                <tr>
                    <td>Phone Number</td>
                    <th style="color:green; font-weight:bold;"><?php echo "0" . $row['MOBAIL']; ?></td>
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
                        $v_id = $row['VILLAGE'];
                        $adrs_sql = "SELECT `VILLAGE_ID`,`DIVISION`,`ZILA`,`UPAZILA`,`UNION_NAME`,`VILLAGE`,`POST_CODE` FROM `address` WHERE `VILLAGE_ID` = '$v_id';";

                        $adrs_result = query($adrs_sql);
                        if (rows($adrs_result) > 0) {
                            while ($adrs_row = fetch($adrs_result)) {
                        ?>
                <tr>
                    <td>Divition</td>
                    <td><?php echo $adrs_row['DIVISION']; ?></td>
                </tr>
                <tr>
                    <td>District</td>
                    <td><?php echo $adrs_row['ZILA']; ?></td>
                </tr>
                <tr>
                    <td>Upazila</td>
                    <td><?php echo $adrs_row['UPAZILA']; ?></td>
                </tr>
                <tr>
                    <td>Union</td>
                    <td><?php echo $adrs_row['UNION_NAME']; ?></td>
                </tr>
                <tr>
                    <td>Village</td>
                    <td><?php echo $adrs_row['VILLAGE']; ?></td>
                </tr>
                <tr>
                    <td>Post Code</td>
                    <td><?php echo $adrs_row['POST_CODE']; ?></td>
                </tr>
                <?php
                            }
                        }
                        ?>
                <tr>
                    <td>Date of birth</td>
                    <td><?php
                                if ($row['DATE_BIRTH'] === '0000-00-00') {
                                } else {
                                    echo date("d-F-Y", strtotime($row['DATE_BIRTH']));
                                }
                                ?></td>
                </tr>
                <tr>
                    <td>Account</td>
                    <th style="color:forestgreen;font-weight:bold;">
                        <?php
                                if ($row['ACCOUNT'] === '1') {
                                    echo "Active";
                                } else if ($row['ACCOUNT'] === '2') {
                                    echo "InActive";
                                } else {
                                    address("logout.php");
                                }
                                ?>
                    </th>
                </tr>
                <tr>
                    <td>Last Update</td>
                    <td>
                        <?php
                                echo date("d-F-Y", strtotime($row['UPDATE_DATE']));
                                ?>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php
    }
} else {
    address("logout.php");
}
?>