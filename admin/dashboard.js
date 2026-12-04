let u = initLayout("admin", "Dashboard");
document.getElementById("logoutBtn").addEventListener("click", logout);

function countRole(role) {
  return db.users.filter(function (x) {
    return x.role === role;
  }).length;
}

document.getElementById("statUsers").textContent = db.users.length;
document.getElementById("statStudents").textContent = countRole("student");
document.getElementById("statTeachers").textContent = countRole("teacher");
document.getElementById("statOfficers").textContent = countRole("officer");

let tbody = document.getElementById("recentLogsBody");
db.logs.slice(0, 6).forEach(function (x) {
  let tr = document.createElement("tr");
  [x.time, x.user, x.role, x.message].forEach(function (val) {
    let td = document.createElement("td");
    td.textContent = val;
    tr.appendChild(td);
  });
  tbody.appendChild(tr);
});