<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        die();
    }
}
require_once("connection.php");
// SMS NOTIFICATION IN HOST ADMIN ANY QUERY IN PHP FUNCTION
class HOST_ADMIN
{
    // Host k sms send function
    function hostsms($sms)
    {
        $sql = "SELECT `ADMIN`,`NAME`,`MOBAIL` FROM `admin` WHERE `ADMIN` = '1'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
                $name = $row['NAME'];
                $mobail = $row['MOBAIL'];
                $massage = "হ্যালো $name, $sms";

                sms("unicode", $mobail, $massage);
            }
        } else {
            sms("text", "01799192526", "Hello Devoloper, Your create website isn't host admin please host a new admin");
        }
    }
    // Host k sms send function
    function hostchack($id)
    {
        $sql = "SELECT `ADMIN_ID`,`ADMIN` FROM `admin` WHERE `ADMIN_ID` = '$id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
                if ($row['ADMIN'] === '1' || $row['ADMIN'] === '2') {
                    return true;
                }
            }
        }
    }
    // THIS ADMIN INFORMATION IN PHP FUNCTION
    function thisAdmin($id)
    {
        $sql = "SELECT `ADMIN_ID`,`NAME`,`MOBAIL` FROM `admin` WHERE `ADMIN_ID` = '$id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
                return $row;
            }
        } else {
            return false;
        }
    }
    function checkdata($sql)
    {
        $result = query($sql);
        if (rows($result) < 2) {
            return true;
        }
    }
}

//THIS IS DATABASE TABLE CLASS
//THIS IS DATABASE TABLE CLASS
//THIS IS DATABASE TABLE CLASS
class DB_TABLE
{
    function rowfetch($sql)
    {
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
                return $row;
            }
        } else {
            return false;
        }
    }
}
// PATMENT AND OTHER IN PHP
// PATMENT AND OTHER IN PHP
// PATMENT AND OTHER IN PHP
class PAYMENT
{
    function paymentDish($data)
    {
        $table = new DB_TABLE();
        $host = new HOST_ADMIN();

        extract($_COOKIE);
        extract($_SESSION);
        // CODE IN
        $userId = string($data['payment_customer_id']);
        $payment = string($data['payment']);

        $sql = "SELECT `CUSTOMER_ID` FROM `customer` WHERE `CUSTOMER_ID`='$userId'";
        if (rows(query($sql)) > 0) {
            if (!rows(query("SELECT `CUSTOMER` FROM `customer_money` WHERE `CUSTOMER`='$userId'")) > 0) {

                $customerTable = $table->rowfetch("SELECT `NAME`,`MOBAIL` FROM `customer` WHERE `CUSTOMER_ID`='$userId' LIMIT 1");
                $fullName = $customerTable['NAME'];
                $mobail = $customerTable['MOBAIL'];

                if ($table->rowfetch("SELECT `TRXID` FROM `trxid` ORDER BY `ID` DESC LIMIT 1") !== false) {
                    $paymentTable = $table->rowfetch("SELECT `TRXID` FROM `trxid` ORDER BY `ID` DESC LIMIT 1");

                    $trxid = str_replace("DISH", "", $paymentTable['TRXID']);
                    $trxid += 1;
                    $trxid = "DISH" . $trxid;
                } else {
                    $trxid = "DISH10000";
                }

                if ($host->thisAdmin($user_t)) {
                    $adminName = $host->thisAdmin($user_t)['NAME'];

                    $stertment = "INSERT INTO `trxid`(`TRXID`,`CUSTOMER`,`PAYMENT`,`OWNER_NAME`) VALUES('$trxid','$userId','$payment','$adminName')";

                    $pay = "INSERT INTO `customer_money`(`CUSTOMER`,`TRXID`,`NAME`,`MOBAIL`,`PAYMENT`,`OWNER`) VALUES ('$userId','$trxid','$fullName','$mobail','$payment','$adminName')";

                    if (query($pay) and query($stertment)) {
                        echo "success";
                    } else {
                        echo "error";
                    }
                }
            } else {
                if ($host->thisAdmin($user_t)) {
                    $adminName = $host->thisAdmin($user_t)['NAME'];

                    $customerTable = $table->rowfetch("SELECT `NAME`,`MOBAIL` FROM `customer` WHERE `CUSTOMER_ID`='$userId' LIMIT 1");
                    $fullName = $customerTable['NAME'];
                    $mobail = $customerTable['MOBAIL'];

                    $paymentTable = $table->rowfetch("SELECT `PAYMENT`,`TRXID` FROM `customer_money` WHERE `CUSTOMER`='$userId' LIMIT 1");

                    $newPayment = $payment + $paymentTable['PAYMENT'];

                    if ($table->rowfetch("SELECT `TRXID` FROM `trxid` ORDER BY `ID` DESC LIMIT 1") !== false) {
                        $paymentTable = $table->rowfetch("SELECT `TRXID` FROM `trxid` ORDER BY `ID` DESC LIMIT 1");

                        $trxid = str_replace("DISH", "", $paymentTable['TRXID']);
                        $trxid += 1;
                        $trxid = "DISH" . $trxid;
                    } else {
                        $trxid = "DISH10000";
                    }

                    $statment = "INSERT INTO `trxid`(`TRXID`,`CUSTOMER`,`PAYMENT`,`OWNER_NAME`) VALUES('$trxid','$userId','$payment','$adminName')";

                    $pay = "UPDATE `customer_money` SET `CUSTOMER`='$userId',`NAME`='$fullName',`MOBAIL`='$mobail',`PAYMENT`='$newPayment',`OWNER`='$adminName' WHERE `CUSTOMER`='$userId'";

                    if (query($pay) and query($statment)) {
                        echo "success";
                    } else {
                        echo "error";
                    }
                }
                // Update Payment
            }
        } else {
            echo "payment_error";
        }
    }
}



