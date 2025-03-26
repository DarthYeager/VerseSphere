<?php
    include '../components/connect.php';
    session_start();
    $admin_id = $_SESSION['admin_id'] ?? null;
    if (!$admin_id) {
        header('location:login.php');
        exit;
    }
    if (isset($_POST['add_product'])) {
        $name = htmlspecialchars($_POST['name']);
        $price = $_POST['price'];
        $image = $_FILES['image']['name'];
        $image_size = $_FILES['image']['size'];
        $image_tmp_name = $_FILES['image']['tmp_name'];
        $image_folder = 'uploaded_img/' . $image; 
        $stmt = $conn->prepare("SELECT name FROM products WHERE name = ?");
        $stmt->execute([$name]);   
        if ($stmt->rowCount() > 0) {
            $message[] = 'Product Name Already Exists';
        }
        else {
            $stmt = $conn->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
            $success = $stmt->execute([$name, $price, $image]);  
            if ($success) {
                if ($image_size > 2000000) {
                    $message[] = 'Image Size Is Too Large';
                }
                else {
                    move_uploaded_file($image_tmp_name, $image_folder);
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
        $stmt = $conn->prepare("SELECT image FROM products WHERE id = ?");
        $stmt->execute([$delete_id]);
        $fetch_delete_image = $stmt->fetch(PDO::FETCH_ASSOC);   
        if ($fetch_delete_image) {
            unlink('PHP Projects/' . $fetch_delete_image['image']);
        }
        $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
        $stmt->execute([$delete_id]);
        header('location:admin_products.php');
        exit;
    }
    if (isset($_POST['update_product'])) {
        $update_p_id = $_POST['update_p_id'];
        $update_name = $_POST['update_name'];
        $update_price = $_POST['update_price'];
        $stmt = $conn->prepare("UPDATE products SET name = ?, price = ? WHERE id = ?");
        $stmt->execute([$update_name, $update_price, $update_p_id]);
        $update_image = $_FILES['update_image']['name'];
        $update_image_tmp_name = $_FILES['update_image']['tmp_name'];
        $update_image_size = $_FILES['update_image']['size'];
        $update_folder = 'PHP Projects/' . $update_image;
        $update_old_image = $_POST['update_old_image'];
        if (!empty($update_image)) {
            if ($update_image_size > 2000000) {
                $message[] = 'Image file size is too large';
            }
            else {
                $stmt = $conn->prepare("UPDATE products SET image = ? WHERE id = ?");
                $stmt->execute([$update_image, $update_p_id]);
                move_uploaded_file($update_image_tmp_name, $update_folder);
                unlink('PHP Projects/' . $update_old_image);
            }
        }
        header('location:admin_products.php');
        exit;
    }
?>