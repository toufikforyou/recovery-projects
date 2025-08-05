<?php

function address($location)
{
    return header("location: $location");
}
function query($sql)
{
    global $connection;
    return mysqli_query($connection, $sql);
}
function connection($result)
{
    global $connection;
    if ($result === false) {
        return die("Database Connection Failed") . mysqli_error($connection);
    }
}
function string($string)
{
    global $connection;
    return mysqli_real_escape_string($connection, $string);
}
function fetch($result)
{
    return mysqli_fetch_assoc($result);
}
function arr($result)
{
    return mysqli_fetch_array($result);
}
function rows($result)
{
    return mysqli_num_rows($result);
}

function sms($unicode, $number, $msg)
{
    $url = "https://esms.mimsms.com/smsapi";
    $data = [
        "api_key" => "C200831561065305be7910.98731480",
        "type" => $unicode,
        "contacts" => $number,
        "senderid" => "8809612436196",
        "msg" => $msg,
    ];
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}
function email($from, $to, $subject, $massage)
{
    $header = "From:" . $from;
    if (mail($to, $subject, $massage, $header)) {
        return true;
    }
}
// Admin Name show in php
function admin_name($admin_id)
{
    if ($admin_id === '0') {
        return "অ্যাডমিন";
    } else {
        $sql = "SELECT `ADMIN_ID`,`NAME` FROM `admin` WHERE `ADMIN_ID` = '$admin_id'";
        $result = query($sql);
        if (rows($result) > 0) {
            while ($row = fetch($result)) {
                return $row['NAME'];
            }
        }
    }
}
// DATE FORMATING FUNCTION IN PHP
function dateTime($format, $time)
{
    return date("$format", strtotime($time));
}