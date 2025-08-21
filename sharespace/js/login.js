$(document).ready(function () {
    
    $("#login-form").submit(function () {

        var Lemail = $("#Lemail").val();
        var Lpassword = $("#Lpassword").val();
        
        if (Lemail === "" || Lpassword === "") {
            $("#msg").text("Please fill all the fields");

            $("#btn-login").css("background-color", "red").css("color", "white");

            return false;
        }
        else {
            return true;
        }
    });

    $("#signup-form").submit(function () {

        var fname = $("#fname").val();
        var lname = $("#lname").val();
        var email =$("#email").val();
        var username = $("#username").val();
        var password = $("#password").val();
        var cnfpassword = $("#cnfpassword").val();

        if (fname === "" || lname === "" || email === "" || username === "" || password === "" || cnfpassword === "") {
            $("#msg").text("Please fill all the fields");
            $("#btn-signup").css("background-color", "red").css("color", "white");
            return false;
        }
        else {
            if (password != cnfpassword){
                $("#msg").text("Password Doesn't Match");
                $("#btn-signup").css("background-color", "red").css("color", "white");
                return false;
            }
            else{
                return true;
            }
        }
    });

});