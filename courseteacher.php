<?php
session_start();

// DB connection (adjust to your config)
$host = 'localhost';
$db = 'lms';
$user = 'root';
$pass = '';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

// Handle Chapter upload
if (isset($_POST['upload_chapter'])) {
    $title = $conn->real_escape_string($_POST['chapter_title']);
    $file = $_FILES['chapter_file'];

    if ($file['error'] === 0) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if ($ext === 'pdf') {
            if (!is_dir('chapters')) mkdir('chapters', 0777, true);
            $newName = 'chapters/' . uniqid() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $newName)) {
                $conn->query("INSERT INTO os_chapters (title, filepath) VALUES ('$title', '$newName')");
                $msg_chapter = "Chapter uploaded successfully.";
            } else {
                $msg_chapter = "Failed to save the chapter file.";
            }
        } else {
            $msg_chapter = "Only PDF files are allowed for chapters.";
        }
    } else {
        $msg_chapter = "Error uploading chapter.";
    }
}

// Handle Assignment upload
if (isset($_POST['upload_assignment'])) {
    $title = $conn->real_escape_string($_POST['assignment_title']);
    $file = $_FILES['assignment_file'];

    if ($file['error'] === 0) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'doc', 'docx'];
        if (in_array($ext, $allowed)) {
            if (!is_dir('assignments')) mkdir('assignments', 0777, true);
            $newName = 'assignments/' . uniqid() . '.' . $ext;
            if (move_uploaded_file($file['tmp_name'], $newName)) {
                $conn->query("INSERT INTO os_assignments (title, filepath) VALUES ('$title', '$newName')");
                $msg_assignment = "Assignment uploaded successfully.";
            } else {
                $msg_assignment = "Failed to save the assignment file.";
            }
        } else {
            $msg_assignment = "Only PDF, DOC, DOCX files allowed for assignments.";
        }
    } else {
        $msg_assignment = "Error uploading assignment.";
    }
}

