<?php
    include '../../components/connect.php';
    session_start();
    if (isset($_SESSION['employee_id'])) {
        $employee_id = $_SESSION['employee_id'];
        try {
            $query = "SELECT * FROM `employees` WHERE employee_id = :employee_id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
            $stmt->execute();
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);
            $name = $employee ? $employee['name'] : '';
            $email = $employee ? $employee['email'] : '';
            $image = $employee ? $employee['image'] : '';
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    else {
        header('Location: location:../../job/login.php');
        exit();
    }
    if (isset($_POST['add_product'])) {
        $name = htmlspecialchars($_POST['name']);
        $author = htmlspecialchars($_POST['author']);
        $category = htmlspecialchars($_POST['category']);
        $description = htmlspecialchars($_POST['description']);
        $product_type = $_POST['product_type'];
        $price = ($product_type === 'paid') ? $_POST['price'] : 0;
        $book_file = ($product_type === 'free') ? $_FILES['book']['name'] : null;
        $book_tmp_name = ($product_type === 'free') ? $_FILES['book']['tmp_name'] : null;
        $book_folder = ($book_file) ? 'books/' . $book_file : null;
        $image = $_FILES['image']['name'];
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = 'books/' . $image;
        $stmt = $conn->prepare("SELECT name FROM products WHERE name = ?");
        $stmt->execute([$name]);
        if ($stmt->rowCount() > 0) {
            $message[] = 'Product Name Already Exists';
        }
        else {
            $stmt = $conn->prepare("INSERT INTO products (name, author, category, description, price, book, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $success = $stmt->execute([$name, $author, $category, $description, $price, $book_file, $image]);
            if ($success) {
                if ($image_size > 2000000) {
                    $message[] = 'Image Size Is Too Large';
                } else {
                    move_uploaded_file($image_tmp_name, $image_folder);
                    if ($product_type === 'free' && $book_file) {
                        move_uploaded_file($book_tmp_name, $book_folder);
                    }
                    $message[] = 'Product Added Successfully';
                }
            }
            else {
                $message[] = 'Product Could Not Be Added';
            }            
        }
    }
    if (isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        $stmt = $conn->prepare("SELECT image FROM products WHERE product_id = ?");
        $stmt->execute([$delete_id]);
        $fetch_delete_image = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($fetch_delete_image) {
            unlink('books/' . $fetch_delete_image['image']);
        }
        $stmt = $conn->prepare("DELETE FROM products WHERE product_id = ?");
        $stmt->execute([$delete_id]);
        header('location:products.php');
        exit;
    }
    if (isset($_POST['update_product'])) {
        $update_p_id = $_POST['update_p_id'];
        $update_name = htmlspecialchars($_POST['update_name']);
        $update_author = htmlspecialchars($_POST['update_author']);
        $update_category = htmlspecialchars($_POST['update_category']);
        $update_description = htmlspecialchars($_POST['update_description']);
        $update_price = $_POST['update_price'];
        $stmt = $conn->prepare("UPDATE products SET name = ?, author = ?, category = ?, description = ?, price = ? WHERE product_id = ?");
        $stmt->execute([$update_name, $update_author, $update_category, $update_description, $update_price, $update_p_id]);
        $update_image = $_FILES['update_image']['name'];
        $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
        $update_image_size = $_FILES['update_image']['size'];
        $update_folder = 'books/' . $update_image;
        $update_old_image = $_POST['update_old_image'];
        if (!empty($update_image)) {
            if ($update_image_size > 2000000) {
                $message[] = 'Image file size is too large';
            } else {
                $stmt = $conn->prepare("UPDATE products SET image = ? WHERE product_id = ?");
                $stmt->execute([$update_image, $update_p_id]);
                move_uploaded_file($update_image_tmp_name, $update_folder);
                unlink('books/' . $update_old_image); // Fixed old path here
            }
        }
        header('location:products.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
<?php include 'header.php'; ?>
<section class="add-products">
    <h1 class="title">Shop Products</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <h3>Add Product</h3>
        <input type="text" name="name" class="box" placeholder="Enter Product Name" required>
        <input type="text" name="author" class="box" placeholder="Enter Author Name" required>
        <select name="category" class="box" required>
            <option value="" disabled selected>Select Category</option>
            <option value="Fiction">Fiction</option>
            <option value="Non-Fiction">Non-Fiction</option>
            <option value="Biographies & Memoirs">Biographies & Memoirs</option>
            <option value="Self-Help & Personal Development">Self-Help & Personal Development</option>
            <option value="Educational & Academic">Educational & Academic</option>
            <option value="Science & Technology">Science & Technology</option>
            <option value="Historical & Cultural">Historical & Cultural</option>
            <option value="Fantasy & Science Fiction">Fantasy & Science Fiction</option>
            <option value="Mystery & Thriller">Mystery & Thriller</option>
            <option value="Romance">Romance</option>
            <option value="Children’s Books">Children’s Books</option>
            <option value="Comics & Graphic Novels">Comics & Graphic Novels</option>
            <option value="Poetry & Literature">Poetry & Literature</option>
            <option value="Business & Economics">Business & Economics</option>
            <option value="Health & Wellness">Health & Wellness</option>
            <option value="Religion & Spirituality">Religion & Spirituality</option>
            <option value="Cooking & Food">Cooking & Food</option>
            <option value="Art & Photography">Art & Photography</option>
            <option value="Travel & Adventure">Travel & Adventure</option>
            <option value="Language & Linguistics">Language & Linguistics</option>
        </select>
        <textarea name="description" class="box" placeholder="Enter Product Description" required></textarea>
        <select name="product_type" class="box" id="product_type" required onchange="toggleProductType(this.value)">
            <option value="" disabled selected>Select Product Type</option>
            <option value="paid">Paid</option>
            <option value="free">Free</option>
        </select>
        <input type="number" min="0" name="price" class="box" id="price_input" placeholder="Enter Product Price">
        <p>Add Book's pdf document<span>*</span></p>
        <input type="file" name="book" accept=".pdf" class="box" id="book_input">
        <p>Add Book's image<span>*</span></p>
        <input type="file" name="image" accept="image/jpg, image/jpeg, image/png" class="box" required>
        <input type="submit" value="Add Product" name="add_product" class="btn">
    </form>
</section>
<section class="show-products">
    <div class="box-container">
        <?php
        $stmt = $conn->query("SELECT * FROM products");
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($products) {
            foreach ($products as $product) {
        ?>
        <div class="box">
            <img src="books/<?php echo $product['image']; ?>" alt="">
            <div class="name"><?php echo htmlspecialchars($product['name']); ?></div>
            <div class="author"><?php echo htmlspecialchars($product['author']); ?></div>
            <div class="category"><?php echo htmlspecialchars($product['category']); ?></div>
            <div class="desc"><?php echo htmlspecialchars($product['description']); ?></div>
            <?php if ($product['price'] > 0): ?>
                <div class="price">₹<?php echo $product['price']; ?>/-</div>
                <button class="btn">Buy Now</button>
            <?php elseif (!empty($product['book'])): ?>
                <a href="books/<?php echo $product['book']; ?>" class="btn" download>Download PDF</a>
            <?php else: ?>
                <div class="price">Free</div>
            <?php endif; ?>
            <a href="products.php?update=<?php echo $product['product_id']; ?>" class="option-btn">Update</a>
            <a href="products.php?delete=<?php echo $product['product_id']; ?>" class="delete-btn" onclick="return confirm('delete this product?');">Delete</a>
        </div>
        <?php
            }
        } else {
            echo '<p class="empty">No Product added yet!</p>';
        }
        ?>
    </div>
</section>
<section class="edit-product-form">
    <?php
    if (isset($_GET['update'])) {
        $update_id = $_GET['update'];
        $stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
        $stmt->execute([$update_id]);
        $update_products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($update_products) {
            foreach ($update_products as $product) {
    ?>
    <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="update_p_id" value="<?php echo $product['product_id']; ?>">
        <input type="hidden" name="update_old_image" value="<?php echo $product['image']; ?>">
        <img src="<?php echo $product['image']; ?>" alt="">
        <input type="text" name="update_name" value="<?php echo htmlspecialchars($product['name']); ?>" class="box" required placeholder="Enter Product Name">
        <input type="text" name="update_author" value="<?php echo htmlspecialchars($product['author']); ?>" class="box" required placeholder="Enter Author Name">
        <select name="update_category" class="box" required>
            <option value="" disabled>Select Category</option>
            <?php
                $categories = [
                    "Fiction", "Non-Fiction", "Biographies & Memoirs", "Self-Help & Personal Development",
                    "Educational & Academic", "Science & Technology", "Historical & Cultural",
                    "Fantasy & Science Fiction", "Mystery & Thriller", "Romance", "Children’s Books",
                    "Comics & Graphic Novels", "Poetry & Literature", "Business & Economics", 
                    "Health & Wellness", "Religion & Spirituality", "Cooking & Food", 
                    "Art & Photography", "Travel & Adventure", "Language & Linguistics"
                ];
                foreach ($categories as $cat) {
                    $selected = ($product['category'] === $cat) ? 'selected' : '';
                    echo "<option value=\"$cat\" $selected>$cat</option>";
                }
            ?>
        </select>
        <textarea name="update_description" class="box" required placeholder="Enter Description"><?php echo htmlspecialchars($product['description']); ?></textarea>
        <input type="number" name="update_price" value="<?php echo $product['price']; ?>" min="0" class="box" required placeholder="Enter Product Price">
        <input type="file" class="box" name="update_image" accept="image/jpg, image/jpeg, image/png">
        <input type="submit" value="update" name="update_product" class="btn">
        <input type="reset" value="cancel" id="close-update" class="option-btn">
    </form>
    <?php
            }
        }
    } else {
        echo '<script>document.querySelector(".edit-product-form").style.display = "none";</script>';
    }
    ?>
</section>
<script src="script.js"></script>
</body>
</html>