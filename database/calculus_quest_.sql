-- Calculus Quest (PHP MVC version) - database setup.
-- phpMyAdmin -> Import. Safe to run again: it never deletes your users, posts or complaints.
-- It works on a new database and on the database you already have (users, courses ...).

CREATE DATABASE IF NOT EXISTS calculus_quest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE calculus_quest;

/* ---------- tables that may already exist (same definitions as before) ---------- */
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('student','teacher','officer','admin') NOT NULL,
  xp INT NOT NULL DEFAULT 0,
  streak INT NOT NULL DEFAULT 0,
  last_active DATE NULL,
  practice_answered INT NOT NULL DEFAULT 0,
  practice_correct INT NOT NULL DEFAULT 0,
  picture VARCHAR(255) NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(100) NOT NULL,
  is_published TINYINT(1) NOT NULL DEFAULT 0,
  created_by INT NULL,
  FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS password_resets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX (token_hash),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS community_posts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  body VARCHAR(200) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS post_comments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  post_id INT NOT NULL,
  user_id INT NOT NULL,
  body VARCHAR(200) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (post_id) REFERENCES community_posts(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS complaint_reports (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  body VARCHAR(200) NOT NULL,
  status ENUM('Pending','In Progress','Resolved') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS course_levels (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_id INT NOT NULL,
  title VARCHAR(40) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS course_tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  level_id INT NOT NULL,
  question VARCHAR(100) NOT NULL,
  answer VARCHAR(40) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (level_id) REFERENCES course_levels(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS assigned_tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  admin_id INT NOT NULL,
  teacher_id INT NOT NULL,
  task_text VARCHAR(100) NOT NULL,
  status ENUM('Pending','Done') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (admin_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sms_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  officer_id INT NOT NULL,
  mobile CHAR(11) NOT NULL,
  message VARCHAR(160) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (officer_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

/* ---------- lesson fields on levels, and several accepted answers per task ---------- */
ALTER TABLE course_levels ADD COLUMN IF NOT EXISTS position INT NOT NULL DEFAULT 0;
ALTER TABLE course_levels ADD COLUMN IF NOT EXISTS rule_text VARCHAR(255) NULL;
ALTER TABLE course_levels ADD COLUMN IF NOT EXISTS explanation TEXT NULL;
ALTER TABLE course_levels ADD COLUMN IF NOT EXISTS tip VARCHAR(255) NULL;
ALTER TABLE course_tasks MODIFY answer VARCHAR(100) NOT NULL DEFAULT '';
-- levels made earlier by test forms (position 0) go to the end
UPDATE course_levels SET position = 1000 + id WHERE position = 0;

CREATE TABLE IF NOT EXISTS course_task_answers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  task_id INT NOT NULL,
  answer VARCHAR(100) NOT NULL,
  FOREIGN KEY (task_id) REFERENCES course_tasks(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS level_examples (
  id INT AUTO_INCREMENT PRIMARY KEY,
  level_id INT NOT NULL,
  position INT NOT NULL DEFAULT 0,
  expression VARCHAR(150) NOT NULL,
  explanation TEXT NOT NULL,
  FOREIGN KEY (level_id) REFERENCES course_levels(id) ON DELETE CASCADE
) ENGINE=InnoDB;

/* ---------- student progress, likes and logs ---------- */
CREATE TABLE IF NOT EXISTS level_completions (
  user_id INT NOT NULL,
  level_id INT NOT NULL,
  score INT NOT NULL,
  total INT NOT NULL,
  stars TINYINT NOT NULL,
  completed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, level_id),
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (level_id) REFERENCES course_levels(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS quiz_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  level_id INT NOT NULL,
  score INT NOT NULL,
  total INT NOT NULL,
  passed TINYINT(1) NOT NULL,
  stars TINYINT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (level_id) REFERENCES course_levels(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS community_likes (
  post_id INT NOT NULL,
  user_id INT NOT NULL,
  PRIMARY KEY (post_id, user_id),
  FOREIGN KEY (post_id) REFERENCES community_posts(id) ON DELETE CASCADE,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS system_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  user_name VARCHAR(100) NOT NULL,
  role VARCHAR(20) NOT NULL,
  message VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

/* ---------- demo accounts (only added when the email is not there yet) ---------- */

INSERT IGNORE INTO users (name, email, password, role) VALUES ('Admin', 'admin@cq.com', '$2y$10$q5cDJVAcXvnpy6qOAQ.Eru.q0vuNo4mAGXmI2QcYsRqCnHTf7OPza', 'admin');
INSERT IGNORE INTO users (name, email, password, role) VALUES ('Prof Rahman', 'teacher@cq.com', '$2y$10$jg23PiU6Y6Te5ILhtS67aeF2DCUcg8jcxMdXc/ohFR9PWncxjl1Ja', 'teacher');
INSERT IGNORE INTO users (name, email, password, role) VALUES ('Sadman', 'student@cq.com', '$2y$10$D.PllZ90XhcZeK/DqnFk8.ZwNnQHG9ukdpmsBvlNq3AkCHzWWda3m', 'student');
INSERT IGNORE INTO users (name, email, password, role) VALUES ('Nusrat Subah', 'officer@cq.com', '$2y$10$rG4hAbHdzOnk2ckqNo9mguFj9W.JgGBQlKVmnbhQd0Sar23SRyszm', 'officer');

/* ---------- default course: Differentiation Basics (8 levels with lessons and questions) ---------- */
INSERT INTO courses (title, is_published, created_by)
  SELECT 'Differentiation Basics', 1, (SELECT id FROM users WHERE email = 'teacher@cq.com')
  FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM courses WHERE title = 'Differentiation Basics');
SET @c := (SELECT id FROM courses WHERE title = 'Differentiation Basics' ORDER BY id LIMIT 1);
UPDATE courses SET is_published = 1
  WHERE id = @c AND NOT EXISTS (SELECT 1 FROM course_levels WHERE course_id = @c AND title = 'Power Rule');

-- Level 1: Power Rule
INSERT INTO course_levels (course_id, title, position, rule_text, explanation, tip)
  SELECT @c, 'Power Rule', 1, 'd/dx (x^n) = n x^(n-1)', 'Bring the power down as a multiplier, then reduce the power by 1. A number in front of x stays and multiplies.', 'Write powers with ^, for example x^3.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_levels WHERE course_id = @c AND title = 'Power Rule');
SET @l := (SELECT id FROM course_levels WHERE course_id = @c AND title = 'Power Rule' ORDER BY id LIMIT 1);
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 1, 'd/dx (x^4)', 'Bring 4 down and make the power 3. Answer: 4x^3.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (x^4)');
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 2, 'd/dx (3x^2)', '3 stays. Bring 2 down: 3 x 2 = 6, and the power becomes 1. Answer: 6x.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (3x^2)');
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 3, 'd/dx (x)', 'x is x^1. Bring 1 down and the power becomes 0, and x^0 = 1. Answer: 1.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (x)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x^3)', '3x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^3)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^3)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '3x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '3x^2');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (5x^2)', '10x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (5x^2)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (5x^2)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '10x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '10x');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x^10)', '10x^9' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^10)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^10)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '10x^9' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '10x^9');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x)', '1' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '1' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '1');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (2x^4)', '8x^3' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (2x^4)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (2x^4)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '8x^3' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '8x^3');

-- Level 2: Sum and Constant Rule
INSERT INTO course_levels (course_id, title, position, rule_text, explanation, tip)
  SELECT @c, 'Sum and Constant Rule', 2, 'd/dx (f + g) = f'' + g'' and d/dx (constant) = 0', 'Differentiate each term separately. A plain number has no slope, so its derivative is 0. A number multiplying a term just stays in front.', 'Signs stay the same: a minus stays a minus.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_levels WHERE course_id = @c AND title = 'Sum and Constant Rule');
SET @l := (SELECT id FROM course_levels WHERE course_id = @c AND title = 'Sum and Constant Rule' ORDER BY id LIMIT 1);
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 1, 'd/dx (x^2 + 5x)', 'Term by term: x^2 gives 2x and 5x gives 5. Answer: 2x + 5.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (x^2 + 5x)');
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 2, 'd/dx (x^3 - 4)', 'x^3 gives 3x^2 and the constant 4 gives 0. Answer: 3x^2.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (x^3 - 4)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x^2 + 3x)', '2x+3' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^2 + 3x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^2 + 3x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '2x+3' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '2x+3');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '3+2x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '3+2x');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (7)', '0' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (7)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (7)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '0' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '0');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (4x^3 - x)', '12x^2-1' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (4x^3 - x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (4x^3 - x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '12x^2-1' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '12x^2-1');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (3x^2 + 5x - 4)', '6x+5' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (3x^2 + 5x - 4)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (3x^2 + 5x - 4)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '6x+5' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '6x+5');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '5+6x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '5+6x');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x^3 + x^2 + x)', '3x^2+2x+1' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^3 + x^2 + x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^3 + x^2 + x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '3x^2+2x+1' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '3x^2+2x+1');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '1+2x+3x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '1+2x+3x^2');

