<div class="card">
    <div class="card-body">
        <div class="formStyle">
            <div class="table-responsive">
                <table id="dataTABLE" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr class="table-primary">
                            <th>CUSTOMER NAME</th>
                            <th>NID</th>
                            <th>MOBAIL</th>
                            <th>ACTION</th>
                            <th>S/N</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT `ID`,`NAME`,`NID`,`MOBAIL` FROM `register_customer`";
                        $result = query($sql);
                        if (rows($result) > 0) {
                            $count = 0;
                            while ($row = fetch($result)) {
                                $count++;
                                echo '<tr>
                        <th>' . $row["NAME"] . '</th>
                        <td>' . $row["NID"]  . '</td>
                        <td>0' . $row["MOBAIL"] . '</td>
                        <td><div data-id=' . $row["ID"] . ' class="link"><i class="fas fa-eye"></i></div></td>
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
    </div>
</div>