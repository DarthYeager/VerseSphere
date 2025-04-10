<?php
   include '../components/connect.php';
   session_start();
   $admin_id = $_SESSION['admin_id'];
   if (!isset($admin_id)) {
      header('location:admin_login.php');
   }
   if (isset($_POST['publish']) || isset($_POST['draft'])) {
      $profession = $_POST['profession'];
      $platform = $_POST['platform'];
      $min_salary = $_POST['min_salary'];
      $max_salary = $_POST['max_salary'];
      $place = $_POST['place'];
      $type = $_POST['type'];
      $shift = $_POST['shift'];
      $vacancy = $_POST['vacancy'];
      $requirements = $_POST['requirements'];
      $qualifications = $_POST['qualifications'];
      $skills = $_POST['skills'];
      $status = isset($_POST['publish']) ? 'active' : 'deactive';
      $insert_job = $conn->prepare("INSERT INTO jobs (profession, platform, min_salary, max_salary, place, type, shift, vacancy, requirements, qualifications, skills) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
      $insert_job->execute([$profession, $platform, $min_salary, $max_salary, $place, $type, $shift, $vacancy, $requirements, $qualifications, $skills]);
      $message[] = isset($_POST['publish']) ? 'Job Posted!' : 'Draft Saved!';
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Post Job</title>
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
<?php include '../components/admin_header.php'; ?>
<section class="post-editor">
   <h1 class="heading">Post a New Job</h1>
   <form action="" method="post">
      <p>Profession <span>*</span></p>
      <select name="profession" class="box" required>
         <option value="">-- Select Profession --</option>
         <option value="Video Creators">Video Creators</option>
         <option value="Delivery Personnel">Delivery Personnel</option>
         <option value="Support Team">Support Team</option>
         <option value="Partner Managers">Partner Managers</option>
         <option value="Moderators">Moderators</option>
      </select>
      <p>Platform <span>*</span></p>
      <select name="platform" class="box" required>
         <option value="">-- Select Platform --</option>
         <option value="VerseSphere Store">VerseSphere Store</option>
         <option value="BlogNexus">BlogNexus</option>
         <option value="VerseMakers">VerseMakers</option>
      </select>
      <p>Minimum Salary <span>*</span></p>
      <input type="number" name="min_salary" required class="box">
      <p>Maximum Salary <span>*</span></p>
      <input type="number" name="max_salary" required class="box">
      <p>Workplace <span>*</span></p>
      <select name="place" class="box" required>
         <option value="">-- Select Place --</option>
         <option value="Online">Online</option>
         <option value="Hybrid">Hybrid</option>
      </select>
      <p>Job Type <span>*</span></p>
      <select name="type" class="box" required>
         <option value="">-- Select Type --</option>
         <option value="Part-Time">Part-Time</option>
         <option value="Full-Time">Full-Time</option>
      </select>
      <p>Shift <span>*</span></p>
      <select name="shift" class="box" required>
         <option value="">-- Select Shift --</option>
         <option value="Day">Day</option>
         <option value="Night">Night</option>
      </select>
      <p>Vacancy <span>*</span></p>
      <input type="number" name="vacancy" min="0" required class="box">
      <p>Requirements <span>*</span></p>
      <textarea name="requirements" class="box" required></textarea>
      <p>Qualifications <span>*</span></p>
      <textarea name="qualifications" class="box" required></textarea>
      <p>Skills <span>*</span></p>
      <textarea name="skills" class="box" required></textarea>
      <div class="flex-btn">
         <input type="submit" value="Post Job" name="publish" class="btn">
         <input type="submit" value="Save as Draft" name="draft" class="option-btn">
      </div>
   </form>
</section>
<script src="admin_script.js"></script>
</body>
</html>