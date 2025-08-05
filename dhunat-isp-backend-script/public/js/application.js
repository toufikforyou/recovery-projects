$(document).ready(function () {
// var url = '/your/url?x=hello';

// fetch(url)
// .then(function (response) {
//   return response.text();
// })
// .then(function (body) {
//   console.log(body);
// });

    // SITEBAR MENU
    $("#dishNETWORK").click(function () {
        $(".dishNETWORK").slideToggle("slow");
    });
    $("#adminUSER").click(function () {
        $(".adminUSER").slideToggle("slow");
    });
    $("#billerUSER").click(function () {
        $(".billerUSER").slideToggle("slow");
    });
    $("#reportNETWORK").click(function () {
        $(".reportNETWORK").slideToggle("slow");
    });
    $("#newRecord").click(function () {
        $(".newRecord").slideToggle("slow");
    });
    $(".responciveIcon").click(function () {
        $(".profile").toggleClass("profile-block");
        $("#siteBarMenu").toggleClass("display-block");
        $("#contentBody").toggleClass("content-top");
    });
});
