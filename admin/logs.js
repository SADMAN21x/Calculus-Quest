let u = initLayout("admin", "System Logs");
document.getElementById("logoutBtn").addEventListener("click", logout);

let tbody = document.getElementById("logsBody");
db.logs.forEach(function (x) {
  let tr = document.createElement("tr");
  [x.time, x.user, x.role, x.message].forEach(function (val) {
    let td = document.createElement("td");
    td.textContent = val;
    tr.appendChild(td);
  });
  tbody.appendChild(tr);
});