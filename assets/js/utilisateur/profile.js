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

  document.getElementById('phone').addEventListener("keyup", function () {
      verifierPhone("phone");
  });

});

function verif() {
  let isValid = true;

  document.querySelectorAll(".error").forEach(el => el.remove());

  if (!verifierChampTexte1("name")) isValid = false;
  if (!verifierChampTexte2("last")) isValid = false;
  if (!verifierEmail("email")) isValid = false;
  if (!verifierPhone("phone")) isValid = false;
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

function showError(inputId, message) {
  let input = document.getElementById(inputId);
  removeMessage(inputId);
  let errorElement = document.createElement("div");
  errorElement.className = "error";
  errorElement.style.color = "red";
  errorElement.textContent = message;
  input.parentNode.appendChild(errorElement); 
}



function removeMessage(inputId) {
  let parent = document.getElementById(inputId).parentNode;
  let oldMessages = parent.querySelectorAll(".error");
  oldMessages.forEach(el => el.remove());
}


window.addEventListener('DOMContentLoaded', () => {
  const avatarInput = document.getElementById('avatarInput');
  const avatarPreview = document.getElementById('avatarPreview');
  const headerImageWrapper = document.getElementById('headerImageWrapper');
  const headerInput = document.getElementById('headerInput');
  const headerImage = document.getElementById('headerImage');

  avatarInput.addEventListener('change', function () {
    const file = avatarInput.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        avatarPreview.style.backgroundImage = `url('${e.target.result}')`;
      };
      reader.readAsDataURL(file);
    }
  });

  headerImageWrapper.addEventListener('click', () => {
    headerInput.click();
  });

  headerInput.addEventListener('change', function () {
    const file = headerInput.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        headerImage.style.backgroundImage = `url('${e.target.result}')`;
      };
      reader.readAsDataURL(file);
    }
  });
});