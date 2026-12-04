let u = initLayout("student", "Learn");
document.getElementById("logoutBtn").addEventListener("click", logout);

let colors = ["#77c93a", "#c084fc", "#38bdf8", "#f59e0b"];
let courseList = document.getElementById("courseList");
let unitNumber = 0;

function makeChest(side) {
  let holder = document.createElement("div");
  holder.innerHTML =
    '<svg class="chest ' + side + '" viewBox="0 0 64 64" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Treasure chest">' +
    '<rect x="6" y="28" width="52" height="28" rx="4" fill="#b45309"/>' +
    '<path d="M6 32 C6 14 58 14 58 32 Z" fill="#d97706"/>' +
    '<rect x="6" y="28" width="52" height="6" fill="#fbbf24"/>' +
    '<rect x="26" y="26" width="12" height="16" rx="3" fill="#fbbf24"/>' +
    '<circle cx="32" cy="34" r="2.5" fill="#78350f"/>' +
    '<rect x="6" y="50" width="52" height="6" rx="3" fill="#92400e"/>' +
    "</svg>";
  return holder.firstChild;
}

function openLevel(courseId, index, hasLesson) {
  localStorage.setItem("cqSelectedLevel", JSON.stringify({ c: courseId, l: index }));
  window.location.href = hasLesson ? "lesson.html" : "quiz.html";
}

db.courses.forEach(function (c) {
  if (!c.pub) {
    return;
  }

  let current = -1;
  c.levels.forEach(function (L, i) {
    if (current < 0 && !u.done[c.id + "-" + i] && unlocked(u, c, i)) {
      current = i;
    }
  });

  let unit = document.createElement("div");
  unit.className = "unit";
  unit.style.backgroundColor = colors[unitNumber % colors.length];
  let unitTitle = document.createElement("h3");
  unitTitle.textContent = "Unit " + (unitNumber + 1);
  let unitText = document.createElement("p");
  unitText.textContent = c.title;
  unit.appendChild(unitTitle);
  unit.appendChild(unitText);
  courseList.appendChild(unit);

  let path = document.createElement("div");
  path.className = "path";

  c.levels.forEach(function (L, i) {
    let d = u.done[c.id + "-" + i];
    let open = unlocked(u, c, i);
    let shift = Math.round(Math.sin(i * 1.2) * 70);
    let state = d ? "done" : open ? "current" : "locked";

    let step = document.createElement("div");
    step.className = i === current ? "step is-current" : "step";
    step.style.transform = "translateX(" + shift + "px)";

    if (i === current) {
      let start = document.createElement("span");
      start.className = "start";
      start.textContent = "START";
      step.appendChild(start);
      step.appendChild(makeChest(shift > 0 ? "left" : "right"));
    }

    let node = document.createElement("button");
    node.className = "node " + state;
    node.disabled = !open;
    node.textContent = d ? "\u2713" : open ? "\u2605" : "\uD83D\uDD12";
    node.setAttribute("aria-label", "Level " + (i + 1) + ": " + L.name + (d ? ", completed" : open ? ", start" : ", locked"));
    node.addEventListener("click", function () {
      openLevel(c.id, i, Boolean(L.lesson));
    });
    step.appendChild(node);

    let label = document.createElement("small");
    label.appendChild(document.createTextNode(L.name));
    if (d) {
      label.appendChild(document.createElement("br"));
      label.appendChild(document.createTextNode("\u2605".repeat(d.stars)));
    }
    step.appendChild(label);

    path.appendChild(step);
  });

  if (c.levels.length === 0) {
    let empty = document.createElement("p");
    empty.textContent = "No levels yet.";
    path.appendChild(empty);
  }

  courseList.appendChild(path);
  unitNumber++;
});

if (unitNumber === 0) {
  let noCourse = document.createElement("div");
  noCourse.className = "card";
  noCourse.textContent = "No courses are published yet.";
  courseList.appendChild(noCourse);
}

let dailyMet = u.last === dayString(0);
document.getElementById("dailyGoalText").textContent = dailyMet ? "Goal met today. Great work!" : "Finish one level today.";
document.getElementById("dailyGoalBar").style.width = dailyMet ? "100%" : "0%";

document.getElementById("xpText").textContent = "Level " + levelOf(u) + " - " + (u.xp % 100) + " / 100 XP";
document.getElementById("xpBar").style.width = (u.xp % 100) + "%";

let done = doneCount(u);
let total = totalLevels();
let percent = total ? Math.round((done / total) * 100) : 0;
document.getElementById("courseProgText").textContent = done + " of " + total + " levels complete";
document.getElementById("courseProgBar").style.width = percent + "%";

let leaderboard = document.getElementById("leaderboard");
let students = db.users.filter(function (x) {
  return x.role === "student";
});
students.sort(function (a, b) {
  return b.xp - a.xp;
});
students = students.slice(0, 5);

if (students.length === 0) {
  leaderboard.textContent = "No students yet.";
}

students.forEach(function (s, i) {
  let row = document.createElement("div");
  row.className = "rank";

  let medal = document.createElement("span");
  medal.className = "medal m" + (i + 1);
  medal.textContent = i + 1;

  let avatar = document.createElement("span");
  avatar.className = "avatar";
  if (s.pic) {
    let img = document.createElement("img");
    img.src = s.pic;
    img.alt = "";
    avatar.appendChild(img);
  } else {
    avatar.textContent = s.name[0];
  }

  let who = document.createElement("span");
  who.className = "who";
  who.textContent = s.name;

  let pts = document.createElement("span");
  pts.className = "pts";
  pts.textContent = s.xp + " XP";

  row.appendChild(medal);
  row.appendChild(avatar);
  row.appendChild(who);
  row.appendChild(pts);
  leaderboard.appendChild(row);
});