// ADMIN REGISTRATION AND OTHER IN PHP
// ADMIN REGISTRATION AND OTHER IN PHP
// ADMIN REGISTRATION AND OTHER IN PHP

class ADMINCLASS
{
    function adminmatch($data)
    {
        // CLASS OBJECT
        $adminHost = new ADMINCLASS();
        // CODE //
        $mobail = string($data['admin-mobail']);

        $sql = "SELECT `MOBAIL` FROM `admin` WHERE `MOBAIL` = '$mobail'";
        $result = query($sql);
        if (!rows($result) > 0) {
            $adminHost->admininsert($data);
        } else {
            echo "match_mobail";
        }
    }
    private function admininsert($data)
    {
        // CLASS OBJECT
        $adminHost = new HOST_ADMIN();
        $adminTable = new DB_TABLE();
        // CODE //
        extract($_COOKIE);
        extract($_SESSION);

        if ($adminHost->thisAdmin($user_t)) {
            $adminName = $adminHost->thisAdmin($user_t)['NAME'];
        }

        $sql = "SELECT `ADMIN_ID` FROM `admin` ORDER BY `ADMIN_ID` DESC";

        if ($adminTable->rowfetch($sql)) {
            $admin_id = $adminTable->rowfetch($sql)['ADMIN_ID'] + 1;
        } else {
            $admin_id = "100000";
        }

        $name = string($data['full-name']);
        $mobail = string($data['admin-mobail']);
        $pass = string($data['password']);
        $cfm_password = string($data['cfm-password']);
        if ($pass === $cfm_password) {
            $password = password_hash(md5(md5($pass)), PASSWORD_DEFAULT);

            $insert_sql = "INSERT INTO `admin`(`ADMIN_ID`,`MOBAIL`,`NAME`,`PASSWORD`,`ADMIN`,`ADDED_BY`) VALUES('$admin_id','$mobail','$name','$password','3','$user_t')";

            if (query($insert_sql)) {
                if ($adminHost->hostchack($user_t) === true) {
                    if ($adminHost->thisAdmin($user_t)) {
                        $mobail = "0" . $adminHost->thisAdmin($user_t)['MOBAIL'];

                        sms("unicode", $mobail, "$name এই মডেরেটর রেজিষ্টেশন সফল হয়েছে। তার মডেরেটর আইডি- $admin_id.");
                    }
                } else {
                    $adminHost->hostsms("আপনার ওয়েবসাইটে $name মডেরেটর হিসেবে যোগ হয়েছে। আপনি যদি তাকে না জানেন তাহলে অ্যাকান্ট হ্যাক হতে পারে। তার মডেরেটর আইডি- $admin_id. তাকে যোগ করেছেন:- $adminName");
                }

                sms("unicode", $mobail, "স্বাগতম $name, ডিস নেটওয়ার্কে আপনার ওয়েব কন্টল রেজিষ্টেশন সফল হয়েছে। আপনার মডেরেটর আইডি- $admin_id. আপনাকে যোগ করেছেন:- $adminName");

                echo "insert_success";
            } else {
                echo "insert_error";
            }
        } else {
            echo "error_password";
        }
    }

