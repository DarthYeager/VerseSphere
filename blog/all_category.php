<?php
   include '../components/connect.php';
   session_start();
   if(isset($_SESSION['user_id'])){
      $user_id = $_SESSION['user_id'];
   }
   else{
      header('location: ../login.php');
      exit();
   };
   include 'components/like_post.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Category</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
   <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'components/user_header.php'; ?>
<section class="categories">
   <h1 class="heading">Post Categories</h1>
   <div class="box-container">
      <div class="box"><span>01</span><a href="category.php?category=technology and gadgets">Technology & Gadgets</a></div>
      <div class="box"><span>02</span><a href="category.php?category=personal development">Personal Development</a></div>
      <div class="box"><span>03</span><a href="category.php?category=health and wellness">Health & Wellness</a></div>
      <div class="box"><span>04</span><a href="category.php?category=book reviews and recommendations">Book Reviews & Recommendations</a></div>
      <div class="box"><span>05</span><a href="category.php?category=education and study tips">Education & Study Tips</a></div>
      <div class="box"><span>06</span><a href="category.php?category=finance and investment">Finance & Investment</a></div>
      <div class="box"><span>07</span><a href="category.php?category=lifestyle and daily life">Lifestyle & Daily Life</a></div>
      <div class="box"><span>08</span><a href="category.php?category=travel and exploration">Travel & Exploration</a></div>
      <div class="box"><span>09</span><a href="category.php?category=food and recipes">Food & Recipes</a></div>
      <div class="box"><span>10</span><a href="category.php?category=entertainment and pop culture">Entertainment & Pop Culture</a></div>
      <div class="box"><span>11</span><a href="category.php?category=science and innovation">Science & Innovation</a></div>
      <div class="box"><span>12</span><a href="category.php?category=career and job tips">Career & Job Tips</a></div>
      <div class="box"><span>13</span><a href="category.php?category=motivational and inspirational stories">Motivational & Inspirational Stories</a></div>
      <div class="box"><span>14</span><a href="category.php?category=art and creativity">Art & Creativity</a></div>
      <div class="box"><span>15</span><a href="category.php?category=social issues and awareness">Social Issues & Awareness</a></div>
      <div class="box"><span>16</span><a href="category.php?category=coding and web development">Coding & Web Development</a></div>
      <div class="box"><span>17</span><a href="category.php?category=history and heritage">History & Heritage</a></div>
      <div class="box"><span>18</span><a href="category.php?category=gaming and esports">Gaming & eSports</a></div>
      <div class="box"><span>19</span><a href="category.php?category=relationships and self-care">Relationships & Self-Care</a></div>
      <div class="box"><span>20</span><a href="category.php?category=startups and entrepreneurship">Startups & Entrepreneurship</a></div>
   </div>
</section>

<?php include 'components/footer.php'; ?>
<script src="script.js"></script>
</body>
</html>