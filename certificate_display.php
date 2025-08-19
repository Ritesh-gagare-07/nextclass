<?php
$full_name = $_GET['name'] ?? '';
$course_id = $_GET['course_id'] ?? 0;

// Function to get course title
function getCourseTitle($course_id) {
    // Example: Predefined courses, replace with actual database logic
    $courses = [
        1 => "web devlopment - HTML",
        2 => "web devlopment - CSS",
        3 => "web devlopment - JS",
         4 => "UI UX Design",
          5 => "MYSQL"
    ];
    
    return isset($courses[$course_id]) ? $courses[$course_id] : "Unknown Course";
}

// Fetch course title
$course_title = getCourseTitle($course_id);

// Get the current date
$date = date('F j, Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Certificate of Excellence</title>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

  <style>
    body { background:#e0e0e0; padding:40px; }
    .cert {  background:#FFFFE0	; padding:60px; max-width:900px; margin:auto; position:relative; box-shadow:0 8px 22px rgba(0,0,0,0.15); font-family:'Times New Roman', serif; }
    .logo { position:absolute; top:40px; right:40px; height:100px; opacity:.8;}
    .badge { position:absolute; top:40px; left:40px; height:180px; opacity:.8;}
    .title { text-align:center; font-size:36px; font-weight:bold; margin-top:80px; }
    .subtitle { text-align:center; font-size:18px; margin:10px 0 40px; }
    .name { text-align:center; font-size:30px; font-weight:600; margin:40px 0; color:#2c3e50; }
    .course { text-align:center; font-size:24px; margin:20px 0; color:#16a085; }
    .date { position:absolute; bottom:120px; right:60px; font-size:16px; }
    .signature { position:absolute; bottom:40px; left:60px; text-align:center; }
    .signature img { height:60px; }
    .signature .sign-name { display:block; font-size:16px; font-weight:600; }
    .signature .sign-title { font-size:14px; color:#555; }
    .stamp { position:absolute; bottom:40px; right:60px; font-size:14px; color:#888; border:2px dashed #888; padding:8px 12px; border-radius:6px; }
    .download-btn { padding: 12px 20px; font-size: 16px; background: linear-gradient(to right, #007BFF, #00C6FF); color: #fff; border: none; border-radius: 6px; cursor: pointer; transition: background 0.3s ease; }
    .download-btn:hover { background: linear-gradient(to right, #0056b3, #00a8e8); }
  
  </style>
</head>
<body>

<div id="certificate-content" class="cert">
    <img src="liabrary/logo.jpeg" class="logo" alt="ShikshaVerse Logo" />
    <img src="liabrary/badge1.png" class="badge" alt="Certificate Badge" />

    <div class="title">Certificate of Excellence</div>
    <div class="subtitle">This is to certify that</div>

    <div class="name"><?= htmlspecialchars($full_name) ?><br>has successfully completed a course.</div>

    <div class="subtitle">in recognition of the completion of the tutorial :</div>
    <div class="course"><?= htmlspecialchars($course_title) ?></div>

    <div class="date"><?= $date ?></div>

    <div class="signature">
      <img src="liabrary/signature.jpeg" alt="Signature">
      <span class="sign-name">Ritesh Gagare</span>
      <span class="sign-title">Co‑founder, ShikshaVerse</span>
    </div>

    <div class="stamp">Certificate of Excellence by ShikshaVerse</div>
  </div>

  <div style="text-align: center; margin-top: 30px;">
    <button onclick="downloadCertificate()" class="download-btn">📄 Download PDF</button>
  </div>

<script>
  function downloadCertificate() {
    const element = document.getElementById('certificate-content');
    const opt = {
      margin:       0,
      filename:     'certificate_nextclass.pdf',
      image:        { type: 'jpeg', quality: 0.98 },
      html2canvas:  { scale: 2 },
      jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
    };
    html2pdf().set(opt).from(element).save();
  }
</script>

<?php require 'partials/_footer.php';?>

</body>
</html>
