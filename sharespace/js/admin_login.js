$(document).ready(function (){
    $("#admin-form").submit(function () {
        
        var username = $("#username").val();
        var password = $("#password").val();

        if (username != "admin" || password != "123") {

            $("#label-login").css("color","red");
            $("#label-login").text("Check Again");

            $("#label-username").css("color", "red");
            $("#username").css("border-color", "red");

            $("#label-password").css("color", "red");
            $("#password").css("border-color", "red");

            $("#btn-login").css("background-color", "red");

            return false;
        }

        else{

            return true;

        }

    });
});