


document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("sign_up");

    form.addEventListener("submit", function (event) {
        event.preventDefault();
        if (verif()) {
            form.submit();
        }
    });
    
    document.getElementById('name').addEventListener("keyup", function () {
        verifierChampTexte1("name");
    });

    document.getElementById('last').addEventListener("keyup", function () {
        verifierChampTexte2("last");
    });

    document.getElementById('email').addEventListener("keyup", function () {
        verifierEmail("email");
    });

    document.getElementById('pass').addEventListener("keyup", function () {
        verifierPass("pass");
    });

    document.getElementById('cpass').addEventListener("keyup", function () {
        verifierPass2("cpass");
    });

    document.getElementById('phone').addEventListener("keyup", function () {
        verifierPhone("phone");
    });

    document.getElementById('rule').addEventListener("keyup", function () {
        verifiercheck("rule");
    });
});

function verif() {
    let isValid = true;

    document.querySelectorAll(".error").forEach(el => el.remove());

    if (!verifierChampTexte1("name")) isValid = false;
    if (!verifierChampTexte2("last")) isValid = false;
    if (!verifierEmail("email")) isValid = false;
    if (!verifierPass("pass")) isValid = false;
    if (!verifierPass2("cpass")) isValid = false;
    if (!verifierPhone("phone")) isValid = false;
    if (!verifiercheck("rule")) isValid = false;

    return isValid;
}

function verifierChampTexte1(inputId) {
    let input = document.getElementById(inputId);
    let value = input.value.trim();
    if (value.length == 0) {
        showError(inputId, `Invalid First name`);
        return false;
    } else {
        //showSuccess(inputId);
        removeMessage(inputId);
        return true;
    }
}

function verifierChampTexte2(inputId) {
    let input = document.getElementById(inputId);
    let value = input.value.trim();
    if (value.length == 0) {
        showError(inputId, `Invalid last name`);
        return false;
    } else {
        //showSuccess(inputId);
        removeMessage(inputId);
        return true;
    }
}

function verifierEmail(inputId) {
    let input = document.getElementById(inputId);
    let x = input.value.trim();
    p1 = x.indexOf("@");
    p2 = x.indexOf(".");
    if (p1==-1 || p2==-1 || p1>p2 ||x.length ==0) {
        showError(inputId, "Invalid E-mail");
        return false;
    } else {
        //showSuccess(inputId);
        removeMessage(inputId);
        return true;
    }
}

function verifierPass(inputId) {
    let input = document.getElementById(inputId);
    let pass = input.value.trim();
  
    if (pass.length == 0 ) {
        showError(inputId, "Invalid password");
        return false;
    } else {
        //showSuccess(inputId);
        removeMessage(inputId);
        return true;
    }
}


function verifierPass2(inputId) {
    let input = document.getElementById(inputId);
    let sec = document.getElementById('pass');
    let pass = input.value.trim();
    let cpass = sec.value.trim();
  
    if (cpass.length == 0 || pass != cpass) {
        showError(inputId, "The password not the same");
        return false;
    } else {
        //showSuccess(inputId);
        removeMessage(inputId);
        return true;
    }
}


function verifierPhone(inputId) {
    let input = document.getElementById(inputId);
    let x = input.value;
    if (x.length != 8 || isNaN(x)) {
        showError(inputId, "The phone Number must contains 8 digits");
        return false;
    } else {
        //showSuccess(inputId);
        removeMessage(inputId);
        return true;
    }
}

function verifiercheck(inputId) {
    let input = document.getElementById(inputId);

    if (!input.checked) {
        showError(inputId, "You must agree");
        return false;
    } else {
        //showSuccess(inputId);
        removeMessage(inputId);
        return true;
    }
}

function showError(inputId, message) {
    let input = document.getElementById(inputId);
    removeMessage(inputId);
    let errorElement = document.createElement("div");
    errorElement.className = "error";
    errorElement.style.color = "red";
    errorElement.textContent = message;
    input.parentNode.appendChild(errorElement); 
}


/*function showSuccess(inputId) {
    let input = document.getElementById(inputId);
    removeMessage(inputId);
    let successElement = document.createElement("div");
    successElement.className = "success";
    successElement.style.color = "green";
    successElement.textContent = "Correct";
    input.parentNode.appendChild(successElement);
}*/

function removeMessage(inputId) {
    let parent = document.getElementById(inputId).parentNode;
    let oldMessages = parent.querySelectorAll(".error");
    oldMessages.forEach(el => el.remove());
}
