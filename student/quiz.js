let u = initLayout("student", "Learn");
document.getElementById("logoutBtn").addEventListener("click", logout);

let ref = JSON.parse(localStorage.getItem("cqSelectedLevel"));
if (!ref) {
  window.location.href = "learn.html";
}

let course = getCourse(ref.c);
let level = course.levels[ref.l];
let index = 0;
let right = 0;
let answered = false;

if (!level.lesson) {
  document.getElementById("reviewLinkWrap").classList.add("hidden");
}

function showQuestion() {
  let task = level.tasks[index];
  document.getElementById("quizHeader").textContent =
    level.name + " - Question " + (index + 1) + "/" + level.tasks.length;
  document.getElementById("questionText").textContent = task.q;
  let ansInput = document.getElementById("ans");
  ansInput.value = "";
  ansInput.disabled = false;
  document.getElementById("feedbackText").textContent = "";
  document.getElementById("submitBtn").textContent = "Check";
  clearErrors();
}

function finishQuiz() {
  let n = level.tasks.length;
  let pass = right / n >= 0.6;
  let stars = right === n ? 3 : right / n >= 0.8 ? 2 : 1;

  award(u, right * 10);
  if (pass) {
    u.done[ref.c + "-" + ref.l] = { score: right, total: n, stars: stars };
  }
  u.history = u.history || [];
  u.history.unshift({
    date: dayString(0),
    course: course.title,
    level: level.name,
    score: right,
    total: n,
    pass: pass,
    stars: stars
  });
  u.history = u.history.slice(0, 50);
  addLog((pass ? "Completed" : "Attempted") + " level " + level.name + " (" + right + "/" + n + ")");

  document.getElementById("questionBox").classList.add("hidden");
  document.getElementById("reviewLinkWrap").classList.add("hidden");
  document.getElementById("resultBox").classList.remove("hidden");
  document.getElementById("endTitle").textContent = pass ? "Level complete!" : "Keep practising";
  document.getElementById("endSummary").textContent =
    "Score " + right + "/" + n + " - " + (pass ? stars + " stars earned, next level unlocked." : "You need 60% to unlock the next level.");
}

document.getElementById("quizForm").addEventListener("submit", function (event) {
  event.preventDefault();
  clearErrors();

  if (answered) {
    index++;
    answered = false;
    if (index >= level.tasks.length) {
      finishQuiz();
    } else {
      showQuestion();
    }
    return;
  }

  let ans = document.getElementById("ans");
  if (ans.value.trim() === "") {
    showError(ans, "ansError", "Type your answer first.");
    return;
  }

  let task = level.tasks[index];
  let correct = task.a.map(normalize).includes(normalize(ans.value));
  if (correct) {
    right++;
    document.getElementById("feedbackText").textContent = "Correct! +10 XP";
  } else {
    document.getElementById("feedbackText").textContent = "Not quite. Answer: " + task.a[0];
  }
  ans.disabled = true;
  answered = true;
  document.getElementById("submitBtn").textContent = "Next";
});

document.getElementById("doneBackBtn").addEventListener("click", function () {
  window.location.href = "learn.html";
});

showQuestion();