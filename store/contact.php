<?php
    include '../components/connect.php';
    session_start();
    $user_id = $_SESSION['user_id'] ?? null;
    if (!$user_id) {
        header('location:login.php');
        exit;
    }
    if (isset($_POST['send'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $number = $_POST['number'];
        $msg = $_POST['message'];
        try {
            $stmt = $conn->prepare("SELECT * FROM `message` WHERE name = ? AND email = ? AND number = ? AND message = ?");
            $stmt->execute([$name, $email, $number, $msg]);
            if ($stmt->rowCount() > 0) {
                $message[] = 'Message sent already!';
            }
            else {
                $stmt = $conn->prepare("INSERT INTO `message`(user_id, name, email, number, message) VALUES(?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $name, $email, $number, $msg]);
                $message[] = 'Message sent successfully!';
            }
        }
        catch (PDOException $e) {
            die('Query failed: ' . $e->getMessage());
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="heading-3">
        <h3>Contact Us</h3>
        <p><a href="home.php">Home</a> / Contact</p>
    </div>
    <section class="contact">
        <form action="" method="post">
            <h3>Say Something!</h3>
            <input type="text" name="name" required placeholder="Enter Your Name" class="box">
            <input type="email" name="email" required placeholder="Enter Your Email" class="box">
            <input type="number" name="number" required placeholder="Enter Your Number" class="box">
            <textarea name="message" class="box" placeholder="Enter Your Message" cols="30" rows="10"></textarea>
            <input type="submit" value="Send Message" name="send" class="btn">
        </form>
    </section>
    <?php include 'footer.php'; ?>
    <script src="script.js"></script>
</body>
</html>