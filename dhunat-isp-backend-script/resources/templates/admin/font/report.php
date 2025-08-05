<div class="table-responsive">
    <table id="dataTABLE" class="table table-striped table-bordered">
        <thead>
            <tr class="table-primary">
                <th>Name</th>
                <th>Village</th>
                <th>Date</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "SELECT `report`.`ID`,`report`.`REPORT_ID`,`report`.`STATUS`,`report`.`DATE`,`customer`.`CUSTOMER_ID`,`customer`.`NAME`,`customer`.`VILLAGE`,`village`.`VILLAGE` FROM `report` INNER JOIN `customer` ON `report`.`REPORT_ID` = `customer`.`CUSTOMER_ID` INNER JOIN `village` ON `village`.`VILLAGE_ID`= `customer`.`VILLAGE`";

            $result = query($sql);
            if (rows($result) > 0) {

                while ($row = fetch($result)) {

                    if ($row['STATUS'] === 'Pending') {
                        $status = '<span style="color:red;">Pending</span>';
                    } elseif ($row['STATUS'] === 'Chacking') {
                        $status = '<span style="color:blue;">Chaking</span>';
                    } elseif ($row['STATUS'] === 'Success') {
                        $status = '<span style="color:green;">Solved</span>';
                    } else {
                        $status = $row['STATUS'];
                    }


                    echo '<tr>
<td style="text-align: left;">' . $row['NAME'] . '</td>
<td>' . $row['VILLAGE'] . '</td>
<td>' . dateTime("d-M h:i a", $row['DATE']) . '</td>
<td>' . $status . '</td>
<td>
    <div data-id="' . $row['ID'] . '" class="link">
        <i class="fas fa-eye"></i>
    </div>
</td>
</tr>';
                }
            } else {
                echo '<tr><td colspan="5" style="color:red; font-weight: 600;">! No report in database</td></tr>';
            }

            ?>
        </tbody>
    </table>
</div>