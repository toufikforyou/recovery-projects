<div class="formStyle">
    <div class="table-responsive">
        <table id="dataTABLE" class="table table-striped table-bordered" style="width:100%">
            <thead>
                <tr class="table-primary">
                    <th>Customer Name</th>
                    <th>Mobail</th>
                    <th>Solved Date</th>
                    <th>Action</th>
                    <th>S/N</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT `success_report`.`ID`,`MOBAIL`,`NAME`,`CUSTOMER_ID`,`DATE`,`REPORT_ID`,`success_report`.`UPDATE_DATE` FROM `success_report` INNER JOIN `customer` ON `REPORT_ID`=`CUSTOMER_ID` ORDER BY `DATE` DESC";
                $result = query($sql);
                if (rows($result) > 0) {
                    $count = 0;
                    while ($row = fetch($result)) {
                        $count++;
                        echo '<tr>
                        <th style="text-align: left;">' . $row["NAME"] . '</th>
                        <td>0' . $row["MOBAIL"]. '</td>
                        <td>' . dateTime("d-M-Y",$row["UPDATE_DATE"]) . '</td>
                        <td><div id=' . $row["ID"] . ' class="link"><i class="fas fa-eye"></i></div></td>
                        <td>' . $count . '</td>
                        </tr>';
                    }
                } else {
                    echo '<tr><td colspan="5" style="color:red; font-weight: 600;">! No village in database</td></tr>';
                }

                ?>

            </tbody>
        </table>
    </div>
</div>