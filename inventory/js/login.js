const container = document.querySelector(".container"),
  pwShowHide = document.querySelectorAll(".showHidePw"),
  pwFields = document.querySelectorAll(".password");

pwShowHide.forEach(eye => {
  eye.addEventListener("click", () => {
    pwFields.forEach(pwFd => {
      if (pwFd.type ==="password") {
        pwFd.type = "text";

        pwShowHide.forEach(icon =>{
            icon.classList.replace("bi-eye-slash-fill", "bi-eye-fill");
        })
      } else { 
        pwFd.type = "password";

        pwShowHide.forEach(icon =>{
          icon.classList.replace("bi-eye-fill", "bi-eye-slash-fill");
      })
      }
    })
  })
})
