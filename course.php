<?php
session_start();
$conn = new mysqli("localhost","root","","lms");
if (!$conn->connect_errno) {} else { die("DB error"); }

// Simulated login info (replace with real session)
if(!isset($_SESSION['user'])) {
  $_SESSION['user'] = ['id'=>3,'role'=>'teacher'];
}
$user = $_SESSION['user'];
$role = $user['role'];

// Handle Uploads
$msg = "";
if($_SERVER['REQUEST_METHOD']=='POST') {
  if(isset($_POST['upload_type']) && isset($_FILES['pdf'])) {
    $t = $_POST['upload_type'];
    $dst = ($t=='chapter'?'uploads/chapters/': ($t=='assignment'?'uploads/assignments/':'' ));
    if($dst) {
      if(!is_dir($dst)) mkdir($dst,0777,true);
      $f = $dst.basename($_FILES['pdf']['name']);
      if(move_uploaded_file($_FILES['pdf']['tmp_name'],$f)) $msg="✅ Uploaded ".basename($f);
      else $msg="❌ Upload failed";
    }
  }
  if($role=='teacher' && isset($_POST['attendance']) && isset($_POST['date'])) {
    $date=$_POST['date'];
    foreach($_POST['status'] as $sid=>$st){
      $conn->query("INSERT INTO attendance (student_id,course,date,status)
        VALUES ($sid,'os','$date','".$conn->real_escape_string($st)."')");
    }
    $msg="✅ Attendance recorded";
  }
  if($role=='student' && isset($_FILES['submission'])) {
    if(!is_dir('uploads/submissions/')) mkdir('uploads/submissions/',0777,true);
    $f='uploads/submissions/'.time().'_'.basename($_FILES['submission']['name']);
    if(move_uploaded_file($_FILES['submission']['tmp_name'],$f)) {
      $sid=$user['id'];
      $conn->query("INSERT INTO submissions (student_id,assignment_file) VALUES($sid,'{$conn->real_escape_string($f)}')");
      $msg="✅ Submission uploaded";
    } else $msg="❌ Submission failed";
  }
}
function listFiles($dir){ if(!is_dir($dir)) return []; return array_reverse(glob("$dir*.pdf")); }
$chapters=listFiles('uploads/chapters/');
$assignments=listFiles('uploads/assignments/');
$subs=[];
if($role=='teacher'){
  $r=$conn->query("SELECT s.*,u.first_name,u.last_name FROM submissions s JOIN user u ON s.student_id=u.id ORDER BY submitted_at DESC");
  while($row=$r->fetch_assoc()) $subs[]=$row;
}
$students=[];
if($role=='teacher'){
  $r=$conn->query("SELECT id,first_name,last_name FROM user WHERE role='user'");
  while($row=$r->fetch_assoc()) $students[]=$row;
}
?>
<!DOCTYPE html>
<html><head><meta charset="utf-8">
<title>OS Module | SJA LMS</title>
<style>
:root{--p:#2e3c60;--a:#3498db;--bg:#f4f7fa;--card:#fff;--s:#333}
body{margin:0;font-family:sans-serif;background:var(--bg);color:var(--s)}
header,footer{background:var(--p);color:white;text-align:center;padding:10px}
.container{max-width:1100px;margin:20px auto;padding:0 15px}
.grid{display:grid;grid-gap:20px}
@media(min-width:800px){.grid{grid-template-columns:1fr 1fr}}
.card{background:var(--card);padding:20px;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.1)}
h2{margin-top:0;color:var(--p)}
button{padding:8px 14px;background:var(--a);border:none;color:white;border-radius:5px;cursor:pointer}
button:hover{background:#2a80b9}
.upload-msg{margin:10px 0;padding:10px;background:#dff0d8;color:#3c763d;border-radius:5px}
ul{padding-left:20px}
ul li a{color:var(--a);text-decoration:none}
ul li a:hover{text-decoration:underline}
textarea{width:100%;padding:10px;height:100px;resize:vertical}
iframe,table{width:100%;border-radius:6px}
table{border-collapse:collapse;margin-top:10px}
table th,table td{border:1px solid #ccc;padding:8px;text-align:center}
table th{background:#ecf0f1}
</style>
</head><body>
<header>Operating System Module – Teacher/Student</header>
<div class="container">
<?php if($msg):?><div class="upload-msg"><?=$msg?></div><?php endif;?>

<div class="card"><h2>📘 Course Description</h2>
<p>Learn OS fundamentals: processes, memory, scheduling, deadlock & Banker’s Algorithm.</p></div>

<?php if($role=='teacher'):?>
<div class="grid">
  <div class="card"><h2>📂 Upload Chapter PDF</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="upload_type" value="chapter">
      <input type="file" name="pdf" required><button type="submit">Upload</button>
    </form>
  </div>
  <div class="card"><h2>📝 Upload Assignment PDF</h2>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="upload_type" value="assignment">
      <input type="file" name="pdf" required><button>Upload</button>
    </form>
  </div>
</div>

<div class="card"><h2>📄 Student Submissions</h2>
<?php if($subs):?>
<table><thead><tr><th>Student</th><th>File</th><th>Time</th></tr></thead><tbody>
<?php foreach($subs as $s):?>
<tr><td><?=$s['first_name'].' '.$s['last_name']?></td>
  <td><a href="<?=$s['assignment_file']?>" target="_blank"><?=basename($s['assignment_file'])?></a></td>
  <td><?=$s['submitted_at']?></td></tr>
<?php endforeach;?></tbody></table>
<?php else:?>
<p>No submissions yet.</p>
<?php endif;?></div>

<div class="card"><h2>📊 Attendance</h2>
<form method="POST">
  <input type="date" name="date" required><br><br>
  <table><thead><tr><th>Student</th><th>Present</th><th>Absent</th></tr></thead><tbody>
  <?php foreach($students as $st):?>
  <?php $sid=$st['id'];?>
  <tr><td><?=$st['first_name'].' '.$st['last_name']?></td>
    <td><input type="radio" name="status[<?=$sid?>]" value="Present" required></td>
    <td><input type="radio" name="status[<?=$sid?>]" value="Absent"></td></tr>
  <?php endforeach;?>
  </tbody></table><button type="submit" name="attendance">Save Attendance</button>
</form></div>
<?php endif;?>

<div class="grid">
  <div class="card"><h2>🧮 Banker's Algorithm</h2>
    <textarea id="bankerInput" placeholder="Allocation / Max / Available"></textarea><button onclick="runBanker()">Run</button>
    <div id="bankerOutput" style="margin-top:10px;background:#fff;padding:10px;border:1px solid #ccc"></div>
  </div>

  <div class="card"><h2>🧑‍🎓 Student Area</h2>
    <h3>📂 Chapters</h3><ul>
      <?php foreach($chapters as $c):?><li><a href="<?=$c?>" target="_blank"><?=basename($c)?></a></li><?php endforeach;?>
    </ul>
    <h3>📝 Assignments (Submit Here):</h3>
    <ul><?php foreach($assignments as $a):?><li><?=basename($a)?></li><?php endforeach;?></ul>
    <form method="POST" enctype="multipart/form-data">
      <input type="file" name="submission" accept=".pdf" required>
      <button>Submit Assignment</button>
    </form>
    <h3>🗳️ Polling (Coming soon...)</h3>
  </div>
</div>

<script>
function runBanker(){
  const out = document.getElementById('bankerOutput');
  if(!document.getElementById('bankerInput').value.trim()){
    out.innerText="❌ Enter valid data";return;
  }
  out.innerText="✅ Safe sequence: (placeholder)";
}
</script>
</div>
<footer>© 2025 SJA LMS</footer>
</body></html>
