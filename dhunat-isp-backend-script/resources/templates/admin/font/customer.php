<div class="formStyle">
    <div class="table-responsive">
        <table id="dataTABLE" class="table table-striped table-bordered" style="width:100%">
            <thead>
                <tr class="table-primary">
                    <th>Customer Name</th>
                    <th>Mobail</th>
                    <th>Village</th>
                    <th>Action</th>
                    <th>S/N</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT `NAME`,`VILLAGE`,`CUSTOMER_ID`,`MOBAIL` FROM `customer`";
                $result = query($sql);
                if (rows($result) > 0) {
                    $count = 0;
                    while ($row = fetch($result)) {
                        $count++;

                        $v_id = $row["VILLAGE"];
                        if ($v_id) {
                            $v_sql = "SELECT `VILLAGE_ID`,`VILLAGE` FROM `village` WHERE `VILLAGE_ID`='$v_id'";
                            $v_result = query($v_sql);
                            if (rows($v_result) > 0) {
                                $village = fetch($v_result)['VILLAGE'];
                            }
                        } else {
                            $village = "";
                        }
                        echo '<tr>
                        <th style="text-align: left;">' . $row["NAME"] . '</th>
                        <td>0' . $row["MOBAIL"] . '</td>
                        <td>' . $village . '</td>
                        <td><div id=' . $row["CUSTOMER_ID"] . ' class="link"><i class="fas fa-eye"></i></div></td>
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