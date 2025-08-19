<?php
session_start(); // Make sure to start the session at the beginning

// Check if user is logged in
if (!isset($_SESSION['username'])) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}

include 'partials/_dbconnect.php'; // Your database connection


$user_id = $_SESSION["user_id"] ?? null;
$course_id = $_GET["course_id"] ?? null;

if (!$user_id || !$course_id) {
    die("Missing user or course ID.");
}
// Get course_id from URL
$course_id = $_GET['course_id'];

// Fetch course details from the courses table
$query_course = "SELECT * FROM courses WHERE course_id = $course_id";
$result_course = mysqli_query($conn, $query_course);

if (!$result_course) {
    die("Error fetching course details: " . mysqli_error($conn));
}

$course = mysqli_fetch_assoc($result_course);

// Fetch all topics from course_topics for this course
$query_topics = "SELECT * FROM course_topics WHERE course_id = $course_id";
$result_topics = mysqli_query($conn, $query_topics);

if (!$result_topics) {
    die("Error fetching course topics: " . mysqli_error($conn));
}

// Check if user is enrolled
$user_id = $_SESSION['user_id']; // Assuming you store user_id in session
$query_enrollment = "SELECT * FROM enrollments WHERE user_id = $user_id AND course_id = $course_id";
$result_enrollment = mysqli_query($conn, $query_enrollment);

// Check if the query was successful
if (!$result_enrollment) {
    die("Error checking enrollment status: " . mysqli_error($conn));
}

$is_enrolled = mysqli_num_rows($result_enrollment) > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo $course['title']; ?></title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f6f8;
      margin: 0;
      padding: 20px;
    }

    h1 { 
      font-family: 'Segoe UI', sans-serif;
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }

    .course-detail {
      display: flex;
      flex-direction: column;
      max-width: 1000px;
      margin: 0 auto;
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }

    .course-detail:hover {
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
    }

    .course-title {
      font-size: 2rem;
      font-weight: bold;
      margin-bottom: 15px;
      color: #2c3e50;
    }

    .course-desc {
      color: #555;
      font-size: 1.1rem;
      margin-bottom: 20px;
    }

    .topics-list {
      margin-top: 20px;
    }

    .topic-item {
      font-size: 1rem;
      margin-bottom: 10px;
      color: #34495e;
      display: flex;
      align-items: center;
      transition: color 0.3s ease;
    }

    .topic-item:hover {
      color: #1abc9c;
    }

    .btn2 {
      padding: 10px 20px;
      background-color: #1abc9c;
      color: white;
      text-align: center;
      border: none;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 500;
      transition: background 0.3s;
      width: 100%;
      cursor: pointer;
    }

    .btn2:hover {
      background-color: #16a085;
    }

    .enroll-btn {
      width: 48%;
      margin-right: 4%;
      background-color: #3498db;
    }

    .start-btn{
      width: 48%;
      background-color: #2ecc71;
    }
  </style>
</head>
<body>
  <?php require 'partials/_nav.php' ?><br><br>


  <h1><?php echo $course['title']; ?></h1>

  <div class="course-detail">
    <div class="course-title"><?php echo $course['title']; ?></div>
    <div class="course-desc"><?php echo $course['description']; ?></div>

    <div class="topics-list">
      <h3>Topics Covered:</h3>
      <?php while ($topic = mysqli_fetch_assoc($result_topics)) { ?>
        <div class="topic-item"><?php echo $topic['title']; ?></div>
      <?php } ?>
    </div>

    <!-- Show Enroll or Start Course button -->
    <div class="btn-container" style="display: flex; justify-content: space-between;">
      <?php if (!$is_enrolled) { ?>
        <a href="enroll.php?course_id=<?php echo $course_id; ?>" class="btn2 enroll-btn">Enroll in Course</a>
      <?php } else { ?>
        <a href="learning.php?course_id=<?php echo $course_id; ?>" class="btn2 start-btn">Start Course</a>
      <?php } ?>
    </div>
  </div>
<br>
  <?php require 'partials/_footer.php' ?>

</body>
</html>
