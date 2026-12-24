// Graph explorer (view-side JavaScript only: it draws a curve and its tangent line).
let functions = {
  "x^2": [function (x) { return x * x; }, function (x) { return 2 * x; }],
  "x^3": [function (x) { return x * x * x; }, function (x) { return 3 * x * x; }],
  "sin x": [Math.sin, Math.cos],
  "e^x": [Math.exp, Math.exp],
  "0.5x^3 - 2x": [function (x) { return 0.5 * x * x * x - 2 * x; }, function (x) { return 1.5 * x * x - 2; }]
};

let derivatives = { "x^2": "2x", "x^3": "3x^2", "sin x": "cos x", "e^x": "e^x", "0.5x^3 - 2x": "1.5x^2 - 2" };

function makeStat(label, value) {
  let card = document.createElement("div");
  card.className = "card";
  let small = document.createElement("small");
  small.textContent = label;
  let big = document.createElement("b");
  big.className = "stat";
  big.textContent = value;
  card.appendChild(small);
  card.appendChild(big);
  return card;
}

function drawGraph() {
  let c = document.getElementById("cv");
  let g = c.getContext("2d");
  let name = document.getElementById("fn").value;
  let f = functions[name];
  let x0 = Number(document.getElementById("x0").value);
  let W = c.width;
  let H = c.height;
  let sx = 50;
  let sy = 32;
  let X = function (x) { return W / 2 + x * sx; };
  let Y = function (y) { return H / 2 - y * sy; };

  g.fillStyle = "#ffffff";
  g.fillRect(0, 0, W, H);
  g.lineWidth = 1;
  g.strokeStyle = "#eeeaf9";
  for (let gx = -7; gx <= 7; gx++) {
    g.beginPath();
    g.moveTo(X(gx), 0);
    g.lineTo(X(gx), H);
    g.stroke();
  }
  for (let gy = -5; gy <= 5; gy++) {
    g.beginPath();
    g.moveTo(0, Y(gy));
    g.lineTo(W, Y(gy));
    g.stroke();
  }

  g.strokeStyle = "#9ca3af";
  g.beginPath();
  g.moveTo(0, H / 2);
  g.lineTo(W, H / 2);
  g.moveTo(W / 2, 0);
  g.lineTo(W / 2, H);
  g.stroke();

  g.fillStyle = "#6b7280";
  g.font = "11px Arial";
  for (let t = -6; t <= 6; t += 2) {
    if (t !== 0) {
      g.fillText(String(t), X(t) - 4, H / 2 + 14);
    }
  }
  for (let t = -4; t <= 4; t += 2) {
    if (t !== 0) {
      g.fillText(String(t), W / 2 + 6, Y(t) + 4);
    }
  }

  g.strokeStyle = "#6d28d9";
  g.lineWidth = 3;
  g.beginPath();
  let pen = false;
  for (let px = 0; px <= W; px++) {
    let y = Y(f[0]((px - W / 2) / sx));
    if (y < -20 || y > H + 20) {
      pen = false;
    } else if (!pen) {
      g.moveTo(px, y);
      pen = true;
    } else {
      g.lineTo(px, y);
    }
  }
  g.stroke();

  let y0 = f[0](x0);
  let m = f[1](x0);
  g.strokeStyle = "#f59e0b";
  g.lineWidth = 2.5;
  g.beginPath();
  g.moveTo(X(x0 - 4), Y(y0 - 4 * m));
  g.lineTo(X(x0 + 4), Y(y0 + 4 * m));
  g.stroke();

  g.fillStyle = "#ef4444";
  g.strokeStyle = "#ffffff";
  g.lineWidth = 2;
  g.beginPath();
  g.arc(X(x0), Y(y0), 6, 0, 7);
  g.fill();
  g.stroke();

  let trend = "The curve is flat here, so the slope is about zero (a peak or a valley).";
  if (m > 0.05) {
    trend = "The curve is going up here, so the slope is positive.";
  } else if (m < -0.05) {
    trend = "The curve is going down here, so the slope is negative.";
  }

  document.getElementById("xLabel").textContent = x0.toFixed(1);
  let info = document.getElementById("info");
  info.innerHTML = "";
  let grid = document.createElement("div");
  grid.className = "grid";
  grid.appendChild(makeStat("x", x0.toFixed(1)));
  grid.appendChild(makeStat("f(x) = " + name, y0.toFixed(2)));
  grid.appendChild(makeStat("f'(x) = " + derivatives[name], m.toFixed(2)));
  let note = document.createElement("p");
  note.textContent = trend;
  info.appendChild(grid);
  info.appendChild(note);
}

document.getElementById("fn").addEventListener("change", drawGraph);
document.getElementById("x0").addEventListener("input", drawGraph);
drawGraph();
