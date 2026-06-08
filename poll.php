<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>OS Poll - LMS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #f8f9fa, #dee2e6);
      font-family: 'Segoe UI', sans-serif;
    }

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
  </style>
</head>
<body>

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

