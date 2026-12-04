let u = initLayout("student", "Results");
document.getElementById("logoutBtn").addEventListener("click", logout);

let list = (u.history || []).slice();
if (list.length === 0) {
  Object.keys(u.done).forEach(function (k) {
    let parts = k.split("-");
    let c = getCourse(Number(parts[0]));
    let d = u.done[k];
    if (c && c.levels[parts[1]]) {
      list.push({
        date: "-",
        course: c.title,
        level: c.levels[parts[1]].name,
        score: d.score,
        total: d.total,
        pass: true,
        stars: d.stars
      });
    }
  });
}

if (list.length === 0) {
  document.getElementById("emptyResults").classList.remove("hidden");
  document.getElementById("resultsContent").classList.add("hidden");
} else {
  let sum = 0;
  let tbody = document.getElementById("resultsBody");

  list.forEach(function (r) {
    sum += r.score / r.total;
    let tr = document.createElement("tr");

    let cells = [
      r.date,
      r.course,
      r.level,
      r.score + "/" + r.total,
      r.pass ? "Passed" : "Try again",
      r.pass ? r.stars + " Stars" : "-"
    ];

    cells.forEach(function (text) {
      let td = document.createElement("td");
      td.textContent = text;
      tr.appendChild(td);
    });

    tbody.appendChild(tr);
  });

  document.getElementById("resAttempts").textContent = list.length;
  document.getElementById("resPassed").textContent = doneCount(u) + " / " + totalLevels();
  document.getElementById("resAverage").textContent = Math.round((sum / list.length) * 100) + "%";
}