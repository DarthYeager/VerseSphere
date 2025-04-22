<?php
include '../components/connect.php';
session_start();
$user_id = $_SESSION['user_id'];
if(!isset($user_id)){
   header('location:../login.php');
}
if(isset($_POST['save'])){
   $post_id = $_GET['post_id'];
   $title = $_POST['title'];
   $title = filter_var($title, FILTER_SANITIZE_STRING);
   $content = $_POST['content'];
   $content = filter_var($content, FILTER_SANITIZE_STRING);
   $category = $_POST['category'];
   $category = filter_var($category, FILTER_SANITIZE_STRING);
   $status = $_POST['status'];
   $status = filter_var($status, FILTER_SANITIZE_STRING);
   $update_post = $conn->prepare("UPDATE `posts` SET title = ?, content = ?, category = ?, status = ? WHERE post_id = ?");
   $update_post->execute([$title, $content, $category, $status, $post_id]);
   $message[] = 'Post Updated!';
   $old_image = $_POST['old_image'];
   $image = $_FILES['image']['name'];
   $image = filter_var($image, FILTER_SANITIZE_STRING);
   $image_size = $_FILES['image']['size'];
   $image_tmp_name = $_FILES['image']['tmp_name'];
   $image_folder = 'uploaded_img/'.$image;
   $select_image = $conn->prepare("SELECT * FROM `posts` WHERE image = ? AND user_id = ?");
   $select_image->execute([$image, $user_id]);
   if(!empty($image)){
      if($image_size > 2000000){
         $message[] = 'Images Size Is Too Large!';
      }
      elseif($select_image->rowCount() > 0 AND $image != ''){
         $message[] = 'Please Rename Your Image!';
      }
      else{
         $update_image = $conn->prepare("UPDATE `posts` SET image = ? WHERE post_id = ?");
         move_uploaded_file($image_tmp_name, $image_folder);
         $update_image->execute([$image, $post_id]);
         if($old_image != $image AND $old_image != ''){
            unlink('uploaded_img/'.$old_image);
         } 
         $message[] = 'Image Updated!';
      }
   }
}
if(isset($_POST['delete_post'])){
   $post_id = $_POST['post_id'];
   $post_id = filter_var($post_id, FILTER_SANITIZE_STRING);
   $delete_image = $conn->prepare("SELECT * FROM `posts` WHERE post_id = ?");
   $delete_image->execute([$post_id]);
   $fetch_delete_image = $delete_image->fetch(PDO::FETCH_ASSOC);
   if($fetch_delete_image['image'] != ''){
      unlink('uploaded_img/'.$fetch_delete_image['image']);
   }
   $delete_post = $conn->prepare("DELETE FROM `posts` WHERE post_id = ?");
   $delete_post->execute([$post_id]);
   $delete_comments = $conn->prepare("DELETE FROM `comments` WHERE post_id = ?");
   $delete_comments->execute([$post_id]);
   $message[] = 'Post deleted successfully!';
}
if(isset($_POST['delete_image'])){
   $empty_image = '';
   $post_id = $_POST['post_id'];
   $post_id = filter_var($post_id, FILTER_SANITIZE_STRING);
   $delete_image = $conn->prepare("SELECT * FROM `posts` WHERE post_id = ?");
   $delete_image->execute([$post_id]);
   $fetch_delete_image = $delete_image->fetch(PDO::FETCH_ASSOC);
   if($fetch_delete_image['image'] != ''){
      unlink('uploaded_img/'.$fetch_delete_image['image']);
   }
   $unset_image = $conn->prepare("UPDATE `posts` SET image = ? WHERE post_id = ?");
   $unset_image->execute([$empty_image, $post_id]);
   $message[] = 'Image deleted successfully!';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Posts</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'components/user_header.php' ?>
<section class="post-editor">
   <h1 class="heading">Edit Post</h1>
   <?php
      $post_id = $_GET['post_id'];
      $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE post_id = ?");
      $select_posts->execute([$post_id]);
      if($select_posts->rowCount() > 0){
         while($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)){
   ?>
   <form action="" method="post" enctype="multipart/form-data">
      <input type="hidden" name="old_image" value="<?= $fetch_posts['image']; ?>">
      <input type="hidden" name="post_id" value="<?= $fetch_posts['post_id']; ?>">
      <p>post status <span>*</span></p>
      <select name="status" class="box" required>
         <option value="<?= $fetch_posts['status']; ?>" selected><?= $fetch_posts['status']; ?></option>
         <option value="active">active</option>
         <option value="deactive">deactive</option>
      </select>
      <p>post title <span>*</span></p>
      <input type="text" name="title" maxlength="100" required placeholder="add post title" class="box" value="<?= $fetch_posts['title']; ?>">
      <p>post content <span>*</span></p>
      <textarea name="content" class="box" required maxlength="10000" placeholder="Write Your Content..." cols="30" rows="10"><?= $fetch_posts['content']; ?></textarea>
      <p>post category <span>*</span></p>
      <select name="category" class="box" required>
         <option value="<?= $fetch_posts['category']; ?>" selected><?= $fetch_posts['category']; ?></option>
         <option value="technology and gadgets">Technology & Gadgets</option>
         <option value="personal development">Personal Development</option>
         <option value="health and wellness">Health & Wellness</option>
         <option value="book reviews and recommendations">Book Reviews & Recommendations</option>
         <option value="education and study tips">Education & Study Tips</option>
         <option value="finance and investment">Finance & Investment</option>
         <option value="lifestyle and daily life">Lifestyle & Daily Life</option>
         <option value="travel and exploration">Travel & Exploration</option>
         <option value="food and recipes">Food & Recipes</option>
         <option value="entertainment and pop culture">Entertainment & Pop Culture</option>
         <option value="science and innovation">Science & Innovation</option>
         <option value="career and job tips">Career & Job Tips</option>
         <option value="motivational and inspirational stories">Motivational & Inspirational Stories</option>
         <option value="art and creativity">Art & Creativity</option>
         <option value="social issues and awareness">Social Issues & Awareness</option>
         <option value="coding and web development">Coding & Web Development</option>
         <option value="history and heritage">History & Heritage</option>
         <option value="gaming and esports">Gaming & eSports</option>
         <option value="relationships and self-care">Relationships & Self-Care</option>
         <option value="startups and entrepreneurship">Startups & Entrepreneurship</option>
      </select>
      <p>Post Image</p>
      <input type="file" name="image" class="box" accept="image/jpg, image/jpeg, image/png, image/webp">
      <?php if($fetch_posts['image'] != ''){ ?>
         <img src="uploaded_img/<?= $fetch_posts['image']; ?>" class="image" alt="">
         <input type="submit" value="delete image" class="inline-delete-btn" name="delete_image">
      <?php } ?>
      <div class="flex-btn">
         <input type="submit" value="save post" name="save" class="btn">
         <a href="view_posts.php" class="option-btn">Go Back</a>
         <input type="submit" value="delete post" class="delete-btn" name="delete_post">
      </div>
   </form>
   <?php
         }
      }else{
         echo '<p class="empty">no posts found!</p>';
   ?>
   <div class="flex-btn">
      <a href="view_posts.php" class="option-btn">View Posts</a>
      <a href="add_posts.php" class="option-btn">Add Posts</a>
   </div>
   <?php
      }
   ?>

</section>
<script src="script.js"></script>
</body>
</html>