$(document).ready(function () {
    $("#regForm").submit(function () {
        let name = $("input[name='name']").val();
        let email = $("input[name='email']").val();
        let mobile = $("input[name='mobile']").val();

        if (name === "" || email === "" || mobile === "") {
            alert("Please fill all required fields!");
            return false;
        }

        return true;
    });
});
