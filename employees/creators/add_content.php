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
      $content_id = unique_id();
      $status = $_POST['status'];
      $status = filter_var($status, FILTER_SANITIZE_STRING);
      $title = $_POST['title'];
      $title = filter_var($title, FILTER_SANITIZE_STRING);
      $description = $_POST['description'];
      $description = filter_var($description, FILTER_SANITIZE_STRING);
      $playlist = $_POST['playlist'];
      $playlist = filter_var($playlist, FILTER_SANITIZE_STRING);
      $thumb = $_FILES['thumb']['name'];
      $thumb = filter_var($thumb, FILTER_SANITIZE_STRING);
      $thumb_tmp_name = $_FILES['thumb']['tmp_name'];
      $thumb_size = $_FILES['thumb']['size'];
      $thumb_folder = '../../stream/uploaded_files/' . $thumb;
      $video = $_FILES['video']['name'];
      $video = filter_var($video, FILTER_SANITIZE_STRING);
      $video_tmp_name = $_FILES['video']['tmp_name'];
      $video_size = $_FILES['video']['size'];
      $video_folder = '../../stream/uploaded_files/' . $video;
      if ($video_size > 50000000) {
         $message[] = 'Video Size Is Too Large!';
      }
      if ($thumb_size > 2000000) {
         $message[] = 'Image Size Is Too Large!';
      }
      else {
         $add_playlist = $conn->prepare("INSERT INTO `contents`(content_id, employee_id, playlist_id, title, description, video, thumb, status) VALUES(?,?,?,?,?,?,?,?)");
         $add_playlist->execute([$content_id, $employee_id, $playlist, $title, $description, $video, $thumb, $status]);
         if (!file_exists($thumb_folder)) {
            move_uploaded_file($thumb_tmp_name, $thumb_folder);
         }
         if (!file_exists($video_folder)) {
            move_uploaded_file($video_tmp_name, $video_folder);
         }
         $message[] = 'New Video Uploaded!';

      }
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Dashboard</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
   <?php include 'admin_header.php'; ?>
   <section class="video-form">
      <h1 class="heading">Upload Content</h1>
      <form action="" method="post" enctype="multipart/form-data">
         <p>Video Status <span>*</span></p>
         <select name="status" class="box" required>
            <option value="" selected disabled>-- Select Status --</option>
            <option value="active">Active</option>
            <option value="deactive">Deactive</option>
         </select>
         <p>Video Title <span>*</span></p>
         <input type="text" name="title" maxlength="100" required placeholder="Enter Video Title" class="box">
         <p>Video Description <span>*</span></p>
         <textarea name="description" class="box" required placeholder="Write Description" maxlength="1000" cols="30" rows="10"></textarea>
         <p>Video Playlist <span>*</span></p>
         <select name="playlist" class="box" required>
            <option value="" disabled selected>--Select Playlist --</option>
            <?php
            $select_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE employee_id = ?");
            $select_playlists->execute([$employee_id]);
            if ($select_playlists->rowCount() > 0) {
               while ($fetch_playlist = $select_playlists->fetch(PDO::FETCH_ASSOC)) {
            ?>
                  <option value="<?= $fetch_playlist['playlist_id']; ?>"><?= $fetch_playlist['title']; ?></option>
               <?php
               }
               ?>
            <?php
            }
            else {
               echo '<option value="" disabled>No Playlist Created Yet!</option>';
            }
            ?>
         </select>
         <p>Select Thumbnail <span>*</span></p>
         <input type="file" name="thumb" accept="image/*" required class="box">
         <p>Select Video <span>*</span></p>
         <input type="file" name="video" accept="video/*" required class="box">
         <input type="submit" value="Upload Video" name="submit" class="btn">
      </form>
   </section>
   <?php include '../../components/footer.php'; ?>
   <script src="admin_script.js"></script>
</body>
</html>