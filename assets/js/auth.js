// Login page: switch between the login, register, forgot and reset forms.
function showAuth(formId) {
  ["loginForm", "registerForm", "forgotForm", "resetForm"].forEach(function (id) {
    let form = document.getElementById(id);
    form.classList.add("hidden");
    if (window.cqClearErrors) {
      window.cqClearErrors(form);
    }
  });
  document.getElementById(formId).classList.remove("hidden");
}

document.getElementById("toRegister").addEventListener("click", function () {
  showAuth("registerForm");
});

document.getElementById("toForgot").addEventListener("click", function () {
  showAuth("forgotForm");
});

document.querySelectorAll(".backToLogin").forEach(function (link) {
  link.addEventListener("click", function () {
    showAuth("loginForm");
  });
});
