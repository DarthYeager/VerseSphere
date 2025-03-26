<?php
session_start();
include 'components/connect.php';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$name = '';
$email = '';
if (!empty($user_id)) {
    try {
        $query = "SELECT name, email FROM `users` WHERE user_id = :user_id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $name = $user['name'];
            $email = $user['email'];
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VerseSphere</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="home.php" class="logo">VerseSphere</a>
        <nav class="navbar">
            <ul>
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="store/login.php">Store</a></li>
                <li><a href="blog/login.php">BlogNexus</a></li>
                <li><a href="stream">VerseMakers</a></li>
                <li><a href="chat">ChatHub</a></li>
                <li><a href="job/index.php">Careers</a></li>
                <?php if (!empty($user_id)): ?>
                    <li><div id="user-btn" class="fas fa-circle-user"></div></li>
                <?php else: ?>
                    <li><a href="identity.php">Join Us</a></li>
                <?php endif; ?>
            </ul>
        </nav>
        <div class="user-box">
            <?php if (!empty($user_id)): ?>
                <p>Username: <span><?php echo htmlspecialchars($name); ?></span></p>
                <p>Email: <span><?php echo htmlspecialchars($email); ?></span></p>
                <a href="components/user_logout.php" class="delete-btn">Log Out</a>
            <?php else: ?>
                <p>Username: <span>Guest</span></p>
                <p>Email: <span>N/A</span></p>
                <a href="identity.php" class="login-btn">Login</a>
            <?php endif; ?>
        </div>
    </header>

    <section class="home" id="home">
        <div class="content">
            <h1>"Create. Connect. Commerce."</h1>
            <p>"VerseSphere" is a dynamic platform where creators "write, sell, and connect", transforming ideas into impact through blogging, e-commerce, and community engagement.</p>
            <a href="#about"><button>Discover More</button></a>
        </div>
        <div class="box-container">
            <div class="box">
                <i class="fas fa-shopping-cart"></i>
                <a href="store">
                    <h3>Our Stores</h3>
                </a>
                <p>Browse, Purchase, Review, Discuss, Books, Authors, Categories, Ratings, Collections.</p>
            </div>
            <div class="box">
                <i class="fas fa-users"></i>
                <a href="blog">
                    <h3>Our Communities</h3>
                </a>
                <p>Write, Share, Discuss, Inspire, Create, Explore, Engage, Express, Connect, Discover.</p>
            </div>
            <div class="box">
                <i class="fas fa-circle-play"></i>
                <a href="stream">
                    <h3>Our Contents</h3>
                </a>
                <p>Watch, Create, Discuss, Learn, Engage, Review, Stream, Share, Interact, Inspire.</p>
            </div>
        </div>
    </section>

    <section class="about" id="about">
        <h1 class="heading">About Us</h1>
        <h3 class="title">Start your journey with us</h3>
        <div class="row">
            <div class="content">
                <h3>Start your journey to a better life with our practical courses</h3>
                <?php
                    $fullText = "Lorem ipsum dolor sit amet consectetur adipisicing elit. Debitis atque harum numquam accusamus dignissimos ducimus! Velit autem aliquid repellat. Consequuntur nisi, fugit est aspernatur praesentium eius numquam corporis voluptatum blanditiis. Lorem ipsum dolor sit amet consectetur adipisicing elit. Reprehenderit aliquam delectus quas? Officiis molestiae saepe amet distinctio qui ex tempora pariatur est perferendis sapiente quod officia a, reprehenderit expedita et magnam quae voluptates ipsa necessitatibus, sint sequi commodi mollitia repudiandae? Quibusdam ullam cum optio, voluptates a aliquid saepe et porro!";
                    $words = explode(" ", $fullText);
                    $previewText = implode(" ", array_slice($words, 0, 50)) . "..."; 
                ?>
                <p id="aboutText"><?= $previewText; ?></p> 
                <button id="toggleButton">Learn More</button>
            </div>
            <div class="image">
                <img src="uploaded_files/Bgm.jpg" alt="">
            </div>
        </div>
    </section>

    <section id="teacher" class="teacher">
        <h1 class="heading">Our Teacher</h1>
        <h3 class="title">Meet professional Trainers</h3>
        <div class="card-container">
            <div class="card">
                <img src="uploaded_files/avatar-312603_960_720.png" alt="">
                <h3>Someone's Name</h3>
                <pi>I Love Teaching</pi>
                <div class="icons">
                    <a href="#" class="fab fa-facebook-f"></a>
                    <a href="#" class="fab fa-twitter"></a>
                    <a href="#" class="fab fa-instagram"></a>
                    <a href="#" class="fab fa-github"></a>
                </div>
            </div>
            <div class="card">
                <img src="uploaded_files/avatar-312603_960_720.png" alt="">
                <h3>Someone's Name</h3>
                <pi>I Love Teaching</pi>
                <div class="icons">
                    <a href="#" class="fab fa-facebook-f"></a>
                    <a href="#" class="fab fa-twitter"></a>
                    <a href="#" class="fab fa-instagram"></a>
                    <a href="#" class="fab fa-github"></a>
                </div>
            </div>
            <div class="card">
                <img src="uploaded_files/avatar-312603_960_720.png" alt="">
                <h3>Someone's Name</h3>
                <pi>I Love Teaching</pi>
                <div class="icons">
                    <a href="#" class="fab fa-facebook-f"></a>
                    <a href="#" class="fab fa-twitter"></a>
                    <a href="#" class="fab fa-instagram"></a>
                    <a href="#" class="fab fa-github"></a>
                </div>
            </div>
            <div class="card">
                <img src="uploaded_files/avatar-312603_960_720.png" alt="">
                <h3>Someone's Name</h3>
                <pi>I Love Teaching</pi>
                <div class="icons">
                    <a href="#" class="fab fa-facebook-f"></a>
                    <a href="#" class="fab fa-twitter"></a>
                    <a href="#" class="fab fa-instagram"></a>
                    <a href="#" class="fab fa-github"></a>
                </div>
            </div>
        </div>
    </section>

    <section id="course" class="course">
        <h1 class="heading">Our Courses</h1>
        <h3 class="title">Upgrade Your Skills with newest courses</h3>
        <div class="box-container">
            <div class="box">
                <i class="fab fa-html5"></i>
                <h3>html5</h3>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Veritatis, minus!</p>
            </div>
            <div class="box">
                <i class="fab fa-css3-alt"></i>
                <h3>css3</h3>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Consequuntur, qui.</p>
            </div>
            <div class="box">
                <i class="fab fa-js-square"></i>
                <h3>javascript</h3>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Ut, dolores!</p>
            </div>
            <div class="box">
                <i class="fas fa-code"></i>
                <h3>web development</h3>
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur, sint.</p>
            </div>
            <div class="box">
                <i class="fas fa-bullhorn"></i>
                <h3>seo marketing</h3>
                <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Accusantium, mollitia!</p>
            </div>
            <div class="box">
                <i class="fas fa-paint-brush"></i>
                <h3>graphic design</h3>
                <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Soluta, provident.</p>
            </div>
        </div>
    </section>

    <section id="review" class="review">
        <h1 class="heading">Students Review</h1>
        <h3 class="title">What our students says about us</h3>
        <div class="box-container">
            <div class="box">
                <img src="uploaded_files/avatar-312603_960_720.png" alt="">
                <h3>Someone's Name</h3>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptatum, corporis</p>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <div class="box">
                <img src="uploaded_files/avatar-312603_960_720.png" alt="">
                <h3>Someone's Name</h3>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptatum, corporis</p>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <div class="box">
                <img src="uploaded_files/avatar-312603_960_720.png" alt="">
                <h3>Someone's Name</h3>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Voluptatum, corporis</p>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="contact" id="contact">
        <h1 class="heading">Contact Us</h1>
        <h3 class="title">We Love Conversations, Let's Talk.</h3>
        <div class="row">
            <div class="image">
                <img src="uploaded_files/Email campaign-cuate.png" alt="">
            </div>
            <div class="form-container">
                <form action="">
                    <input type="text" placeholder="Full Name">
                    <input type="email" placeholder="Enter Your Email">
                    <input type="number" placeholder="Phone Number">
                    <textarea name="" id="" cols="30" rows="10" placeholder="message"></textarea>
                    <input type="submit" value="message">
                </form>
            </div>
        </div>
    </section>

    <section class="footer">
        <div class="icons">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-x-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-youtube"></a>
            <a href="#" class="fab fa-reddit"></a>
        </div>
        <div class="credit">&copy; Copyright @ <?= date('Y'); ?> by <span>Jai Pandey</span> | All Rights Reserved!</div>
    </section>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="main.js"></script>
</body>

</html>