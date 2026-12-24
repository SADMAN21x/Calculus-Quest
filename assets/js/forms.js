// Browser-side checks for forms marked with data-validate.
// The server (models/Validator.php) checks everything again, so this is only for speed.
// An input chooses its rule with data-rule="name | email | password | confirm:otherId | select:message |
//                                            text:Label:min:max | nonempty:message | mobile"
(function () {
  function setError(input, message) {
    input.classList.add("errorBorder");
    input.classList.remove("successBorder");
    let group = input.closest(".form-group");
    let span = group ? group.querySelector(".error") : null;
    if (span) {
      span.textContent = message;
    }
  }

  function setOk(input) {
    input.classList.remove("errorBorder");
    input.classList.add("successBorder");
  }

  function clearAll(form) {
    form.querySelectorAll(".error").forEach(function (s) { s.textContent = ""; });
    form.querySelectorAll("input, select, textarea").forEach(function (f) {
      f.classList.remove("errorBorder");
      f.classList.remove("successBorder");
    });
  }

  let rules = {
    name: function (v) {
      v = v.trim();
      if (v === "") return "Name is required.";
      if (!/^[A-Za-z ]+$/.test(v)) return "Only letters and spaces are allowed.";
      if (v.length < 3) return "Name must be at least 3 characters.";
      if (v.length > 50) return "Name must be at most 50 characters.";
      return "";
    },
    email: function (v) {
      v = v.trim();
      if (v === "") return "Email is required.";
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v)) return "Invalid email address.";
      return "";
    },
    password: function (v) {
      if (v === "") return "Password is required.";
      if (v.length < 8) return "Password must be at least 8 characters.";
      if (!/[A-Z]/.test(v)) return "Add at least one uppercase letter.";
      if (!/[a-z]/.test(v)) return "Add at least one lowercase letter.";
      if (!/[0-9]/.test(v)) return "Add at least one digit.";
      return "";
    },
    confirm: function (v, args, form) {
      if (v === "") return "Please confirm your password.";
      let other = form.querySelector("#" + args[0]);
      if (other && v !== other.value) return "Passwords do not match.";
      return "";
    },
    select: function (v, args) {
      return v === "" ? args.join(":") : "";
    },
    nonempty: function (v, args) {
      return v.trim() === "" ? args.join(":") : "";
    },
    text: function (v, args) {
      let len = v.trim().length;
      let label = args[0], min = Number(args[1]), max = Number(args[2]);
      if (len === 0) return label + " is required.";
      if (len < min) return label + " must be at least " + min + " characters.";
      if (len > max) return label + " must be at most " + max + " characters.";
      return "";
    },
    mobile: function (v) {
      if (v.trim() === "") return "Mobile number is required.";
      if (!/^01[3-9][0-9]{8}$/.test(v.trim())) return "Enter 11 digits starting with 013 to 019.";
      return "";
    }
  };

  window.cqClearErrors = clearAll;

  document.querySelectorAll("form[data-validate]").forEach(function (form) {
    form.addEventListener("submit", function (event) {
      clearAll(form);
      let valid = true;
      form.querySelectorAll("[data-rule]").forEach(function (input) {
        if (input.offsetParent === null && input.type !== "hidden") {
          return;
        }
        let parts = input.getAttribute("data-rule").split(":");
        let rule = rules[parts[0]];
        let message = rule ? rule(input.value, parts.slice(1), form) : "";
        if (message !== "") {
          setError(input, message);
          valid = false;
        } else {
          setOk(input);
        }
      });
      if (!valid) {
        event.preventDefault();
      }
    });
  });
})();