    //update admin account
    function admin_update_data($data)
    {
        // CLASS OBJECT
        $admin_updateHost = new HOST_ADMIN();
        // CODE //

        extract($_COOKIE);
        extract($_SESSION);
        if ($admin_updateHost->hostchack($user_t) === true) {
            $admin_id = string($data['admin-update-id']);
            $fullName = string($data['full-name']);
            $fatherName = string($data['father-name']);
            $motherName = string($data['mother-name']);
            $admin_mobail = string($data['mobailNumber']);
            $account = string($data['account']);

            $match = "SELECT `MOBAIL` FROM `admin` WHERE `MOBAIL`='$admin_mobail'";

            if ($admin_updateHost->checkdata($match) === true) {

                if ($admin_id !== '') {
                    $sql = "UPDATE `admin` SET `NAME`='$fullName',`FATHER`='$fatherName',`MOTHER`='$motherName',`MOBAIL`='$admin_mobail',`ACCOUNT`='$account' WHERE `ADMIN_ID`='$admin_id'";
                    if (query($sql)) {
                        echo "success";
                    } else {
                        echo "error";
                    }
                } else {
                    echo "error";
                }
            } else {
                echo "match";
            }
        } else {
            echo "only";
        }
    }
}

// BILLER REGISTRATION AND OTHER IN PHP
// BILLER REGISTRATION AND OTHER IN PHP
// BILLER REGISTRATION AND OTHER IN PHP

