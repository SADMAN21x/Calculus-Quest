let u = initLayout("student", "Dashboard");
document.getElementById("logoutBtn").addEventListener("click", logout);

document.getElementById("welcomeTitle").textContent = "Welcome back, " + u.name + "!";

let done = doneCount(u);
let total = totalLevels();
let percent = total ? Math.round((done / total) * 100) : 0;

document.getElementById("statLevel").textContent = levelOf(u);
document.getElementById("statXp").textContent = u.xp;
document.getElementById("statDone").textContent = done + " / " + total;
document.getElementById("statStreak").textContent = u.streak + " days";
document.getElementById("percentText").textContent = percent + "%";
document.getElementById("progressBar").style.width = percent + "%";
document.getElementById("dailyText").textContent =
  u.last === dayString(0) ? "Daily target met today." : "Daily target: finish one level today.";

let nextBox = document.getElementById("nextLevelBox");
let found = false;

db.courses.forEach(function (c) {
  if (!c.pub || found) {
    return;
  }
  c.levels.forEach(function (L, i) {
    if (!found && !u.done[c.id + "-" + i] && unlocked(u, c, i)) {
      found = true;
      let row = document.createElement("div");
      row.className = "level-row";

      let title = document.createElement("span");
      title.textContent = c.title + " - " + L.name;

      let btn = document.createElement("button");
      btn.textContent = "Continue";
      btn.addEventListener("click", function () {
        localStorage.setItem("cqSelectedLevel", JSON.stringify({ c: c.id, l: i }));
        if (L.lesson) {
          window.location.href = "lesson.html";
        } else {
          window.location.href = "quiz.html";
        }
      });

      row.appendChild(title);
      row.appendChild(btn);
      nextBox.appendChild(row);
    }
  });
});

if (!found) {
  let msg = document.createElement("p");
  msg.textContent = "All levels complete. Great work!";
  nextBox.appendChild(msg);
}