// Fetch data for display
$chapters = $conn->query("SELECT * FROM os_chapters ORDER BY id DESC");
$assignments = $conn->query("SELECT * FROM os_assignments ORDER BY id DESC");
$submissions = $conn->query(
    "SELECT s.id, s.student_name, s.filepath, a.title AS assignment_title 
     FROM os_submissions s 
     JOIN os_assignments a ON s.assignment_id = a.id
     ORDER BY s.id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>OS Course - Teacher Dashboard</title>
<style>
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f7fa; color: #333; margin:0; padding:0;
}
/* 
section { margin-bottom: 2rem; }
h2 {
    border-bottom: 3px solid #005792; padding-bottom: 0.3rem;
    margin-bottom: 1rem; color: #005792;
} */
form {
    display: flex; flex-wrap: wrap; gap: 1rem; align-items: center;
}
label {
    flex: 1 0 120px; font-weight: 600;
}
input[type=text], input[type=file] {
    flex: 3 0 250px; padding: 0.5rem;
    border-radius: 5px; border: 1px solid #bbb;
    font-size: 1rem;
}
button {
    background: #005792; color: white; border: none;
    padding: 0.6rem 1.2rem; border-radius: 5px;
    cursor: pointer; font-weight: 600;
    transition: background-color 0.3s ease;
}
button:hover { background: #003f5c; }
.message { margin-top: 0.5rem; color: green; font-weight: 600; }
table {
    width: 100%; border-collapse: collapse; margin-top: 1rem;
}
th, td {
    border: 1px solid #ddd; padding: 0.7rem; text-align: left;
}
th { background: #005792; color: white; }
a.file-link {
    color: #005792; font-weight: 600; text-decoration: none;
}
a.file-link:hover { text-decoration: underline; }
.placeholder {
    border: 2px dashed #bbb; padding: 1.5rem;
    text-align: center; color: #777; font-style: italic;
    border-radius: 8px; background: #f9f9f9; margin-top: 1rem;
}
.des{
  text-align: center;
  font-size: 20px;
}
}
</style>
</head>

<body>
<header>
  <h4>operating system</h4>
  <article>The Operating System (OS) course introduces the fundamental concepts, design, and implementation of modern operating systems. 
    Students will explore how an OS manages hardware resources, ensures process coordination, handles memory allocation, and provides security.

This course combines theoretical understanding with hands-on simulation and practical assignments, including memory management,
 process scheduling, and file handling systems. By the end, learners will be able to critically evaluate OS functionalities and
  simulate core algorithms like Banker’s Algorithm, Paging, and Disk Scheduling</article>
<main>

    <h2>Upload Chapter (PDF)</h2>
    <form method="POST" enctype="multipart/form-data">
        <label for="chapter_title">Chapter Title:</label>
        <input type="text" id="chapter_title" name="chapter_title" required placeholder="Enter chapter title" />
        <label for="chapter_file">Select PDF File:</label>
        <input type="file" id="chapter_file" name="chapter_file" accept=".pdf" required />
        <button type="submit" name="upload_chapter">Upload Chapter</button>
    </form>
    <?php if (!empty($msg_chapter)) echo "<div class='message'>$msg_chapter</div>"; ?>
    <?php if ($chapters->num_rows > 0): ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Title</th><th>File</th></tr>
        </thead>
        <tbody>
            <?php while ($row = $chapters->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><a href="<?= htmlspecialchars($row['filepath']) ?>" target="_blank" class="file-link">View PDF</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>
<br>
<br>
<!-- Upload Assignment -->
<section>
    <h2>Upload Assignment (PDF/DOC/DOCX)</h2>
    <form method="POST" enctype="multipart/form-data">
        <label for="assignment_title">Assignment Title:</label>
        <input type="text" id="assignment_title" name="assignment_title" required placeholder="Enter assignment title" />
        <label for="assignment_file">Select File:</label>
        <input type="file" id="assignment_file" name="assignment_file" accept=".pdf,.doc,.docx" required />
        <button type="submit" name="upload_assignment">Upload Assignment</button>
    </form>
    <?php if (!empty($msg_assignment)) echo "<div class='message'>$msg_assignment</div>"; ?>
    <?php if ($assignments->num_rows > 0): ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Title</th><th>File</th></tr>
        </thead>
        <tbody>
            <?php while ($row = $assignments->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><a href="<?= htmlspecialchars($row['filepath']) ?>" target="_blank" class="file-link">View File</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php endif; ?>
</section>

<!-- View Student Submissions -->
<section>
    <h2>Student Assignment Submissions</h2>
    <?php if ($submissions->num_rows > 0): ?>
    <table>
        <thead>
            <tr><th>ID</th><th>Student Name</th><th>Assignment</th><th>File</th></tr>
        </thead>
        <tbody>
            <?php while ($row = $submissions->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['student_name']) ?></td>
                <td><?= htmlspecialchars($row['assignment_title']) ?></td>
                <td><a href="<?= htmlspecialchars($row['filepath']) ?>" target="_blank" class="file-link">View Submission</a></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p>No submissions yet.</p>
    <?php endif; ?>
</section>

<!-- Attendance Section -->
<section>
    <h2>Attendance Management</h2>
    <div class="placeholder">
        <?php 
// session_start(); // start session
$conn = new mysqli("localhost", "root", "", "lms");

// Check if user is logged in
if (!isset($_SESSION['role'])) {
    die("Access denied. Please login first.");
}

$role = $_SESSION['role'];

// ✅ Teacher can mark attendance
if ($role === 'teacher' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = $_POST['date'];
    foreach ($_POST['status'] as $student_id => $status) {
        $course_id = null; // adjust as needed
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, course_id, date, status) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $student_id, $course_id, $date, $status);
        $stmt->execute();
    }
    echo "<p class='success-msg'>Attendance marked successfully!</p>";
}

// ✅ Fetch students with role = 'user' only
$students = $conn->query("SELECT * FROM user WHERE role = 'user'");

// ✅ Optional: View attendance report
if (isset($_GET['id']) && $role === 'user') {
    $student_id = intval($_GET['id']);

    $result = $conn->query("SELECT COUNT(*) as total FROM attendance WHERE student_id = $student_id");
    $total_days = $result->fetch_assoc()['total'];

    $result = $conn->query("SELECT COUNT(*) as present FROM attendance WHERE student_id = $student_id AND status = 'Present'");
    $present_days = $result->fetch_assoc()['present'];

    $percentage = $total_days > 0 ? round(($present_days / $total_days) * 100, 2) : 0;

    echo "<h3>Attendance Report for Student ID: $student_id</h3>";
    echo "<p>Total Attendance Days: $total_days</p>";
    echo "<p>Present Days: $present_days</p>";
    echo "<p>Attendance Percentage: $percentage%</p><hr>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Attendance Management</title>
<style>
    
  body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #e0f7ff, #ffffff);
    min-height: 100vh;
    padding: 40px 20px;
    /* display: flex; */
    /* justify-content: center; */
    /* align-items: flex-start; */
  }
  /* .container {
    width: 100%;
    max-width: 900px; */
  }
  h1, h2 {
    text-align: center;
    color: #2c3e50;
  }
  /* .card {
    background: rgba(255, 255, 255, 0.75);
    backdrop-filter: blur(8px);
    border-radius: 16px;
    padding: 25px;
    margin-bottom: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    transition: transform 0.3s ease;
  } */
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


    /* Reset and base styles */
    /* * {
        box-sizing: border-box;
    }
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #6b8dd6, #b2d4ff);
        color: #333;
        margin: 0;
        padding: 30px;
        min-height: 100vh;
    } */

    /* Page title */
    h2, h3 {
        background: rgba(255, 255, 255, 0.85);
        padding: 15px 20px;
        border-radius: 8px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.2);
        max-width: 600px;
        margin-bottom: 25px;
        font-weight: 700;
        color: #2c3e50;
        text-align: center;
        user-select: none;
    }

    /* Success message */
    .success-msg {
        max-width: 600px;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
        color: #155724;
        padding: 12px 18px;
        border-radius: 6px;
        margin-bottom: 20px;
        text-align: center;
        font-weight: 600;
    }

    /* Table styling */
    table {
        border-collapse: collapse;
        width: 100%;
        max-width: 700px;
        background: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgb(0 0 0 / 0.1);
        margin-bottom: 25px;
    }
    th, td {
        padding: 14px 18px;
        text-align: left;
        border-bottom: 1px solid #eaeaea;
        font-size: 1rem;
        user-select: none;
    }
    th {
        background-color: #4a90e2;
        color: #fff;
        font-weight: 600;
    }
    tr:hover {
        background-color: #f0f7ff;
    }

    /* Form and input styles */
    form {
        max-width: 700px;
        background: rgba(255, 255, 255, 0.9);
        padding: 20px 25px;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgb(0 0 0 / 0.15);
    }

    label {
        font-weight: 600;
        display: block;
        margin-bottom: 12px;
        font-size: 1.1rem;
        user-select: none;
    }
    input[type="date"] {
        padding: 8px 12px;
        font-size: 1rem;
        border: 1.5px solid #4a90e2;
        border-radius: 6px;
        transition: border-color 0.3s ease;
        outline: none;
    }
    input[type="date"]:focus {
        border-color: #003c8f;
    }

    /* Radio buttons */
    input[type="radio"] {
        transform: scale(1.2);
        margin-right: 6px;
        cursor: pointer;
    }

    /* Button styling */
    button[type="submit"] {
        background-color: #4a90e2;
        color: white;
        border: none;
        padding: 14px 28px;
        font-size: 1.1rem;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 700;
        transition: background-color 0.3s ease;
        user-select: none;
        display: block;
        margin: 0 auto;
        margin-top: 15px;
        box-shadow: 0 6px 10px rgb(74 144 226 / 0.6);
    }
    button[type="submit"]:hover {
        background-color: #003c8f;
        box-shadow: 0 8px 20px rgb(0 60 143 / 0.8);
    }

    /* Message for users */
    p {
        max-width: 600px;
        background: rgba(255, 255, 255, 0.85);
        padding: 18px 22px;
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.12);
        font-size: 1.1rem;
        font-weight: 600;
        color: #2c3e50;
        max-width: 600px;
        margin: 30px auto 0 auto;
        text-align: center;
        user-select: none;
    }
</style>
</head>
<body>

<?php if ($role === 'teacher'): ?>
<!-- ✅ Attendance Form for Teacher -->
<h2>Mark Attendance</h2>
<form method="POST">
    <label>Date: <input type="date" name="date" required></label><br>
    <table>
        <thead>
            <tr><th>Name</th><th>Present</th><th>Absent</th></tr>
        </thead>
        <tbody>
        <?php while ($row = $students->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></td>
                <td><input type="radio" name="status[<?= $row['id'] ?>]" value="Present" required></td>
                <td><input type="radio" name="status[<?= $row['id'] ?>]" value="Absent"></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    <button type="submit">Submit Attendance</button>
</form>

<?php elseif ($role === 'user'): ?>
    <p>Welcome, student. You can view your attendance records only.</p>
<?php else: ?>
    <p>Access restricted. Only teachers or students allowed.</p>
<?php endif; ?>

</body>
</html>

    </div>
</section>

<!-- Banker's Algorithm Simulator -->
<section>
    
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
