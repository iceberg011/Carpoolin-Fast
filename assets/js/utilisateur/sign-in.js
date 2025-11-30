function verif(){
    x = document.getElementById('email').value;


    p1 = x.indexOf("@");
    p2 = x.indexOf(".");
    if (p1==-1 || p2==-1 || p1>p2 ){
        console.log(x.length);
        alert("Invalid email");
        return false;
    }

    pass = document.getElementById('pass').value;
    if (pass.length === 0 || cpass.length === 0 || pass !== cpass) {
        alert("Invalid password or passwords do not match");
        return false;
    }
}