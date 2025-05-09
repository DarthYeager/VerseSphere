<?php
   include '../../components/connect.php';
   if (isset($_COOKIE['employee_id'])) {
      $employee_id = $_COOKIE['employee_id'];
   }
   else {
      $employee_id = '';
      header('location:../../job/login.php');
   }
   if (isset($_POST['submit'])) {
      $playlist_id = unique_id();
      $title = $_POST['title'];
      $title = filter_var($title, FILTER_SANITIZE_STRING);
      $description = $_POST['description'];
      $description = filter_var($description, FILTER_SANITIZE_STRING);
      $category = $_POST['category'];
      $category = filter_var($category, FILTER_SANITIZE_STRING);
      $status = $_POST['status'];
      $status = filter_var($status, FILTER_SANITIZE_STRING);
      $image = $_FILES['image']['name'];
      $image = filter_var($image, FILTER_SANITIZE_STRING);
      $image_tmp_name = $_FILES['image']['tmp_name'];
      $image_folder = '../../stream/uploaded_files/' . $image;
      $add_playlist = $conn->prepare("INSERT INTO `playlists`(playlist_id, employee_id, title, description, thumb, status, category) VALUES(?,?,?,?,?,?,?)");
      $add_playlist->execute([$playlist_id, $employee_id, $title, $description, $image, $status, $category]);
      if (!file_exists($image_folder)) {
         move_uploaded_file($image_tmp_name, $image_folder);
      }
      $message[] = 'New Playlist Created!';
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Playlist</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
   <?php include 'admin_header.php'; ?>
   <section class="playlist-form">
      <h1 class="heading">Create Playlist</h1>
      <form action="" method="post" enctype="multipart/form-data">
         <p>Playlist Status <span>*</span></p>
         <select name="status" class="box" required>
            <option value="" selected disabled>-- Select Status --</option>
            <option value="active">Active</option>
            <option value="deactive">Deactive</option>
         </select>
         <p>Playlist Title <span>*</span></p>
         <input type="text" name="title" maxlength="100" required placeholder="Enter Playlist Title" class="box">
         <p>Playlist Description <span>*</span></p>
         <textarea name="description" class="box" required placeholder="Write Description" maxlength="1000" cols="30" rows="10"></textarea>
         <p>Playlist Category <span>*</span></p>
         <select name="category" class="box" required>
            <option value="" selected disabled>-- Select Category --</option>
            <option value="Books & Literature">Books & Literature</option>
            <option value="Creative Writing & Storytelling">Creative Writing & Storytelling</option>
            <option value="Learning & Tutorials">Learning & Tutorials</option>
            <option value="Career & Personal Growth">Career & Personal Growth</option>
            <option value="Talks & Panels">Talks & Panels</option>
            <option value="Community & Vlogs">Community & Vlogs</option>
            <option value="Live Sessions & Webinars">Live Sessions & Webinars</option>
         </select>
         <p>Playlist Thumbnail <span>*</span></p>
         <input type="file" name="image" accept="image/*" required class="box">
         <input type="submit" value="Create Playlist" name="submit" class="btn">
      </form>
   </section>
   <?php include '../../components/footer.php'; ?>
   <script src="admin_script.js"></script>
</body>
</html>