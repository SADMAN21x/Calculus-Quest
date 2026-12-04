let u = initLayout("student", "Complaints");
document.getElementById("logoutBtn").addEventListener("click", logout);

function showComplaints() {
  let tbody = document.getElementById("complaintBody");
  tbody.innerHTML = "";

  db.complaints.forEach(function (c) {
    if (c.by === u.id) {
      let tr = document.createElement("tr");
      let td1 = document.createElement("td");
      td1.textContent = "C-" + c.id;
      let td2 = document.createElement("td");
      td2.textContent = c.text;
      let td3 = document.createElement("td");
      td3.textContent = c.status;
      tr.appendChild(td1);
      tr.appendChild(td2);
      tr.appendChild(td3);
      tbody.appendChild(tr);
    }
  });
}

document.getElementById("complaintForm").addEventListener("submit", function (event) {
  event.preventDefault();
  clearErrors();

  if (checkText("complaintText", "Complaint", 10, 200)) {
    db.complaints.unshift({
      id: db.kid++,
      by: db.session,
      text: document.getElementById("complaintText").value.trim(),
      status: "Pending"
    });
    document.getElementById("complaintForm").reset();
    clearErrors();
    addLog("Submitted a complaint");
    showComplaints();
  }
});

showComplaints();