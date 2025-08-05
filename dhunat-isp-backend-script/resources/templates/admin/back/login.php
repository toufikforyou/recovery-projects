<?php
require("../../../connection.php");

if (isset($_POST['username'])) {
    $login = new login();
    $login->loginChack($_POST);
}

// LOGIN CHACK FUNCTION CALL IN PHP
class login
{
    function loginChack($data)
    {
        $username = string($data['username']);
        $password = string($data['password']);

        $sql = "SELECT `ADMIN_ID`,`PASSWORD`,`MOBAIL`,`ACCOUNT` FROM `admin` WHERE `ADMIN_ID` = '$username' OR `MOBAIL` = '$username'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
                $uid = string($row['ADMIN_ID']);
                $account = string($row['ACCOUNT']);
                $pass = password_verify(md5(md5($password)), $row['PASSWORD']);
            }

            if ($account === '1') {

                $pass_sql = "SELECT `ADMIN_ID`,`PASSWORD` FROM `admin` WHERE `PASSWORD` = $pass";

                $result1 = query($pass_sql);
                if ($result1) {
                    $_SESSION['user_t'] = $uid;
                    if (isset($data['remember'])) {
                        $day30 = time() + (86400 * 30); // 30 days cookie set
                        if ($day30/*$_SERVER["HTTPS"]*/) {

                            setcookie("user_t", $uid, $day30, "/", "", true, false);
                        } else {
                            $day5 = time() + (86400 * 5); // 5 days cookie set
                            setcookie("user_t", $uid, $day5, "/", "", false, false);
                        }
                    } else {
                        $day1 = time() + (86400 * 1); // 1 days cookie set
                        setcookie("user_t", $uid, $day1, "/", "", false, false);
                    }
                    echo "success";
                } else {
                    echo "error_password";
                }
            } else {
                echo "account";
            }
        } else {
            echo "error_username";
        }
    }
}