let u = initLayout("student", "Community");
document.getElementById("logoutBtn").addEventListener("click", logout);

function showPosts() {
  let container = document.getElementById("postsContainer");
  container.innerHTML = "";

  if (db.posts.length === 0) {
    let p = document.createElement("p");
    p.textContent = "No posts yet.";
    container.appendChild(p);
    return;
  }

  db.posts.forEach(function (post) {
    let card = document.createElement("div");
    card.className = "card";

    let author = document.createElement("b");
    author.textContent = userName(post.by) + " ";
    let time = document.createElement("small");
    time.textContent = post.time;
    let body = document.createElement("p");
    body.textContent = post.text;

    let actions = document.createElement("div");
    actions.className = "row";

    let likeBtn = document.createElement("button");
    likeBtn.className = "light";
    likeBtn.textContent = "Like " + post.likes.length;
    likeBtn.addEventListener("click", function () {
      let idx = post.likes.indexOf(db.session);
      if (idx < 0) {
        post.likes.push(db.session);
      } else {
        post.likes.splice(idx, 1);
      }
      saveData();
      showPosts();
    });

    let commentBtn = document.createElement("button");
    commentBtn.className = "light";
    commentBtn.textContent = "Comment";
    commentBtn.addEventListener("click", function () {
      let text = prompt("Your comment (2 to 100 characters):");
      if (text === null) {
        return;
      }
      text = text.trim();
      if (text.length < 2 || text.length > 100) {
        alert("Comment must be 2 to 100 characters.");
        return;
      }
      post.comments.push({ by: db.session, text: text });
      saveData();
      showPosts();
    });

    actions.appendChild(likeBtn);
    actions.appendChild(commentBtn);

    if (post.by === u.id) {
      let delBtn = document.createElement("button");
      delBtn.className = "danger";
      delBtn.textContent = "Remove";
      delBtn.addEventListener("click", function () {
        db.posts = db.posts.filter(function (p) {
          return p.id !== post.id;
        });
        addLog("Removed post " + post.id);
        showPosts();
      });
      actions.appendChild(delBtn);
    }

    card.appendChild(author);
    card.appendChild(time);
    card.appendChild(body);
    card.appendChild(actions);

    post.comments.forEach(function (c) {
      let cDiv = document.createElement("div");
      cDiv.className = "comment";
      let cb = document.createElement("b");
      cb.textContent = userName(c.by) + ": ";
      let ct = document.createElement("span");
      ct.textContent = c.text;
      cDiv.appendChild(cb);
      cDiv.appendChild(ct);
      card.appendChild(cDiv);
    });

    container.appendChild(card);
  });
}

document.getElementById("postForm").addEventListener("submit", function (event) {
  event.preventDefault();
  clearErrors();

  if (checkText("postText", "Post", 5, 200)) {
    db.posts.unshift({
      id: db.pid++,
      by: db.session,
      text: document.getElementById("postText").value.trim(),
      time: new Date().toLocaleString(),
      likes: [],
      comments: []
    });
    document.getElementById("postForm").reset();
    clearErrors();
    addLog("Shared a post");
    showPosts();
  }
});

showPosts();