-- Level 3: Trig and Exponential Basics
INSERT INTO course_levels (course_id, title, position, rule_text, explanation, tip)
  SELECT @c, 'Trig and Exponential Basics', 3, '(sin x)'' = cos x | (cos x)'' = -sin x | (tan x)'' = sec^2 x | (e^x)'' = e^x | (ln x)'' = 1/x', 'These are standard results to memorise. e^x is special because its derivative is itself.', 'cos gets the minus sign when differentiated, sin does not.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_levels WHERE course_id = @c AND title = 'Trig and Exponential Basics');
SET @l := (SELECT id FROM course_levels WHERE course_id = @c AND title = 'Trig and Exponential Basics' ORDER BY id LIMIT 1);
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 1, 'd/dx (3 sin x)', '3 stays and sin x gives cos x. Answer: 3cos x.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (3 sin x)');
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 2, 'd/dx (cos x)', 'This is a memorised result with a minus sign. Answer: -sin x.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (cos x)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (sin x)', 'cosx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (sin x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (sin x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'cosx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'cosx');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'cos(x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'cos(x)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (cos x)', '-sinx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (cos x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (cos x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-sinx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-sinx');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-sin(x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-sin(x)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (tan x)', 'sec^2x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (tan x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (tan x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'sec^2x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'sec^2x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'sec^2(x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'sec^2(x)');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '1/cos^2x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '1/cos^2x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '1/cos^2(x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '1/cos^2(x)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (e^x)', 'e^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (e^x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (e^x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'e^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'e^x');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (ln x)', '1/x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (ln x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (ln x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '1/x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '1/x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'x^-1' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'x^-1');

-- Level 4: Product Rule
INSERT INTO course_levels (course_id, title, position, rule_text, explanation, tip)
  SELECT @c, 'Product Rule', 4, 'd/dx (u v) = u'' v + u v''', 'When two functions are multiplied, differentiate the first and keep the second, then keep the first and differentiate the second, and add the two parts.', 'Name u and v first, write u'' and v'', then combine them.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_levels WHERE course_id = @c AND title = 'Product Rule');
SET @l := (SELECT id FROM course_levels WHERE course_id = @c AND title = 'Product Rule' ORDER BY id LIMIT 1);
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 1, 'd/dx (x^2 sin x)', 'u = x^2 and v = sin x, so u'' = 2x and v'' = cos x. Answer: 2x sin x + x^2 cos x.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (x^2 sin x)');
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 2, 'd/dx (x e^x)', 'u = x and v = e^x, so u'' = 1 and v'' = e^x. Answer: e^x + x e^x.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (x e^x)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x^2 sin x)', '2xsinx+x^2cosx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^2 sin x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^2 sin x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '2xsinx+x^2cosx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '2xsinx+x^2cosx');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'x^2cosx+2xsinx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'x^2cosx+2xsinx');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x e^x)', 'e^x+xe^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x e^x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x e^x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'e^x+xe^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'e^x+xe^x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'xe^x+e^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'xe^x+e^x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'e^x(1+x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'e^x(1+x)');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '(x+1)e^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '(x+1)e^x');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x^2 e^x)', '2xe^x+x^2e^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^2 e^x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^2 e^x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '2xe^x+x^2e^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '2xe^x+x^2e^x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'x^2e^x+2xe^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'x^2e^x+2xe^x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'e^x(x^2+2x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'e^x(x^2+2x)');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '(x^2+2x)e^x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '(x^2+2x)e^x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'xe^x(x+2)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'xe^x(x+2)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x cos x)', 'cosx-xsinx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x cos x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x cos x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'cosx-xsinx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'cosx-xsinx');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-xsinx+cosx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-xsinx+cosx');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x^3 sin x)', '3x^2sinx+x^3cosx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^3 sin x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^3 sin x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '3x^2sinx+x^3cosx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '3x^2sinx+x^3cosx');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'x^3cosx+3x^2sinx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'x^3cosx+3x^2sinx');

