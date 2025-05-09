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
      header('location:playlists.php');
   }
   if(isset($_POST['submit'])){
      $title = $_POST['title'];
      $title = filter_var($title, FILTER_SANITIZE_STRING);
      $description = $_POST['description'];
      $description = filter_var($description, FILTER_SANITIZE_STRING);
      $status = $_POST['status'];
      $status = filter_var($status, FILTER_SANITIZE_STRING);
      $update_playlist = $conn->prepare("UPDATE `playlists` SET title = ?, description = ?, status = ? WHERE playlist_id = ?");
      $update_playlist->execute([$title, $description, $status, $get_id]);
      $old_image = $_POST['old_image'];
      $old_image = filter_var($old_image, FILTER_SANITIZE_STRING);
      $image = $_FILES['image']['name'];
      $image = filter_var($image, FILTER_SANITIZE_STRING);
      $image_tmp_name = $_FILES['image']['tmp_name'];
      $image_size = $_FILES['image']['size'];
      $image_folder = '../../stream/uploaded_files/' . $image;
      if (!empty($image)) {
         if ($image_size > 2000000) {
            $message[] = 'Image Size Is Too Large!';
         }
         else {
            if (!file_exists($image_folder)) {
               move_uploaded_file($image_tmp_name, $image_folder);
               $update_image = $conn->prepare("UPDATE `playlists` SET thumb = ? WHERE playlist_id = ?");
               $update_image->execute([$image, $get_id]);
               if ($old_image != '' && $old_image != $image) {
                  @unlink('../../stream/uploaded_files/' . $old_image);
               }
            }
            else {
               $update_image = $conn->prepare("UPDATE `playlists` SET thumb = ? WHERE playlist_id = ?");
               $update_image->execute([$image, $get_id]);
               if ($old_image != '' && $old_image != $image) {
                  @unlink('../../stream/uploaded_files/' . $old_image);
               }
               $message[] = 'Duplicate image detected, using existing one.';
            }
         }
      }
      $message[] = 'Playlist Updated!';  
   }
   if(isset($_POST['delete'])){
      $delete_id = $_POST['playlist_id'];
      $delete_id = filter_var($delete_id, FILTER_SANITIZE_STRING);
      $delete_playlist_thumb = $conn->prepare("SELECT * FROM `playlists` WHERE playlist_id = ? LIMIT 1");
      $delete_playlist_thumb->execute([$delete_id]);
      $fetch_thumb = $delete_playlist_thumb->fetch(PDO::FETCH_ASSOC);
      unlink('../../stream/uploaded_files/'.$fetch_thumb['thumb']);
      $delete_bookmark = $conn->prepare("DELETE FROM `bookmarks` WHERE playlist_id = ?");
      $delete_bookmark->execute([$delete_id]);
      $delete_playlist = $conn->prepare("DELETE FROM `playlists` WHERE playlist_id = ?");
      $delete_playlist->execute([$delete_id]);
      header('location:playlists.php');
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Playlist</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css">
   <link rel="stylesheet" href="admin_style.css">
</head>
<body>
<?php include 'admin_header.php'; ?>
<section class="playlist-form">
   <h1 class="heading">Update Playlist</h1>
   <?php
         $select_playlist = $conn->prepare("SELECT * FROM `playlists` WHERE playlist_id = ?");
         $select_playlist->execute([$get_id]);
         if($select_playlist->rowCount() > 0){
         while($fetch_playlist = $select_playlist->fetch(PDO::FETCH_ASSOC)){
            $playlist_id = $fetch_playlist['playlist_id'];
            $count_videos = $conn->prepare("SELECT * FROM `contents` WHERE playlist_id = ?");
            $count_videos->execute([$playlist_id]);
            $total_videos = $count_videos->rowCount();
      ?>
   <form action="" method="post" enctype="multipart/form-data">
      <input type="hidden" name="old_image" value="<?= $fetch_playlist['thumb']; ?>">
      <p>Playlist Status <span>*</span></p>
      <select name="status" class="box" required>
         <option value="<?= $fetch_playlist['status']; ?>" selected><?= $fetch_playlist['status']; ?></option>
         <option value="active">Active</option>
         <option value="deactive">Deactive</option>
      </select>
      <p>Playlist Title <span>*</span></p>
      <input type="text" name="title" maxlength="100" required placeholder="Enter Playlist Title" value="<?= $fetch_playlist['title']; ?>" class="box">
      <p>Playlist Description <span>*</span></p>
      <textarea name="description" class="box" required placeholder="Write Description" maxlength="1000" cols="30" rows="10"><?= $fetch_playlist['description']; ?></textarea>
      <p>Playlist Thumbnail <span>*</span></p>
      <div class="thumb">
         <span><?= $total_videos; ?></span>
         <img src="../../stream/uploaded_files/<?= $fetch_playlist['thumb']; ?>" alt="">
      </div>
      <input type="file" name="image" accept="image/*" class="box">
      <input type="submit" value="update playlist" name="submit" class="btn">
      <div class="flex-btn">
         <input type="submit" value="delete" class="delete-btn" onclick="return confirm('delete this playlist?');" name="delete">
         <a href="view_playlist.php?get_id=<?= $playlist_id; ?>" class="option-btn">View Playlist</a>
      </div>
   </form>
   <?php
      } 
   }
   else{
      echo '<p class="empty">No Playlist Added Yet!</p>';
   }
   ?>
</section>
<?php include '../../components/footer.php'; ?>
<script src="admin_script.js"></script>
</body>
</html>