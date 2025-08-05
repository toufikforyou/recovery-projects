<div class="formStyle">
    <div class="table-responsive">
        <table id="dataTABLE" class="table table-bordered border-primary">
            <thead>
                <tr>
                    <th>S/N</th>
                    <th>Village Name</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT `VILLAGE_ID`,`VILLAGE` FROM `village`";
                $result = query($sql);
                if (rows($result) > 0) {
                    $count = 0;
                    while ($row = fetch($result)) {
                        $count++;
                        echo '<tr><td>' . $count . '</td><td id="villageName" style="text-align: left;">' . $row["VILLAGE"] . '</td><td><div id=' . $row["VILLAGE_ID"] . ' class="link"><i class="fas fa-eye"></i></div></td></tr>';
                    }
                } else {
                    echo '<tr><td colspan="3" style="color:red; font-weight: 600;">! No village in database</td></tr>';
                }

                ?>
            </tbody>
        </table>
    </div>
</div>