class BILLERCLASS
{
    function biller_update_data($data)
    {
        // CLASS OBJECT
        $biller_updateHost = new HOST_ADMIN();
        $billerTable = new DB_TABLE;
        // CODE //
        extract($_COOKIE);
        extract($_SESSION);

        if ($biller_updateHost->hostchack($user_t) === true) {
            $biller_id = string($data['biller-update-id']);
            $fullName = string($data['full-name']);
            $fatherName = string($data['father-name']);
            $motherName = string($data['mother-name']);
            $biller_mobail = string($data['mobailNumber']);
            $account = string($data['account']);

            $match = "SELECT `MOBAIL` FROM `biller` WHERE `MOBAIL`='$biller_mobail'";

            if ($biller_updateHost->checkdata($match) === true) {

                if ($biller_id !== '') {
                    $accessBiller = "DELETE FROM `biller_access` WHERE `BILLER_ID`='$biller_id'";
                    if (query($accessBiller)) {
                        $sql = "UPDATE `biller` SET `NAME`='$fullName',`FATHER`='$fatherName',`MOTHER`='$motherName',`MOBAIL`='$biller_mobail',`ACCOUNT`='$account' WHERE `BILLER_ID`='$biller_id'";

                        if (isset($data['village'])) {
                            $village = $data['village'];
                            foreach ($village as $vlg) {
                                $vlg = string($vlg);

                                $sqlvlg = "SELECT `VILLAGE_ID`,`VILLAGE` FROM `village` WHERE `VILLAGE_ID`='$vlg'";
                                $sqladminName = "SELECT `ADMIN_ID`,`NAME` FROM `admin` WHERE `ADMIN_ID`='$user_t'";

                                if ($billerTable->rowfetch($sqlvlg)) {
                                    $villageName = $billerTable->rowfetch($sqlvlg)['VILLAGE'];
                                } else {
                                    $villageName = 0;
                                }
                                if ($billerTable->rowfetch($sqladminName)) {
                                    $adminName = $billerTable->rowfetch($sqladminName)['NAME'];
                                } else {
                                    $adminName = 0;
                                }

                                $vlg_insert = "INSERT INTO `biller_access`(`VILLAGE_ID`,`VILLAGE`,`BILLER_ID`,`ADDED_BY`,`ADDED_NAME`) VALUES('$vlg','$villageName','$biller_id','$user_t','$adminName')";

                                query($vlg_insert);
                            }
                        }
                        if (query($sql)) {

                            echo "success";
                        } else {
                            echo "error";
                        }
                    } else {
                        echo "error";
                    }
                } else {
                    echo "match";
                }
            }
        }
    }

    // NEW BILLER REGISTRATION IN PHP FUNCTION
    function billermatch($data)
    {
        // CLASS OBJECT
        $billerInsert = new BILLERCLASS();
        // CODE //
        $mobail = string($data['biller-mobail']);

        $sql = "SELECT `MOBAIL` FROM `biller` WHERE `MOBAIL` = '$mobail'";
        $result = query($sql);
        if (!rows($result) > 0) {
            $billerInsert->billerinsert($data);
        } else {
            echo "match_mobail";
        }
    }

    // NEW BILLER INSERT FUNCTION IN PHP
    private function billerinsert($data)
    {
        // CLASS OBJECT
        $billerHost = new HOST_ADMIN();
        $billerTable = new DB_TABLE();
        // CODE //
        extract($_COOKIE);
        extract($_SESSION);

        if ($billerHost->thisAdmin($user_t)) {
            $adminName = $billerHost->thisAdmin($user_t)['NAME'];
        }
        $sql = "SELECT `BILLER_ID` FROM `biller` ORDER BY `BILLER_ID` DESC";
        if ($billerTable->rowfetch($sql)) {
            $biller_id = $billerTable->rowfetch($sql)['BILLER_ID'] + 1;
        } else {
            $biller_id = "10000";
        }

        $name = string($data['full-name']);
        $mobail = string($data['biller-mobail']);
        $pass = string($data['password']);
        $cfm_password = string($data['cfm-password']);

        if ($pass === $cfm_password) {
            $password = password_hash(md5(md5($pass)), PASSWORD_DEFAULT);
            $insert_sql = "INSERT INTO `biller`(`BILLER_ID`,`MOBAIL`,`NAME`,`PASSWORD`,`BILLER`,`ADDED_BY`) VALUES('$biller_id','$mobail','$name','$password','2','$user_t')";

            if (query($insert_sql)) {
                if ($billerHost->hostchack($user_t) === true) {
                    if ($billerHost->thisAdmin($user_t)) {
                        $mobail = "0" . $billerHost->thisAdmin($user_t)['MOBAIL'];

                        sms("unicode", $mobail, "$name এই বিলার রেজিষ্টেশন সফল হয়েছে। তার বিলার আইডি- $biller_id.");
                    }
                } else {
                    $billerHost->hostsms("আপনার ওয়েবসাইটে $name বিলার হিসেবে যোগ হয়েছে। আপনি যদি তাকে না জানেন তাহলে অ্যাকান্ট হ্যাক হতে পারে। তার বিলার আইডি- $biller_id. তাকে যোগ করেছেন:- $adminName");
                }

                sms("unicode", $mobail, "স্বাগতম $name, ডিস নেটওয়ার্কে আপনাকে বিলারে সংযুক্ত করা হয়েছে। আপনার বিলার আইডি- $biller_id. আপনাকে যোগ করেছেন:- $adminName");

                echo "insert_success";
            } else {
                echo "insert_error";
            }
        } else {
            echo "error_password";
        }
    }
}

