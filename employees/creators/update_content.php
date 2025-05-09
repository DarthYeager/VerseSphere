<?php
   include '../../components/connect.php';
   if(isset($_COOKIE['employee_id'])){
      $employee_id = $_COOKIE['employee_id'];
   }
   else{
      $employee_id = '';
      header('location:../../job/login.php');
   }
   if(isset($_GET['get_id'])){
      $get_id = $_GET['get_id'];
   }
   else{
      $get_id = '';
      header('location:dashboard.php');
   }
   if(isset($_POST['update'])){
      $video_id = $_POST['video_id'];
      $video_id = filter_var($video_id, FILTER_SANITIZE_STRING);
      $status = $_POST['status'];
      $status = filter_var($status, FILTER_SANITIZE_STRING);
      $title = $_POST['title'];
      $title = filter_var($title, FILTER_SANITIZE_STRING);
      $description = $_POST['description'];
      $description = filter_var($description, FILTER_SANITIZE_STRING);
      $playlist = $_POST['playlist'];
      $playlist = filter_var($playlist, FILTER_SANITIZE_STRING);
      $update_content = $conn->prepare("UPDATE `contents` SET title = ?, description = ?, status = ? WHERE content_id = ?");
      $update_content->execute([$title, $description, $status, $video_id]);
      if(!empty($playlist)){
         $update_playlist = $conn->prepare("UPDATE `contents` SET playlist_id = ? WHERE content_id = ?");
         $update_playlist->execute([$playlist, $video_id]);
      }
      $old_thumb = $_POST['old_thumb'];
      $old_thumb = filter_var($old_thumb, FILTER_SANITIZE_STRING);
      $thumb = $_FILES['thumb']['name'];
      $thumb = filter_var($thumb, FILTER_SANITIZE_STRING);
      $thumb_ext = pathinfo($thumb, PATHINFO_EXTENSION);
      $thumb_size = $_FILES['thumb']['size'];
      $thumb_tmp_name = $_FILES['thumb']['tmp_name'];
      $thumb_folder = '../../stream/uploaded_files/'.$thumb;
      if(file_exists($thumb_folder)){
         $rename_thumb = $thumb;
      }
      else {
         $rename_thumb = $thumb;
         move_uploaded_file($thumb_tmp_name, $thumb_folder);
      }
      if(!empty($thumb)){
         if($thumb_size > 2000000){
            $message[] = 'Image Size Is Too Large!';
         }
         else {
            if(!file_exists($thumb_folder)){
               move_uploaded_file($thumb_tmp_name, $thumb_folder);
            }
            $update_thumb = $conn->prepare("UPDATE `contents` SET thumb = ? WHERE content_id = ?");
            $update_thumb->execute([$rename_thumb, $video_id]);
            if($old_thumb != '' AND $old_thumb != $rename_thumb){
               unlink('../../stream/uploaded_files/'.$old_thumb);
            }
         }
      }      
      $old_video = $_POST['old_video'];
      $old_video = filter_var($old_video, FILTER_SANITIZE_STRING);
      $video = $_FILES['video']['name'];
      $video = filter_var($video, FILTER_SANITIZE_STRING);
      $video_ext = pathinfo($video, PATHINFO_EXTENSION);
      $video_tmp_name = $_FILES['video']['tmp_name'];
      $video_folder = '../../stream/uploaded_files/'.$video;
      if(file_exists($video_folder)){
         $rename_video = $video;
      }
      else {
         $rename_video = $video;
         move_uploaded_file($video_tmp_name, $video_folder);
      }
      if(!empty($video)){
         if(!file_exists($video_folder)){
            move_uploaded_file($video_tmp_name, $video_folder);
         }
         $update_video = $conn->prepare("UPDATE `contents` SET video = ? WHERE content_id = ?");
         $update_video->execute([$rename_video, $video_id]);
         if($old_video != '' AND $old_video != $rename_video){
            unlink('../../stream/uploaded_files/'.$old_video);
         }
      }      
      $message[] = 'Content Updated!';
   }
   if(isset($_POST['delete_video'])){
      $delete_id = $_POST['video_id'];
      $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);
      $delete_video_thumb = $conn->prepare("SELECT thumb FROM `contents` WHERE content_id = ? LIMIT 1");
      $delete_video_thumb->execute([$delete_id]);
      $fetch_thumb = $delete_video_thumb->fetch(PDO::FETCH_ASSOC);
      unlink('../../stream/uploaded_files/'.$fetch_thumb['thumb']);
      $delete_video = $conn->prepare("SELECT video FROM `contents` WHERE content_id = ? LIMIT 1");
      $delete_video->execute([$delete_id]);
      $fetch_video = $delete_video->fetch(PDO::FETCH_ASSOC);
      unlink('../../stream/uploaded_files/'.$fetch_video['video']);
      $delete_likes = $conn->prepare("DELETE FROM `likes` WHERE content_id = ?");
      $delete_likes->execute([$delete_id]);
      $delete_comments = $conn->prepare("DELETE FROM `comments` WHERE content_id = ?");
      $delete_comments->execute([$delete_id]);
      $delete_content = $conn->prepare("DELETE FROM `content` WHERE content_id = ?");
      $delete_content->execute([$delete_id]);
      header('location:contents.php');
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Video</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
<?php include 'admin_header.php'; ?>
<section class="video-form">
   <h1 class="heading">Update Content</h1>
   <?php
      $select_videos = $conn->prepare("SELECT * FROM `contents` WHERE content_id = ? AND employee_id = ?");
      $select_videos->execute([$get_id, $employee_id]);
      if($select_videos->rowCount() > 0){
         while($fecth_videos = $select_videos->fetch(PDO::FETCH_ASSOC)){ 
            $video_id = $fecth_videos['content_id'];
   ?>
   <form action="" method="post" enctype="multipart/form-data">
      <input type="hidden" name="video_id" value="<?= $fecth_videos['content_id']; ?>">
      <input type="hidden" name="old_thumb" value="<?= $fecth_videos['thumb']; ?>">
      <input type="hidden" name="old_video" value="<?= $fecth_videos['video']; ?>">
      <p>Update Status <span>*</span></p>
      <select name="status" class="box" required>
         <option value="<?= $fecth_videos['status']; ?>" selected><?= $fecth_videos['status']; ?></option>
         <option value="active">Active</option>
         <option value="deactive">Deactive</option>
      </select>
      <p>Update Title <span>*</span></p>
      <input type="text" name="title" maxlength="100" required placeholder="Enter Video Title" class="box" value="<?= $fecth_videos['title']; ?>">
      <p>Update Description <span>*</span></p>
      <textarea name="description" class="box" required placeholder="Write Description" maxlength="1000" cols="30" rows="10"><?= $fecth_videos['description']; ?></textarea>
      <p>Update Playlist</p>
      <select name="playlist" class="box">
         <option value="<?= $fecth_videos['playlist_id']; ?>" selected>--Select Playlist</option>
         <?php
         $select_playlists = $conn->prepare("SELECT * FROM `playlists` WHERE employee_id = ?");
         $select_playlists->execute([$employee_id]);
         if($select_playlists->rowCount() > 0){
            while($fetch_playlist = $select_playlists->fetch(PDO::FETCH_ASSOC)){
         ?>
         <option value="<?= $fetch_playlist['playlist_id']; ?>"><?= $fetch_playlist['title']; ?></option>
         <?php
            }
         ?>
         <?php
         }
         else{
            echo '<option value="" disabled>No Playlist Created Yet!</option>';
         }
         ?>
      </select>
      <img src="../../stream/uploaded_files/<?= $fecth_videos['thumb']; ?>" alt="">
      <p>Update Thumbnail</p>
      <input type="file" name="thumb" accept="image/*" class="box">
      <video src="../../stream/uploaded_files/<?= $fecth_videos['video']; ?>" controls></video>
      <p>Update Video</p>
      <input type="file" name="video" accept="video/*" class="box">
      <input type="submit" value="update content" name="update" class="btn">
      <div class="flex-btn">
         <a href="view_content.php?get_id=<?= $video_id; ?>" class="option-btn">View Content</a>
         <input type="submit" value="delete content" name="delete_video" class="delete-btn">
      </div>
   </form>
   <?php
         }
      }
      else{
         echo '<p class="empty">Video Not Found! <a href="add_content.php" class="btn" style="margin-top: 1.5rem;">Add Videos</a></p>';
      }
   ?>
</section>
<?php include '../../components/footer.php'; ?>
<script src="admin_script.js"></script>
</body>
</html>