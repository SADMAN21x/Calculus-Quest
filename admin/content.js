let u = initLayout("admin", "Content");
document.getElementById("logoutBtn").addEventListener("click", logout);

function showContent() {
  let tbody = document.getElementById("contentBody");
  tbody.innerHTML = "";

  db.courses.forEach(function (c) {
    let tr = document.createElement("tr");

    let tdTitle = document.createElement("td");
    tdTitle.textContent = c.title;

    let tdLevels = document.createElement("td");
    tdLevels.textContent = c.levels.length;

    let tdStatus = document.createElement("td");
    tdStatus.textContent = c.pub ? "Published" : "Draft";

    let tdAct = document.createElement("td");

    let editBtn = document.createElement("button");
    editBtn.className = "light";
    editBtn.textContent = "Edit";
    editBtn.addEventListener("click", function () {
      let title = prompt("New title (3 to 40 characters):", c.title);
      if (title === null) {
        return;
      }
      title = title.trim();
      if (title.length < 3 || title.length > 40) {
        alert("Title must be 3 to 40 characters.");
        return;
      }
      c.title = title;
      addLog("Renamed a course");
      showContent();
    });

    let delBtn = document.createElement("button");
    delBtn.className = "danger";
    delBtn.textContent = "Delete";
    delBtn.addEventListener("click", function () {
      if (confirm("Delete this course?")) {
        db.courses = db.courses.filter(function (item) {
          return item.id !== c.id;
        });
        addLog("Deleted a course");
        showContent();
      }
    });

    tdAct.appendChild(editBtn);
    tdAct.appendChild(document.createTextNode(" "));
    tdAct.appendChild(delBtn);

    tr.appendChild(tdTitle);
    tr.appendChild(tdLevels);
    tr.appendChild(tdStatus);
    tr.appendChild(tdAct);
    tbody.appendChild(tr);
  });
}

showContent();