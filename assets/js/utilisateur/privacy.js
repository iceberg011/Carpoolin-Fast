document.addEventListener("DOMContentLoaded", function () {
    
  const toggleButton = document.getElementById('theme-toggle');
      const body = document.body;

      // Load saved theme from localStorage
      const savedTheme = localStorage.getItem('theme') || 'light';
      body.setAttribute('data-theme', savedTheme);
      updateToggleButton(savedTheme);

      if (toggleButton) {
        toggleButton.addEventListener('click', function() {
          const currentTheme = body.getAttribute('data-theme');
          const newTheme = currentTheme === 'light' ? 'dark' : 'light';
          body.setAttribute('data-theme', newTheme);
          localStorage.setItem('theme', newTheme);
          updateToggleButton(newTheme);
        });
      }
      function updateToggleButton(theme) {
        toggleButton.textContent = theme === 'light' ? 'Toggle Dark Mode' : 'Toggle Light Mode';
      }

  const form = document.getElementById("private");
  
    form.addEventListener("submit", function (event) {
        event.preventDefault();
        if (verif()) {
            form.submit();
        }
    });
    
    document.getElementById('last_pass').addEventListener("keyup", function () {
        verifierChampTexte1("last_pass");
    });
  
    document.getElementById('new').addEventListener("keyup", function () {
        verifierChampTexte2("new");
    });
  
    document.getElementById('conf').addEventListener("keyup", function () {
        verifierEmail("conf");
    });

  });
  
  function verif() {
    let isValid = true;
  
    document.querySelectorAll(".error").forEach(el => el.remove());
  
    if (!verifierChampTexte1("last_pass")) isValid = false;
    if (!verifierChampTexte1("new")) isValid = false;
    if (!verifierPass("conf")) isValid = false;
    return isValid;
  }
  
  function verifierChampTexte1(inputId) {
    let input = document.getElementById(inputId);
    let value = input.value.trim();
    if (value.length == 0) {
        showError(inputId, `Invalid`);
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
    let sec = document.getElementById('pass');
    let cpass = input.value.trim();
    if (pass.length == 0 || pass != cpass) {
        showError(inputId, "Invalid to confirm");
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
  



  const avatarInput = document.getElementById('avatarInput');
  const avatarPreview = document.getElementById('avatarPreview');

  avatarInput.addEventListener('change', function () {
    const file = avatarInput.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        avatarPreview.style.backgroundImage = url('${e.target.result}');
      };
      reader.readAsDataURL(file);
    }
  });




