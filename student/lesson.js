let u = initLayout("student", "Learn");
document.getElementById("logoutBtn").addEventListener("click", logout);

let ref = JSON.parse(localStorage.getItem("cqSelectedLevel"));
if (!ref) {
  window.location.href = "learn.html";
}

let course = getCourse(ref.c);
let level = course.levels[ref.l];
let ls = level.lesson;

document.getElementById("lessonHeading").textContent = "Level " + (ref.l + 1) + ": " + level.name;
document.getElementById("lessonRule").textContent = ls.rule;
document.getElementById("lessonText").textContent = ls.text;
document.getElementById("lessonTip").textContent = ls.tip;

let exBox = document.getElementById("lessonExamples");
ls.examples.forEach(function (e) {
  let p = document.createElement("p");
  let b = document.createElement("b");
  b.textContent = e[0];
  let br = document.createElement("br");
  let span = document.createElement("span");
  span.textContent = e[1];
  p.appendChild(b);
  p.appendChild(br);
  p.appendChild(span);
  exBox.appendChild(p);
});

document.getElementById("startQuizBtn").addEventListener("click", function () {
  window.location.href = "quiz.html";
});

document.getElementById("backLearnBtn").addEventListener("click", function () {
  window.location.href = "learn.html";
});