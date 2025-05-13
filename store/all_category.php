<?php
   include '../components/connect.php';
   session_start();
   if(!isset($_SESSION['user_id'])){
    header('location: ../login.php');
    exit();
   }
   $user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Category</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
   <link rel="stylesheet" href="style.css?v=time()">
</head>
<body>
<?php include 'header.php'; ?>
<section class="categories">
   <h1 class="title">Book Categories</h1>
   <div class="box-container">
      <div class="box"><span>01</span><a href="category.php?category=fiction">Fiction</a></div>
      <div class="box"><span>02</span><a href="category.php?category=non fiction">Non-Fiction</a></div>
      <div class="box"><span>03</span><a href="category.php?category=biographies and memoirs">Biographies & Memoirs</a></div>
      <div class="box"><span>04</span><a href="category.php?category=self help and personal development">Self-Help & Personal Development</a></div>
      <div class="box"><span>05</span><a href="category.php?category=educational and academic">Educational & Academic</a></div>
      <div class="box"><span>06</span><a href="category.php?category=science and technology">Science & Technology</a></div>
      <div class="box"><span>07</span><a href="category.php?category=historical and cultural">Historical & Cultural</a></div>
      <div class="box"><span>08</span><a href="category.php?category=fantasy and science fiction">Fantasy & Science Fiction</a></div>
      <div class="box"><span>09</span><a href="category.php?category=mystery and thriller">Mystery & Thriller</a></div>
      <div class="box"><span>10</span><a href="category.php?category=romance">Romance</a></div>
      <div class="box"><span>11</span><a href="category.php?category=childrens books">Childrens Books</a></div>
      <div class="box"><span>12</span><a href="category.php?category=comics and graphic novels">Comics & Graphic Novels</a></div>
      <div class="box"><span>13</span><a href="category.php?category=poetry and literature">Poetry & Literature</a></div>
      <div class="box"><span>14</span><a href="category.php?category=business and economics">Business & Economics</a></div>
      <div class="box"><span>15</span><a href="category.php?category=health and wellness">Health & Wellness</a></div>
      <div class="box"><span>16</span><a href="category.php?category=religion and spirituality">Religion & Spirituality</a></div>
      <div class="box"><span>17</span><a href="category.php?category=cooking and food">Cooking & Food</a></div>
      <div class="box"><span>18</span><a href="category.php?category=art and photography">Art & Photography</a></div>
      <div class="box"><span>19</span><a href="category.php?category=travel and adventure">Travel & Adventure</a></div>
      <div class="box"><span>20</span><a href="category.php?category=language and linguistics">Language & Linguistics</a></div>
   </div>
</section>
<?php include 'footer.php'; ?>
<script src="script.js"></script>
</body>
</html>