let u = initLayout("admin", "Users");
document.getElementById("logoutBtn").addEventListener("click", logout);

function showUsers() {
  let tbody = document.getElementById("usersBody");
  tbody.innerHTML = "";

  db.users.forEach(function (user) {
    let tr = document.createElement("tr");

    let tdName = document.createElement("td");
    tdName.textContent = user.name;

    let tdEmail = document.createElement("td");
    tdEmail.textContent = user.email;

    let tdRole = document.createElement("td");
    let select = document.createElement("select");
    ["student", "teacher", "officer", "admin"].forEach(function (r) {
      let opt = document.createElement("option");
      opt.value = r;
      opt.textContent = r;
      if (r === user.role) {
        opt.selected = true;
      }
      select.appendChild(opt);
    });
    select.addEventListener("change", function () {
      user.role = this.value;
      addLog("Changed a user role to " + this.value);
    });
    tdRole.appendChild(select);

    let tdAct = document.createElement("td");
    if (user.id !== db.session) {
      let delBtn = document.createElement("button");
      delBtn.className = "danger";
      delBtn.textContent = "Delete";
      delBtn.addEventListener("click", function () {
        if (confirm("Delete this user?")) {
          db.users = db.users.filter(function (x) {
            return x.id !== user.id;
          });
          addLog("Deleted a user");
          showUsers();
        }
      });
      tdAct.appendChild(delBtn);
    }

    tr.appendChild(tdName);
    tr.appendChild(tdEmail);
    tr.appendChild(tdRole);
    tr.appendChild(tdAct);
    tbody.appendChild(tr);
  });
}

document.getElementById("userForm").addEventListener("submit", function (event) {
  event.preventDefault();
  clearErrors();

  let valid = true;
  if (!checkName("newName")) {
    valid = false;
  }
  let emailOk = checkEmail("newEmail");
  if (!emailOk) {
    valid = false;
  }
  let emailVal = document.getElementById("newEmail").value.trim().toLowerCase();
  if (emailOk && db.users.some(function (x) { return x.email === emailVal; })) {
    showError(document.getElementById("newEmail"), "newEmailError", "This email is already registered.");
    valid = false;
  }
  if (!checkSelect("newRole", "Please select a role.")) {
    valid = false;
  }
  if (!checkPassword("newPass")) {
    valid = false;
  }

  if (valid) {
    db.users.push({
      id: db.uid++,
      name: document.getElementById("newName").value.trim(),
      email: emailVal,
      pass: document.getElementById("newPass").value,
      role: document.getElementById("newRole").value,
      xp: 0,
      streak: 0,
      last: "",
      done: {},
      pic: "",
      history: [],
      pAns: 0,
      pOk: 0
    });
    document.getElementById("userForm").reset();
    clearErrors();
    addLog("Added a user");
    showUsers();
  }
});

showUsers();