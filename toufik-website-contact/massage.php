<?php
if (isset($_POST['sent'])) {
  $fname = $_POST['f_name'];
  $lname = $_POST['l_name'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $massage = $_POST['massage'];

  $to = "01799192526";
  $token = "85ac7574f7e69c8ec09cff33175a75e0";
  $message = "$fname $lname.Phone N: $phone.Email: $email.
$massage";

  $url = "http://api.greenweb.com.bd/api.php?json";


  $data= array(
  'to'=>"$to",
  'message'=>"$message",
  'token'=>"$token"
  ); // Add parameters in key value
  $ch = curl_init(); // Initialize cURL
  curl_setopt($ch, CURLOPT_URL,$url);
  curl_setopt($ch, CURLOPT_ENCODING, '');
  curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  $smsresult = curl_exec($ch);

  header('location: index.php?sucsess');

}




?>