-- Level 5: Quotient Rule
INSERT INTO course_levels (course_id, title, position, rule_text, explanation, tip)
  SELECT @c, 'Quotient Rule', 5, 'd/dx (u / v) = (u'' v - u v'') / v^2', 'For a fraction, the bottom squared goes underneath. On top: derivative of the top times the bottom, minus the top times the derivative of the bottom.', 'The order on top matters: u'' v minus u v''.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_levels WHERE course_id = @c AND title = 'Quotient Rule');
SET @l := (SELECT id FROM course_levels WHERE course_id = @c AND title = 'Quotient Rule' ORDER BY id LIMIT 1);
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 1, 'd/dx (x / (x + 1))', 'u = x and v = x + 1, so u'' = 1 and v'' = 1. Top: 1(x + 1) - x(1) = 1. Answer: 1/(x+1)^2.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (x / (x + 1))');
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 2, 'd/dx (1 / x)', 'u = 1 and v = x, so u'' = 0 and v'' = 1. Top: 0 - 1 = -1. Answer: -1/x^2.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (1 / x)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x / (x + 1))', '1/(x+1)^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x / (x + 1))');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x / (x + 1))' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '1/(x+1)^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '1/(x+1)^2');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '1/(1+x)^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '1/(1+x)^2');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (1 / x)', '-1/x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (1 / x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (1 / x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-1/x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-1/x^2');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-x^-2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-x^-2');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (sin x / x)', '(xcosx-sinx)/x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (sin x / x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (sin x / x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '(xcosx-sinx)/x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '(xcosx-sinx)/x^2');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '(xcosx-sinx)/(x^2)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '(xcosx-sinx)/(x^2)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (e^x / x)', '(xe^x-e^x)/x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (e^x / x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (e^x / x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '(xe^x-e^x)/x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '(xe^x-e^x)/x^2');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'e^x(x-1)/x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'e^x(x-1)/x^2');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '(e^x(x-1))/x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '(e^x(x-1))/x^2');

-- Level 6: Chain Rule
INSERT INTO course_levels (course_id, title, position, rule_text, explanation, tip)
  SELECT @c, 'Chain Rule', 6, 'd/dx f(g(x)) = f''(g(x)) x g''(x)', 'When one function is inside another, differentiate the outside and leave the inside alone, then multiply by the derivative of the inside.', 'Do not forget to multiply by the derivative of the inside.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_levels WHERE course_id = @c AND title = 'Chain Rule');
SET @l := (SELECT id FROM course_levels WHERE course_id = @c AND title = 'Chain Rule' ORDER BY id LIMIT 1);
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 1, 'd/dx (2x + 1)^3', 'Outside: the power 3 comes down, giving 3(2x + 1)^2. Inside derivative: 2. Answer: 6(2x + 1)^2.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (2x + 1)^3');
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 2, 'd/dx (sin 3x)', 'Outside: sin gives cos 3x. Inside derivative: 3. Answer: 3cos(3x).' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'd/dx (sin 3x)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (x^2 + 1)^3', '6x(x^2+1)^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^2 + 1)^3');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (x^2 + 1)^3' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '6x(x^2+1)^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '6x(x^2+1)^2');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '(x^2+1)^2(6x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '(x^2+1)^2(6x)');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '6(x^2+1)^2x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '6(x^2+1)^2x');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (sin 2x)', '2cos(2x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (sin 2x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (sin 2x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '2cos(2x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '2cos(2x)');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '2cos2x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '2cos2x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'cos(2x)2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'cos(2x)2');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (3x + 1)^4', '12(3x+1)^3' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (3x + 1)^4');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (3x + 1)^4' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '12(3x+1)^3' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '12(3x+1)^3');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '(3x+1)^312' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '(3x+1)^312');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (e^(2x))', '2e^(2x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (e^(2x))');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (e^(2x))' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '2e^(2x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '2e^(2x)');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '2e^2x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '2e^2x');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, 'e^(2x)2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = 'e^(2x)2');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'd/dx (cos(x^2))', '-2xsin(x^2)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'd/dx (cos(x^2))');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'd/dx (cos(x^2))' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-2xsin(x^2)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-2xsin(x^2)');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-2xsinx^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-2xsinx^2');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-sin(x^2)2x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-sin(x^2)2x');

