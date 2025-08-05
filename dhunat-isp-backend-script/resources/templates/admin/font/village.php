<?php
$sql = "SELECT `VILLAGE_ID`,`VILLAGE` FROM `village` ORDER BY `VILLAGE_ID` ASC";
$result = query($sql);
if (rows($result) > 0) {
    while ($row = fetch($result)) {

        echo '<option value=' . $row["VILLAGE_ID"] . '>' . $row["VILLAGE"] . '</option>';
    }
} else {
    echo '<option disabled selected>কোন গ্রাম নেই</option>';
}