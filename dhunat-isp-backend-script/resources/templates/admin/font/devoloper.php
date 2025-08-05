<?php
if (!isset($_SESSION['user_t'])) {
    if (!isset($_COOKIE['user_t'])) {
        die();
    }
}
?>
<li style="background: #00a667;">
    <span style="color:white;"><strong>Web Developer</strong></span>
    <i style="color: white;text-align: center; display:none;" class="fas fa-ellipsis-h iconStyle"></i>
</li>
<a href="https://facebook.com/toufik080" target="_blank">
    <li><i class="fab fa-facebook iconStyle"></i><span>Facebook</span></li>
</a>
<a href="https://www.facebook.com/freelancertoufik" target="_blank">
    <li><i class="fab fa-facebook-f iconStyle"></i><span>Facebook Page</span></li>
</a>
<a href="https://twitter.com/freelancertoufi" target="_blank">
    <li><i class="fab fa-twitter iconStyle"></i><span>Twitter</span></li>
</a>
<a href="https://www.youtube.com/c/SSCBatch2020HorinathpurHighSchool" target="_blank">
    <li><i class="fab fa-youtube iconStyle"></i><span>Youtube</span></li>
</a>
<a href="https://www.linkedin.com/in/freelancertoufik/" target="_blank">
    <li><i class="fab fa-linkedin iconStyle"></i><span>Linkedin</span></li>
</a>