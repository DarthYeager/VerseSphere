<?php
   include '../components/connect.php';
   session_start();
   if (isset($_SESSION['user_id'])) {
      $user_id = $_SESSION['user_id'];
   }
   else {
      header('location: ../login.php');
      exit();
   };
   if (isset($_POST['edit_comment'])) {
      $edit_comment_id = $_POST['edit_comment_id'];
      $edit_comment_id = filter_var($edit_comment_id, FILTER_SANITIZE_STRING);
      $comment_edit_box = $_POST['comment_edit_box'];
      $comment_edit_box = filter_var($comment_edit_box, FILTER_SANITIZE_STRING);
      $verify_comment = $conn->prepare("SELECT * FROM `comments` WHERE comment = ? AND post_id != 0 AND content_id = 0");
      $verify_comment->execute([$comment_edit_box, $edit_comment_id]);
      if ($verify_comment->rowCount() > 0) {
         $message[] = 'Comment Already Added!';
      }
      else {
         $update_comment = $conn->prepare("UPDATE `comments` SET comment = ? WHERE comment_id = ?");
         $update_comment->execute([$comment_edit_box, $edit_comment_id]);
         $message[] = 'Your Comment Edited Successfully!';
      }
   }
   if (isset($_POST['delete_comment'])) {
      $delete_comment_id = $_POST['comment_id'];
      $delete_comment_id = filter_var($delete_comment_id, FILTER_SANITIZE_STRING);
      $delete_comment = $conn->prepare("DELETE FROM `comments` WHERE comment_id = ?");
      $delete_comment->execute([$delete_comment_id]);
      $message[] = 'Comment Deleted Successfully!';
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Profile</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="style.css">
</head>
<body>
   <?php include 'components/user_header.php'; ?>
   <?php
   if (isset($_POST['open_edit_box'])) {
      $comment_id = $_POST['comment_id'];
      $comment_id = filter_var($comment_id, FILTER_SANITIZE_STRING);
   ?>
      <section class="comment-edit-form">
         <p>Edit your Comment</p>
         <?php
         $select_edit_comment = $conn->prepare("SELECT * FROM `comments` WHERE comment_id = ? AND post_id !=0 AND content_id = 0");
         $select_edit_comment->execute([$comment_id]);
         $fetch_edit_comment = $select_edit_comment->fetch(PDO::FETCH_ASSOC);
         ?>
         <form action="" method="POST">
            <input type="hidden" name="edit_comment_id" value="<?= $comment_id; ?>">
            <textarea name="comment_edit_box" required cols="30" rows="10" placeholder="Please enter your comment"><?= $fetch_edit_comment['comment']; ?></textarea>
            <button type="submit" class="inline-btn" name="edit_comment">Edit Comment</button>
            <div class="inline-option-btn" onclick="window.location.href = 'user_comments.php';">Cancel Edit</div>
         </form>
      </section>
   <?php
   }
   ?>
   <section class="comments-container">
      <h1 class="heading">Your Comments</h1>
      <p class="comment-title">Your Comments On The Posts</p>
      <div class="user-comments-container">
         <?php
         $select_comments = $conn->prepare("SELECT * FROM `comments` WHERE user_id = ? AND post_id != 0 AND content_id = 0");
         $select_comments->execute([$user_id]);
         if ($select_comments->rowCount() > 0) {
            while ($fetch_comments = $select_comments->fetch(PDO::FETCH_ASSOC)) {
         ?>
               <div class="show-comments">
                  <?php
                  $select_posts = $conn->prepare("SELECT * FROM `posts` WHERE post_id = ?");
                  $select_posts->execute([$fetch_comments['post_id']]);
                  while ($fetch_posts = $select_posts->fetch(PDO::FETCH_ASSOC)) {
                  ?>
                     <div class="post-title"> from : <span><?= $fetch_posts['title']; ?></span> <a href="view_post.php?post_id=<?= $fetch_posts['post_id']; ?>">View Post</a></div>
                  <?php
                  }
                  ?>
                  <div class="comment-box"><?= $fetch_comments['comment']; ?></div>
                  <form action="" method="POST">
                     <input type="hidden" name="comment_id" value="<?= $fetch_comments['comment_id']; ?>">
                     <button type="submit" class="inline-option-btn" name="open_edit_box">Edit Comment</button>
                     <button type="submit" class="inline-delete-btn" name="delete_comment" onclick="return confirm('Delete This Comment?');">Delete Comment</button>
                  </form>
               </div>
         <?php
            }
         }
         else {
            echo '<p class="empty">No Comments Added Yet!</p>';
         }
         ?>
      </div>
   </section>
   <?php include 'components/footer.php'; ?>
   <script src="script.js"></script>
</body>
</html>