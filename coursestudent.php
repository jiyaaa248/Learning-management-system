<?php
session_start();

// DB connection (adjust accordingly)
$host = 'localhost';
$db = 'lms';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

// Handle Assignment submission
$msg_submission = '';
if (isset($_POST['submit_assignment'])) {
    $student_name = $conn->real_escape_string($_POST['student_name']);
    $assignment_id = intval($_POST['assignment_id']);
    $file = $_FILES['submission_file'];

    if ($file['error'] === 0) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx'];
        if (in_array($ext, $allowed)) {
            if (!is_dir('submissions')) mkdir('submissions', 0777, true);
            $newName = 'submissions/' . uniqid() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $newName)) {
                $conn->query("INSERT INTO os_submissions (student_name, assignment_id, filepath) VALUES ('$student_name', $assignment_id, '$newName')");
                $msg_submission = "Assignment submitted successfully.";
            } else {
                $msg_submission = "Failed to save submission file.";
            }
        } else {
            $msg_submission = "Only PDF, DOC, DOCX files are allowed for submissions.";
        }
    } else {
        $msg_submission = "Error uploading submission.";
    }
}

// Fetch chapters & assignments
$chapters = $conn->query("SELECT * FROM os_chapters ORDER BY id DESC");
$assignments = $conn->query("SELECT * FROM os_assignments ORDER BY id DESC");

// Fetch polling options example (replace with your polling DB & logic)
$polls = $conn->query("SELECT * FROM poll_votes ");

// Fetch if student already voted (for demo, no user login, so skip)

