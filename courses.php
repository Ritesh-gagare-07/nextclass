
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Courses</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 20px;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: #333;
    }

    .course-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 100px;
      max-width: 1200px;
      margin: 0 auto;
    }

    .course-card {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      padding: 20px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .course-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 18px rgba(0,0,0,0.15);
    }

    .course-title {
      font-size: 1.4rem;
      font-weight: bold;
      margin-bottom: 10px;
      color: #2c3e50;
    }

    .course-desc {
      flex-grow: 1;
      color: #555;
      font-size: 0.95rem;
      margin-bottom: 20px;
    }

    .bttn {
      padding: 10px 15px;
      background-color:rgb(16, 47, 161);
      color: white;
      text-align: center;
      border: none;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s;
    }

    .bttn:hover {
      background-color:rgb(65, 155, 233);
    }
  </style>
</head>
<body>
<?php include 'partials/_nav.php' ;?>   

<br><br>
  <h1>Available Courses</h1>
  <br><br>

</body>
</html>

<?php
// Example inside courses.php
include 'partials/_dbconnect.php'; // Your DB connection file
$result = mysqli_query($conn, "SELECT * FROM courses");

while($row = mysqli_fetch_assoc($result)) {
  echo "
    <div class='course-card'>
      <div class='course-title'>{$row['title']}</div>
      <div class='course-desc'>" . substr($row['description'], 0, 100) . "...</div>
      <a href='course_detail.php?course_id={$row['course_id']}' class='bttn'>View Course</a>
    </div>
  ";
}
?>
<?php require 'partials/_footer.php' ?>