-- Level 7: Second Derivative
INSERT INTO course_levels (course_id, title, position, rule_text, explanation, tip)
  SELECT @c, 'Second Derivative', 7, 'f''''(x) is the derivative of f''(x)', 'Differentiate once to get f'', then differentiate that result again.', 'The second derivative shows how the slope itself is changing.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_levels WHERE course_id = @c AND title = 'Second Derivative');
SET @l := (SELECT id FROM course_levels WHERE course_id = @c AND title = 'Second Derivative' ORDER BY id LIMIT 1);
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 1, 'Second derivative of x^3', 'First: 3x^2. Second: 6x.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'Second derivative of x^3');
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 2, 'Second derivative of cos x', 'First: -sin x. Second: -cos x.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'Second derivative of cos x');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'Second derivative of x^3', '6x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'Second derivative of x^3');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'Second derivative of x^3' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '6x' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '6x');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'Second derivative of x^4', '12x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'Second derivative of x^4');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'Second derivative of x^4' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '12x^2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '12x^2');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'Second derivative of sin x', '-sinx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'Second derivative of sin x');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'Second derivative of sin x' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-sinx' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-sinx');
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '-sin(x)' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '-sin(x)');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'f(x) = x^2 + 3x. Find f''''(x)', '2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'f(x) = x^2 + 3x. Find f''''(x)');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'f(x) = x^2 + 3x. Find f''''(x)' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '2' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '2');

