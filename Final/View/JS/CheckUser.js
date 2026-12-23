function CheckUser()
{
    let studentID = document.getElementById("studentID").value;
    let response = document.getElementById("userresponse");
    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            response.innerHTML = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.innerHTML = "Error" + this.responseText;
        }
    }
    xhttp.open("POST", "../../Controller/RegistrationController.php", false);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUser=1&studentID=" + encodeURIComponent(studentID));
}