// CUSTOMER REGISTRATION AND OTHER IN PHP CLASS
// CUSTOMER REGISTRATION AND OTHER IN PHP CLASS
// CUSTOMER REGISTRATION AND OTHER IN PHP CLASS
class CUSTOMERCLASS
{
    function registerCustomerDelete($data)
    {
        // // CLASS OBJECT
        $cstHost = new HOST_ADMIN();
        $cstTable = new DB_TABLE();

        extract($_COOKIE);
        extract($_SESSION);

        print_r($data);
    }

    function chackReport($data)
    {
        // // CLASS OBJECT
        $cstHost = new HOST_ADMIN();
        $cstTable = new DB_TABLE();

        extract($_COOKIE);
        extract($_SESSION);

        $report_id = string($data['checkReport']);

        if ($cstHost->hostchack($user_t) === true) {
            $sql = "UPDATE `report` SET `STATUS`='Chacking' WHERE `ID`='$report_id'";
            if (query($sql)) {
                echo "success";
            } else {
                echo "error";
            }
        }
    }
    function solvedReport($data)
    {
        // // CLASS OBJECT
        $cstHost = new HOST_ADMIN();
        $cstData = new CUSTOMERCLASS();

        extract($_COOKIE);
        extract($_SESSION);
        //code
        if ($cstHost->hostchack($user_t) === true) {
            $report_id = string($data['solvedReport']);

            if ($cstHost->thisAdmin($user_t)) {
                $adminName = $cstHost->thisAdmin($user_t)['NAME'];
            }

            $sql = "SELECT * FROM `report` WHERE `ID`='$report_id' LIMIT 1";
            $result = query($sql);
            if (rows($result) > 0) {
                while ($row = fetch($result)) {
                    $userId = $row['REPORT_ID'];
                    $report = $row['REPORT'];
                    $date = $row['DATE'];

                    $sql2 = "INSERT INTO `success_report`(`REPORT_ID`,`STATUS`,`REPORT`,`ADDED_BY`,`OWNER`,`DATE`) VALUES('$userId','Success','$report','$user_t','$adminName','$date')";

                    $cstData->reportInsertAndDelete($sql2, $report_id);
                }
            } else {
                echo "error";
            }
        }
    }
    private function reportInsertAndDelete($sql, $report_id)
    {
        if (query($sql)) {
            $sqlDelete = "DELETE FROM `report` WHERE `ID`='$report_id'";
            if (query($sqlDelete)) {
                echo "success";
            }
        } else {
            echo "error2";
        }
    }
    function reportmatch($data)
    {
        // // CLASS OBJECT
        $reportInsert = new CUSTOMERCLASS();
        $reportRow = new DB_TABLE();
        // CODE
        $username = string($data['report-customer']);
        $sql = "SELECT `DATE`,`REPORT_ID` FROM `report` WHERE `REPORT_ID` = '$username' ORDER BY `REPORT_ID` DESC LIMIT 1";
        $result = query($sql);
        if (rows($result) > 0) {
            $dateData = fetch($result)['DATE'];
            $dateDatabase = dateTime("d", $dateData);
            $date = date("d", time());
            if ($dateDatabase !== $date) {
                $reportInsert->insertReport($data);
            } else {
                echo "match_report";
            }
        } else {
            $reportInsert->insertReport($data);
        }
    }
    private function insertReport($data)
    {
        // CLASS OBJECT
        $cstHost = new HOST_ADMIN();
        $cstTable = new DB_TABLE();

        extract($_COOKIE);
        extract($_SESSION);

        $cus_id = string($data['report-customer']);
        $report = string($data['report']);

        if ($cstHost->thisAdmin($user_t)) {
            $adminName = $cstHost->thisAdmin($user_t)['NAME'];
        }

        if ($cus_id) {
            $report_insert = "INSERT INTO `report`(`REPORT_ID`,`REPORT`,`ADDED_BY`,`OWNER`) VALUES('$cus_id','$report','$user_t','$adminName')";

            if (query($report_insert)) {
                echo "insert_success";
            } else {
                echo "insert_error";
            }
        }
    }
    // NEW CUSTOMER REGISTRATION IN PHP FUNCTION
    function cstmatch($data)
    {
        // CLASS OBJECT
        $customerInsert = new CUSTOMERCLASS();
        // CODE //
        $mobail = string($data['customer-mobail']);

        $sql = "SELECT `MOBAIL` FROM `customer` WHERE `MOBAIL` = '$mobail'";
        $result = query($sql);
        if (!rows($result) > 0) {
            $customerInsert->cstInsert($data);
        } else {
            echo "match_mobail";
        }
    }
    private function cstInsert($data)
    {
        // CLASS OBJECT
        $cstHost = new HOST_ADMIN();
        $cstTable = new DB_TABLE();
        // CODE //
        extract($_COOKIE);
        extract($_SESSION);

        if ($cstHost->thisAdmin($user_t)) {
            $adminName = $cstHost->thisAdmin($user_t)['NAME'];
        }
        $sql = "SELECT `CUSTOMER_ID` FROM `customer` ORDER BY `CUSTOMER_ID` DESC";
        if ($cstTable->rowfetch($sql)) {
            $cst_id = $cstTable->rowfetch($sql)['CUSTOMER_ID'] + 1;
        } else {
            $cst_id = "100";
        }

        $name = string($data['fullName']);
        $mobail = string($data['customer-mobail']);
        $father = string($data['fatherName']);
        $nid_number = string($data['nidNumber']);
        $village = string($data['cstVillage']);
        if ($mobail) {
            $cus_insert = "INSERT INTO `customer`(`CUSTOMER_ID`,`MOBAIL`,`NID`,`NAME`,`FATHER`,`VILLAGE`,`ADDED_BY`) VALUES('$cst_id','$mobail','$nid_number','$name','$father','$village','$user_t')";
            if ($cstHost->hostchack($user_t) === true) {
                if (query($cus_insert)) {
                    if ($cstHost->thisAdmin($user_t)) {
                        $mobail = "0" . $cstHost->thisAdmin($user_t)['MOBAIL'];

                        sms("unicode", $mobail, "$name এই কাস্টুমার রেজিষ্টেশন সফল হয়েছে। তার কাস্টুমার আইডি- $cst_id.");
                    } else {
                        $cstHost->hostsms("আপনার ওয়েবসাইটে $name কাস্টুমার হিসেবে যোগ হয়েছে। আপনি যদি তাকে না জানেন তাহলে অ্যাকান্ট হ্যাক হতে পারে। তার বিলার আইডি- $cst_id. তাকে যোগ করেছেন:- $adminName");
                    }
                    sms("unicode", $mobail, "স্বাগতম $name, ডিস নেটওয়ার্কে আপনাকে সংযুক্ত করা হয়েছে। আপনার গ্রাহক আইডি- $cst_id. আপনাকে যোগ করেছেন:- $adminName");
                    echo "insert_success";
                } else {
                    echo "insert_error";
                }
            }
        }
    }
    function update_customer($data)
    {
        // CLASS OBJECT
        $cst_updateHost = new HOST_ADMIN();
        // CODE //

        extract($_COOKIE);
        extract($_SESSION);
        if ($cst_updateHost->hostchack($user_t) === true) {
            $cst_id = string($data['customerUpdate_id']);
            $fullName = string($data['fullName']);
            $fatherName = string($data['fatherName']);
            $motherName = string($data['motherName']);
            $cus_mobail = string($data['cus-mobail']);
            $nidNumber = string($data['nidNumber']);
            $bill_cus = string($data['bill_%']);
            $cst_village = string($data['customer_village']);


            if ($cst_id !== '') {
                $sql = "UPDATE `customer` SET `NAME`='$fullName',`FATHER`='$fatherName',`MOTHER`='$motherName',`MOBAIL`='$cus_mobail',`NID`='$nidNumber',`BILL_%`='$bill_cus',`VILLAGE`='$cst_village' WHERE `CUSTOMER_ID`='$cst_id'";
                if (query($sql)) {
                    echo "success";
                } else {
                    echo "error";
                }
            } else {
                echo "error";
            }
        } else {
            echo "only";
        }
    }

