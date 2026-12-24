// AJAX (Week 12): XMLHttpRequest sends the data in the background and the
// PHP side answers with JSON. Loaded after forms.js, so a form that failed
// validation is never sent.

// POST the data like an HTML form, then give the JSON reply to done()
function sendPost(url, body, done, failed) {
  var xhttp = new XMLHttpRequest();
  xhttp.onload = function () {
    if (xhttp.status == 200) {
      try {
        var reply = JSON.parse(xhttp.responseText);
      } catch (error) {
        failed();
        return;
      }
      done(reply);
    } else {
      failed();
    }
  };
  xhttp.onerror = failed;
  xhttp.open("POST", url, true);
  xhttp.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
  xhttp.send(body + "&ajax=1");
}

// name=value pair; encodeURIComponent keeps + and & in an answer safe
function pair(name, value) {
  return name + "=" + encodeURIComponent(value);
}

// The hidden CSRF token that every form has
function tokenPair(form) {
  return pair("_token", form.querySelector('input[name="_token"]').value);
}

// Reload the page to show what the server really saved
function reloadPage() {
  window.location.reload();
}

// Like button: only the number changes
document.querySelectorAll('form[data-ajax="like"]').forEach(function (form) {
  form.addEventListener("submit", function (event) {
    event.preventDefault();
    var button = form.querySelector("button");
    var postId = form.querySelector('input[name="post_id"]').value;
    button.disabled = true;   // no double click

    sendPost(form.getAttribute("action"), tokenPair(form) + "&" + pair("post_id", postId), function (reply) {
      button.disabled = false;
      button.textContent = "Like " + reply.likes;
    }, reloadPage);
  });
});

// Quiz and practice: show the result, then the Next button
document.querySelectorAll('form[data-ajax="answer"]').forEach(function (form) {
  form.addEventListener("submit", function (event) {
    if (event.defaultPrevented) return;   // forms.js found an error
    event.preventDefault();
    var button = form.querySelector("button");
    var input = form.querySelector('input[type="text"]');
    button.disabled = true;

    sendPost(form.getAttribute("action"), tokenPair(form) + "&" + pair(input.name, input.value), function (reply) {
      if (reply.reload) {
        reloadPage();
        return;
      }
      var next = form.parentElement.querySelector("form[data-next]");
      next.querySelector("[data-feedback]").textContent = reply.feedback;
      next.hidden = false;
      form.hidden = true;
      next.querySelector("button").focus();
    }, reloadPage);
  });
});

// Register form: say at once when the email is already used
var email = document.getElementById("regEmail");
if (email) {
  email.addEventListener("change", function () {
    var typed = email.value;
    sendPost("index.php?c=auth&a=checkEmail", tokenPair(email.form) + "&" + pair("email", typed), function (reply) {
      if (email.value != typed) return;   // the user has typed something else since
      document.getElementById("regEmailError").textContent = reply.message;
      email.className = reply.ok ? "successBorder" : "errorBorder";
    }, function () {
      // no live check; the server checks again when the form is submitted
    });
  });
}
