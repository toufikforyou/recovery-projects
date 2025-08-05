<div class="formStyle">
    <div class="table-responsive">
        <table id="dataTABLE" class="table table-striped table-bordered" style="width:100%">
            <thead>
                <tr class="table-primary">
                    <th>Full Name</th>
                    <th>Biller</th>
                    <th>Mobail</th>
                    <th>Action</th>
                    <th>S/N</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT `NAME`,`BILLER_ID`,`MOBAIL` FROM `biller`";
                $result = query($sql);
                if (rows($result) > 0) {
                    $count = 0;
                    while ($row = fetch($result)) {
                        $count++;


                        echo '<tr>
                        <th style="text-align: left;">' . $row["NAME"] . '</th>
                        <td>' . $row["BILLER_ID"] . '</td>
                        <td>0' . $row["MOBAIL"] . '</td>
                        <td><div data-id=' . $row["BILLER_ID"] . ' class="link"><i class="fas fa-eye"></i></div></td>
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