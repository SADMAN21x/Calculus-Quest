let u = initLayout("admin", "Tasks");
document.getElementById("logoutBtn").addEventListener("click", logout);

let teacherSelect = document.getElementById("assignTeacher");
db.users.forEach(function (user) {
  if (user.role === "teacher") {
    let opt = document.createElement("option");
    opt.value = user.id;
    opt.textContent = user.name;
    teacherSelect.appendChild(opt);
  }
});

function showAssignedTasks() {
  let tbody = document.getElementById("adminTasksBody");
  tbody.innerHTML = "";

  db.tasks.forEach(function (t) {
    let tr = document.createElement("tr");
    [t.text, userName(t.to), t.done ? "Done" : "Open"].forEach(function (val) {
      let td = document.createElement("td");
      td.textContent = val;
      tr.appendChild(td);
    });
    tbody.appendChild(tr);
  });
}

document.getElementById("assignForm").addEventListener("submit", function (event) {
  event.preventDefault();
  clearErrors();

  let valid = true;
  if (!checkSelect("assignTeacher", "Please select a teacher.")) {
    valid = false;
  }
  if (!checkText("assignText", "Task", 5, 100)) {
    valid = false;
  }

  if (valid) {
    let to = Number(document.getElementById("assignTeacher").value);
    db.tasks.unshift({
      id: Date.now(),
      to: to,
      text: document.getElementById("assignText").value.trim(),
      date: dayString(0),
      done: false
    });
    document.getElementById("assignForm").reset();
    clearErrors();
    addLog("Assigned a task to " + userName(to));
    showAssignedTasks();
  }
});

showAssignedTasks();