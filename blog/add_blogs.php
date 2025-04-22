<?php
   @include '../components/connect.php';
   session_start();
   $user_id = $_SESSION['user_id'];
   if(!isset($user_id)){
      header('location: ../login.php');
      exit();
   }
   if(isset($_POST['publish'])){
      $name = $_POST['name'];
      $name = filter_var($name, FILTER_SANITIZE_STRING);
      $title = $_POST['title'];
      $title = filter_var($title, FILTER_SANITIZE_STRING);
      $content = $_POST['content'];
      $content = filter_var($content, FILTER_SANITIZE_STRING);
      $category = $_POST['category'];
      $category = filter_var($category, FILTER_SANITIZE_STRING);
      $status = 'active';
      $image = $_FILES['image']['name'];
      $image = filter_var($image, FILTER_SANITIZE_STRING);
      $image_size = $_FILES['image']['size'];
      $image_tmp_name = $_FILES['image']['tmp_name'];
      $image_folder = 'uploaded_img/'.$image;
      $select_image = $conn->prepare("SELECT * FROM `posts` WHERE image = ? AND user_id = ?");
      $select_image->execute([$image, $user_id]);
      if(isset($image)){
         if($select_image->rowCount() > 0 AND $image != ''){
            $message[] = 'Image Name Repeated!';
         }
         elseif($image_size > 2000000){
            $message[] = 'Images Size Is Too Large!';
         }
         else{
            move_uploaded_file($image_tmp_name, $image_folder);
         }
      }
      else{
         $image = '';
      }
      if($select_image->rowCount() > 0 AND $image != ''){
         $message[] = 'Please Rename Your Image!';
      }
      else{
         $insert_post = $conn->prepare("INSERT INTO `posts`(user_id, name, title, content, category, image, status) VALUES(?,?,?,?,?,?,?)");
         $insert_post->execute([$user_id, $name, $title, $content, $category, $image, $status]);
         $message[] = 'Post Published!';
      }
   }
   if(isset($_POST['draft'])){
      $name = $_POST['name'];
      $name = filter_var($name, FILTER_SANITIZE_STRING);
      $title = $_POST['title'];
      $title = filter_var($title, FILTER_SANITIZE_STRING);
      $content = $_POST['content'];
      $content = filter_var($content, FILTER_SANITIZE_STRING);
      $category = $_POST['category'];
      $category = filter_var($category, FILTER_SANITIZE_STRING);
      $status = 'deactive';
      $image = $_FILES['image']['name'];
      $image = filter_var($image, FILTER_SANITIZE_STRING);
      $image_size = $_FILES['image']['size'];
      $image_tmp_name = $_FILES['image']['tmp_name'];
      $image_folder = 'uploaded_img/'.$image;
      $select_image = $conn->prepare("SELECT * FROM `posts` WHERE image = ? AND user_id = ?");
      $select_image->execute([$image, $user_id]); 
      if(isset($image)){
         if($select_image->rowCount() > 0 AND $image != ''){
            $message[] = 'Image Name Repeated!';
         }
         elseif($image_size > 2000000){
            $message[] = 'Images Size Is Too Large!';
         }
         else{
            move_uploaded_file($image_tmp_name, $image_folder);
         }
      }
      else{
         $image = '';
      }
      if($select_image->rowCount() > 0 AND $image != ''){
         $message[] = 'Please Rename Your Image!';
      }else{
         $insert_post = $conn->prepare("INSERT INTO `posts`(user_id, name, title, content, category, image, status) VALUES(?,?,?,?,?,?,?)");
         $insert_post->execute([$user_id, $name, $title, $content, $category, $image, $status]);
         $message[] = 'Draft Saved!';
      }
   }
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Your Post</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'components/user_header.php' ?>
<section class="post-editor">
   <h1 class="heading"> Add New Post</h1>
   <form action="" method="post" enctype="multipart/form-data">
      <input type="hidden" name="name" value="<?= $fetch_profile['name']; ?>">
      <p>Post Title <span>*</span></p>
      <input type="text" name="title" maxlength="100" required placeholder="Add post title" class="box">
      <p>Post Content <span>*</span></p>
      <textarea name="content" class="box" required maxlength="10000" placeholder="Write your content..." cols="30" rows="10"></textarea>
      <p>Post Category <span>*</span></p>
      <select name="category" class="box" required>
         <option value="" selected disabled>-- Select Category* </option>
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
      <div class="flex-btn">
         <input type="submit" value="publish post" name="publish" class="btn">
         <input type="submit" value="save draft" name="draft" class="option-btn">
      </div>
   </form>
</section>
<script src="script.js"></script>
</body>
</html>