    function line_status($data)
    {
        $cus_id = string($data['cus_id']);
        $line_status = string($data['line_status']);
        if ($line_status === 'active') {
            $sql = "UPDATE `customer` SET `LINE_STATUS`='2' WHERE `CUSTOMER_ID`='$cus_id'";
        } else if ($line_status === 'inActive') {
            $sql = "UPDATE `customer` SET `LINE_STATUS`='1' WHERE `CUSTOMER_ID`='$cus_id'";
        }

        $result = query($sql);
        if ($result) {
            sleep(1);
            return true;
        } else {
            return false;
        }
    }
}




class VILLAGECLASS
{
    // NEW VILLAGE REGISTRATION IN PHP FUNCTION
    function villagematch($data)
    {
        // CLASS OBJECT
        $vlgReg = new VILLAGECLASS();
        // CODE //
        $village = string($data['village']);

        $sql = "SELECT `VILLAGE` FROM `village` WHERE `VILLAGE` = '$village'";
        $result = query($sql);
        if (!rows($result) > 0) {
            $vlgReg->villageinsert($data);
        } else {
            echo "match_village";
        }
    }
    // NEW VILLAGE REGISTRATION IN PHP FUNCTION

    private function villageinsert($data)
    {
        // CLASS OBJECT
        $villageHost = new HOST_ADMIN();
        $villageTable = new DB_TABLE();
        // CODE //
        extract($_COOKIE);
        extract($_SESSION);

        if ($villageHost->thisAdmin($user_t)) {
            $adminName = $villageHost->thisAdmin($user_t)['NAME'];
            $mobail = $villageHost->thisAdmin($user_t)['MOBAIL'];
        }
        $sql = "SELECT `VILLAGE_ID` FROM `village` ORDER BY `VILLAGE_ID` DESC";
        if ($villageTable->rowfetch($sql)) {
            $village_id = $villageTable->rowfetch($sql)['VILLAGE_ID'] + 1;
        } else {
            $village_id = "1000";
        }
        $division = string($data['divition']);
        $zila = string($data['district']);
        $upzila = string($data['upzila']);
        $union = string($data['union']);
        $post_code = string($data['post_code']);
        $village = string($data['village']);

        $insert_sql = "INSERT INTO `village`(`VILLAGE_ID`,`VILLAGE`,`POST_CODE`,`DIVISION`,`ZILA`,`UPAZILA`,`UNION_NAME`,`ADDED_BY`) VALUES('$village_id','$village','$post_code','$division','$zila','$upzila','$union','$user_t')";

        if (query($insert_sql)) {

            if ($villageHost->hostchack($user_t) === true) {
                if ($villageHost->thisAdmin($user_t)) {
                    $mobail = "0" . $villageHost->thisAdmin($user_t)['MOBAIL'];

                    sms("unicode", $mobail, "$village এই গ্রাম রেজিষ্টেশন সফল হয়েছে। গ্রাম আইডি- $village_id.");
                }
            } else {
                $villageHost->hostsms("আপনার ওয়েবসাইটে $village গ্রাম যোগ করা হয়েছে। আপনি যদি না জানেন তাহলে অ্যাকান্ট হ্যাক হতে পারে। তার গ্রাম আইডি- $village_id. এটি যোগ করেছেন:- $adminName");
            }

            $sms = "'$village' নামে একটি নতুন গ্রাম রেজিষ্টেশন হয়েছে। গ্রামের কোড নং- $village_id. গ্রাম রেজিষ্টেশন করেছেন:- $adminName";

            sms("unicode", $mobail, $sms);

            echo "success";
        } else {
            echo "error";
        }
    }
    // VILLAGE UPDATE FUNCTION IN PHP
    function village_update_data($data)
    {
        // CLASS OBJECT
        $vlg_updateHost = new HOST_ADMIN();
        // CODE //

        extract($_COOKIE);
        extract($_SESSION);
        if ($vlg_updateHost->hostchack($user_t) === true) {

            $v_id = string($data['village_update_id']);
            $divition = string($data['divition']);
            $district = string($data['district']);
            $upzila = string($data['upzila']);
            $union = string($data['union']);
            $village = string($data['village']);
            $post_code = string($data['post_code']);

            $sqlmatch = "SELECT `VILLAGE`,`VILLAGE_ID` FROM `village` WHERE `VILLAGE`='$village'";
            $result = query($sqlmatch);
            if (rows($result) > 0) {
                echo "match";
            } else {
                $sql = "UPDATE `village` SET `DIVISION`='$divition',`ZILA`='$district',`UPAZILA`='$upzila',`UNION_NAME`='$union',`POST_CODE`='$post_code',`VILLAGE`='$village',`ADDED_BY`='$user_t' WHERE `VILLAGE_ID`='$v_id'";
                if (query($sql)) {
                    if ($vlg_updateHost->thisAdmin($user_t)) {
                        $mobail = "0" . $vlg_updateHost->thisAdmin($user_t)['MOBAIL'];

                        sms("unicode", $mobail, "গ্রাম আইডি- $v_id. $village এই গ্রামের নাম পরিবর্তন করা সফল হয়েছে।");
                    }
                    echo $village;
                } else {
                    echo "error";
                }
            }
        } else {
            echo "only";
        }
    }
    // VILLAGE DELETE FUNCTION IN PHP
    function onedeletedata($tableName, $where, $data)
    {
        // CLASS OBJECT
        $villgeDelete = new HOST_ADMIN();
        // CODE //
        extract($_COOKIE);
        extract($_SESSION);
        if ($villgeDelete->hostchack($user_t) === true) {

            $sql = "SELECT `VILLAGE`,`VILLAGE_ID` FROM `village` WHERE `VILLAGE_ID`='$data'";
            $result = query($sql);
            if (rows($result) > 0) {
                while ($row = fetch($result)) {
                    $name = $row['VILLAGE'];
                    $village_id = $row['VILLAGE_ID'];
                    $adminName = $villgeDelete->thisAdmin($user_t)['NAME'];

                    $sql = "DELETE FROM `$tableName` WHERE `$where`='$data'";
                    if (query($sql)) {
                        $mobail = "0" . $villgeDelete->thisAdmin($user_t)['MOBAIL'];

                        sms("unicode", $mobail, "$name গ্রামটি ডিলিট সফল হয়েছে।");

                        $villgeDelete->hostsms("$name গ্রামটি ডিলিট করা হয়েছে। গ্রাম আইডি- $village_id. ডিলেট করেছেন- $adminName");

                        echo "success";
                    } else {
                        echo "Data delete error";
                    }
                }
            } else {
                echo "Not found this village";
            }
        } else {
            echo "You didn't this action";
        }
    }
}