// (Banker's Algorithm can be linked or embedded)

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>OS Course - Student Dashboard</title>
<style>

    .poll-box {
      max-width: 480px;
      margin: 60px auto;
      padding: 30px;
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 8px 28px rgba(0, 0, 0, 0.08);
    }

    .poll-box h4 {
      text-align: center;
      margin-bottom: 25px;
      color: #212529;
    }

    .form-check {
      background: #f0f4f8;
      padding: 12px;
      border-radius: 10px;
      margin-bottom: 12px;
      transition: 0.2s ease;
      border: 1px solid #ccc;
    }

    .form-check:hover {
      background: #e2ecf7;
      border-color: #007bff;
    }

    .submit-btn {
      width: 100%;
      margin-top: 20px;
      padding: 12px;
      border-radius: 30px;
      font-weight: 600;
      background: #007bff;
      color: white;
      transition: 0.3s;
    }

    .submit-btn:hover {
      background: #0056b3;
    }

    .poll-result {
      margin-top: 20px;
      padding: 15px;
      background-color: #eafaf1;
      border-left: 5px solid #28a745;
      border-radius: 10px;
      display: none;
      font-weight: 500;
      color: #2e7d32;
    }
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #e0f7ff, #ffffff);
    min-height: 100vh;
    padding: 40px 20px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
  }
  .container {
    width: 100%;
    max-width: 900px;
  }
 
  /* .card {
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s ease; */
  }
  .card:hover { transform: scale(1.01); }
  label { font-weight: 600; display: block; margin-top: 10px; color: #333; }
  input[type="number"], input[type="text"], select {
    width: 100%;
    padding: 10px;
    font-size: 14px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    box-sizing: border-box;
  }
  table { border-collapse: collapse; margin-bottom: 15px; width: 100%; }
  td { padding: 4px; }
  td input {
    width: 60px;
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 6px;
    text-align: center;
    font-size: 14px;
  }
  button {
    background-color: #3498db;
    color: white;
    padding: 10px 20px;
    font-size: 16px;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
    width: 100%;
  }
  button:hover { background-color: #2980b9; transform: scale(1.05); }
  .hidden { display: none; }
  #output, #requestOutput {
    white-space: pre-wrap;
    font-family: monospace;
    background-color: #eafaf1;
    border-left: 5px solid #27ae60;
    padding: 15px;
    border-radius: 6px;
    margin-top: 10px;
    min-height: 80px;
  }
  .flex-row {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }
  .flex-item {
    flex: 1 1 60px;
    min-width: 60px;
  }
/* header {
    background: #007acc; color: #fff; padding: 1rem 2rem;
    text-align: center; font-size: 1.8rem; font-weight: bold;
}
main {
    max-width: 1100px; margin: 2rem auto; background: #fff;
    padding: 1rem 2rem; border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
} */
section { margin-bottom: 2rem; }
h2 {
    border-bottom: 3px solid #007acc; padding-bottom: 0.3rem;
    margin-bottom: 1rem; color: #007acc;
}
table {
    width: 100%; border-collapse: collapse; margin-top: 1rem;
}
th, td {
    border: 1px solid #ddd; padding: 0.7rem; text-align: left;
}
th { background: #007acc; color: white; }
a.file-link {
    color: #007acc; font-weight: 600; text-decoration: none;
}
a.file-link:hover { text-decoration: underline; }
form {
    margin-top: 1rem;
    display: flex; flex-wrap: wrap; gap: 1rem; align-items: center;
}
input[type=text], select, input[type=file] {
    flex: 1 0 200px; padding: 0.5rem;
    border-radius: 5px; border: 1px solid #bbb;
    font-size: 1rem;
}
button {
    background: #007acc; color: white; border: none;
    padding: 0.6rem 1.2rem; border-radius: 5px;
    cursor: pointer; font-weight: 600;
    transition: background-color 0.3s ease;
}
button:hover { background: #005f99; }
.message {
    margin-top: 0.5rem; color: green; font-weight: 600;
}
.placeholder {
    border: 2px dashed #bbb; padding: 1.5rem;
    text-align: center; color: #777; font-style: italic;
    border-radius: 8px; background: #f9f9f9; margin-top: 1rem;
}
</style>
</head>
<body>



<main>
<h3>The Operating System (OS) course introduces the fundamental concepts, design, and implementation of modern operating systems.
<p>The Operating System (OS) course introduces the fundamental concepts, design, and implementation of modern operating systems. 
    Students will explore how an OS manages hardware resources, ensures process coordination, handles memory allocation, and provides security.

This course combines theoretical understanding with hands-on simulation and practical assignments, including memory management,
 process scheduling, and file handling systems. By the end, learners will be able to critically evaluate OS functionalities and
  simulate core algorithms like Banker’s Algorithm, Paging, and Disk Scheduling.</p>
<section>
    <h2>Available Chapters</h2>
    <?php if ($chapters->num_rows > 0): ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Title</th><th>Download</th></tr>
        </thead>
        <tbody>
            <?php while ($row = $chapters->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><a href="<?= htmlspecialchars($row['filepath']) ?>" target="_blank" class="file-link">Download PDF</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No chapters uploaded yet.</p>
    <?php endif; ?>
</section>

<!-- Assignments Section -->
<section>
    <h2>Assignments</h2>
    <?php if ($assignments->num_rows > 0): ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Title</th><th>Download</th></tr>
        </thead>
        <tbody>
            <?php while ($row = $assignments->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><a href="<?= htmlspecialchars($row['filepath']) ?>" target="_blank" class="file-link">Download</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Assignment Submission Form -->
    <h3>Submit Your Assignment</h3>
    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="student_name" placeholder="Your Full Name" required />
        <select name="assignment_id" required>
            <option value="">Select Assignment</option>
            <?php
            // Rewind pointer for assignment options
            $assignments->data_seek(0);
            while ($row = $assignments->fetch_assoc()) {
                echo "<option value='{$row['id']}'>" . htmlspecialchars($row['title']) . "</option>";
            }
            ?>
        </select>
        <input type="file" name="submission_file" accept=".pdf,.doc,.docx" required />
        <button type="submit" name="submit_assignment">Submit Assignment</button>
    </form>
    <?php if ($msg_submission) echo "<div class='message'>$msg_submission</div>"; ?>

    <?php else: ?>
        <p>No assignments uploaded yet.</p>
    <?php endif; ?>
</section>

<!-- Polling Section (Simple placeholder example) -->
<section>
    <h2>Polling Section</h2>
    <div class="placeholder">
        <div class="poll-box">
  <h4>📊 Which Operating System Topic Should We Discuss Next?</h4>
  <form id="pollForm" method="POST" action="save_poll.php">
    <div class="form-check">
      <input class="form-check-input" type="radio" name="poll_option" value="Process Scheduling" id="option1">
      <label class="form-check-label" for="option1">Process Scheduling</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="poll_option" value="Memory Management" id="option2">
      <label class="form-check-label" for="option2">Memory Management</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="poll_option" value="Deadlock Handling" id="option3">
      <label class="form-check-label" for="option3">Deadlock Handling</label>
    </div>
    <div class="form-check">
      <input class="form-check-input" type="radio" name="poll_option" value="File System" id="option4">
      <label class="form-check-label" for="option4">File System</label>
    </div>
    <button type="submit" class="btn submit-btn">Submit Vote</button>
  </form>
  <div class="poll-result" id="pollResult">✅ Thank you for voting!</div>
</div>

<script>
  const form = document.getElementById('pollForm');
  const result = document.getElementById('pollResult');
  form.addEventListener('submit', function (e) {
    result.style.display = 'block';
  });
</script>


    </div>
</section>

<!-- Banker's Algorithm Simulator -->
<section>
    <h2>Banker's Algorithm Simulator</h2>
    <div class="placeholder">
    
<div class="container">
  <h1>💻 Banker's Algorithm Simulator</h1>

  <!-- Step 1: Configuration -->
  <div id="step1" class="card">
    <!-- <h2>Step 1: Configure System</h2> -->
    <label>Number of Processes:</label>
    <input type="number" id="processes" min="1" value="5" />
    <label>Number of Resource Types:</label>
    <input type="number" id="resources" min="1" value="3" />
    <button onclick="generateMatrixInputs()">Next ➡️</button>
  </div>

  <!-- Step 2: Input Matrices -->
  <div id="step2" class="card hidden">
    <h2> Input Matrices</h2>
    <div id="matrixInputs"></div>
    <button onclick="calculateBankers()">✅ Calculate Safe Sequence</button>
  </div>

  <!-- Step 3: Display Result -->
  <div id="step3" class="card hidden">
    <h2>Safe Sequence Result</h2>
    <div id="output"></div>
    <button onclick="showRequestStep()">Next: Request Simulation ➡️</button>
    <button onclick="resetAll()" style="margin-top:10px; background:#e74c3c;">Reset</button>
  </div>

  <!-- Step 4: Resource Request Simulation -->
  <div id="step4" class="card hidden">
    <h2>Step 4: Process Resource Request Simulation</h2>
    <label>Select Process:</label>
    <select id="processSelect"></select>

    <label>Request Resources:</label>
    <div id="requestInputs" class="flex-row"></div>

    <button onclick="checkResourceRequest()">Check Request Safety</button>
    <div id="requestOutput"></div>

    <button onclick="resetAll()" style="margin-top:10px; background:#e74c3c;">Reset All</button>
  </div>
</div>

<script>
  let n, m; // processes and resources
  let alloc = [], max = [], available = [], need = [];

  function generateMatrixInputs() {
    n = parseInt(document.getElementById("processes").value);
    m = parseInt(document.getElementById("resources").value);
    if (isNaN(n) || n < 1 || isNaN(m) || m < 1) {
      alert("Please enter valid numbers greater than 0");
      return;
    }

    const container = document.getElementById("matrixInputs");
    container.innerHTML = "";

    const createTable = (title, id) => {
      let html = `<h3>${title}</h3><table id="${id}">`;
      // header row with resource letters A B C ...
      html += "<tr>";
      for(let r=0; r<m; r++){
        html += `<th>${String.fromCharCode(65 + r)}</th>`;
      }
      html += "</tr>";
      // rows for processes
      for (let i = 0; i < n; i++) {
        html += "<tr>";
        for (let j = 0; j < m; j++) {
          html += `<td><input type="number" min="0" value="0" /></td>`;
        }
        html += "</tr>";
      }
      html += "</table>";
      return html;
    };

    container.innerHTML += createTable("Allocation Matrix", "allocTable");
    container.innerHTML += createTable("Max Matrix", "maxTable");
    container.innerHTML += `<h3>Available Resources (space separated)</h3>`;
    container.innerHTML += `<input type="text" id="available" placeholder="e.g. 3 3 2" />`;

    document.getElementById("step1").classList.add("hidden");
    document.getElementById("step2").classList.remove("hidden");
    document.getElementById("step3").classList.add("hidden");
    document.getElementById("step4").classList.add("hidden");
  }

  function parseTable(id) {
    const rows = document.querySelectorAll(`#${id} tr`);
    // skip header row, start from 1
    return Array.from(rows).slice(1).map(row =>
      Array.from(row.querySelectorAll("input")).map(input => parseInt(input.value))
    );
  }

  function calculateBankers() {
    alloc = parseTable("allocTable");
    max = parseTable("maxTable");
    const availInput = document.getElementById("available").value.trim();
    if(!availInput) {
      alert("Please enter available resources");
      return;
    }
    available = availInput.split(/\s+/).map(Number);
    if (available.length !== m || available.some(isNaN)) {
      alert("Available resources input is invalid or incomplete");
      return;
    }

    // Calculate Need matrix = Max - Allocation
    need = max.map((row, i) => row.map((val, j) => val - alloc[i][j]));

    // Banker’s Algorithm Core
    let work = [...available];
    let finish = Array(n).fill(false);
    let safeSeq = [];
    let steps = "";

    let changed;
    do {
      changed = false;
      for (let i = 0; i < n; i++) {
        if (!finish[i] && need[i].every((v, j) => v <= work[j])) {
          steps += `✔️ P${i} can be safely executed.\n`;
          work = work.map((w, j) => w + alloc[i][j]);
          finish[i] = true;
          safeSeq.push("P" + i);
          steps += `➡️ Work updated: [${work.join(", ")}]\n\n`;
          changed = true;
        }
      }
    } while (changed);

    const output = document.getElementById("output");
    if (finish.every(v => v)) {
      output.innerText =
        `✅ System is in Safe State\nSafe Sequence: ${safeSeq.join(" → ")}\n\n` +
        `🧾 Need Matrix:\n${need.map(row => row.join(" ")).join("\n")}\n\n` +
        steps;
    } else {
      output.innerText = "❌ System is NOT in a safe state.";
    }

    document.getElementById("step2").classList.add("hidden");
    document.getElementById("step3").classList.remove("hidden");
    document.getElementById("step4").classList.add("hidden");
  }

  // Show Request Simulation UI
  function showRequestStep() {
    const select = document.getElementById("processSelect");
    select.innerHTML = "";
    for(let i=0; i<n; i++) {
      let option = document.createElement("option");
      option.value = i;
      option.textContent = "P" + i;
      select.appendChild(option);
    }

    const requestInputsDiv = document.getElementById("requestInputs");
    requestInputsDiv.innerHTML = "";
    for(let j=0; j<m; j++) {
      let input = document.createElement("input");
      input.type = "number";
      input.min = 0;
      input.value = 0;
      input.classList.add("flex-item");
      input.placeholder = String.fromCharCode(65 + j);
      requestInputsDiv.appendChild(input);
    }

    document.getElementById("step3").classList.add("hidden");
    document.getElementById("step4").classList.remove("hidden");
  }

  // Check resource request safety
  function checkResourceRequest() {
    const p = parseInt(document.getElementById("processSelect").value);
    const inputs = document.getElementById("requestInputs").querySelectorAll("input");
    const request = Array.from(inputs).map(i => parseInt(i.value));

    // Validation
    if (request.some(r => isNaN(r) || r < 0)) {
      alert("Enter valid non-negative numbers for the request");
      return;
    }

    const output = document.getElementById("requestOutput");

    // Check request <= need[p]
    if (request.some((r,j) => r > need[p][j])) {
      output.innerText = `❌ Request denied. Process P${p} has exceeded its maximum claim.`;
      return;
    }
    // Check request <= available
    if (request.some((r,j) => r > available[j])) {
      output.innerText = `❌ Request denied. Not enough resources available.`;
      return;
    }

    // Pretend to allocate requested resources
    let availTemp = available.map((a,j) => a - request[j]);
    let allocTemp = alloc.map(row => [...row]);
    let needTemp = need.map(row => [...row]);
    for(let j=0; j<m; j++) {
      allocTemp[p][j] += request[j];
      needTemp[p][j] -= request[j];
    }

    // Run safety check with new allocation
    let work = [...availTemp];
    let finish = Array(n).fill(false);
    let safeSeq = [];
    let changed;
    do {
      changed = false;
      for (let i = 0; i < n; i++) {
        if (!finish[i] && needTemp[i].every((v, j) => v <= work[j])) {
          work = work.map((w, j) => w + allocTemp[i][j]);
          finish[i] = true;
          safeSeq.push("P" + i);
          changed = true;
        }
      }
    } while (changed);

    if (finish.every(v => v)) {
      output.innerText = `✅ Request can be safely granted.\nSafe Sequence: ${safeSeq.join(" → ")}`;
      // Update global state with new allocation!
      available = availTemp;
      alloc = allocTemp;
      need = needTemp;
      // Also update output in Step 3 with new matrices & seq
      document.getElementById("output").innerText =
        `✅ System is in Safe State\nSafe Sequence: ${safeSeq.join(" → ")}\n\n` +
        `🧾 Need Matrix:\n${need.map(row => row.join(" ")).join("\n")}\n\n` +
        `Request simulation applied successfully.\n`;
    } else {
      output.innerText = `❌ Request denied. Granting it leads to an unsafe state.`;
    }
  }

  // Reset everything to start fresh
  function resetAll() {
    alloc = []; max = []; available = []; need = [];
    n = 0; m = 0;
    document.getElementById("processes").value = 5;
    document.getElementById("resources").value = 3;
    document.getElementById("matrixInputs").innerHTML = "";
    document.getElementById("output").innerText = "";
    document.getElementById("requestOutput").innerText = "";
    document.getElementById("step1").classList.remove("hidden");
    document.getElementById("step2").classList.add("hidden");
    document.getElementById("step3").classList.add("hidden");
    document.getElementById("step4").classList.add("hidden");
  }
</script>
</div>
</section>

</main>

</body>
</html>