-- Level 8: Slope at a Point
INSERT INTO course_levels (course_id, title, position, rule_text, explanation, tip)
  SELECT @c, 'Slope at a Point', 8, 'slope at x = a is f''(a)', 'First find the derivative, then substitute the x value into it.', 'On the Practice page, the orange tangent line has exactly this slope.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_levels WHERE course_id = @c AND title = 'Slope at a Point');
SET @l := (SELECT id FROM course_levels WHERE course_id = @c AND title = 'Slope at a Point' ORDER BY id LIMIT 1);
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 1, 'Slope of y = x^2 at x = 3', 'Derivative: 2x. At x = 3: 2 x 3 = 6.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'Slope of y = x^2 at x = 3');
INSERT INTO level_examples (level_id, position, expression, explanation)
  SELECT @l, 2, 'Slope of y = x^3 at x = 1', 'Derivative: 3x^2. At x = 1: 3 x 1 = 3.' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM level_examples WHERE level_id = @l AND expression = 'Slope of y = x^3 at x = 1');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'Slope of y = x^2 at x = 3', '6' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'Slope of y = x^2 at x = 3');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'Slope of y = x^2 at x = 3' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '6' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '6');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'Slope of y = x^3 at x = 2', '12' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'Slope of y = x^3 at x = 2');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'Slope of y = x^3 at x = 2' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '12' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '12');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'Slope of y = 2x^2 + x at x = 1', '5' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'Slope of y = 2x^2 + x at x = 1');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'Slope of y = 2x^2 + x at x = 1' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '5' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '5');
INSERT INTO course_tasks (level_id, question, answer)
  SELECT @l, 'Slope of y = sin x at x = 0', '1' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_tasks WHERE level_id = @l AND question = 'Slope of y = sin x at x = 0');
SET @t := (SELECT id FROM course_tasks WHERE level_id = @l AND question = 'Slope of y = sin x at x = 0' ORDER BY id LIMIT 1);
INSERT INTO course_task_answers (task_id, answer)
  SELECT @t, '1' FROM DUAL
  WHERE NOT EXISTS (SELECT 1 FROM course_task_answers WHERE task_id = @t AND answer = '1');

