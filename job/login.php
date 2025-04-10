<?php
    include '../components/connect.php';
    session_start();
    if (isset($_SESSION['employee_id'])) {
        $employee_id = $_SESSION['employee_id'];
        try {
            $query = "SELECT * FROM `employees` WHERE employee_id = :employee_id";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':employee_id', $employee_id, PDO::PARAM_INT);
            $stmt->execute();
            $employee = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($employee) {
                $name = $employee['name'];
            }
            else {
                $name = '';
            }
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    else {
        $employee_id = '';
        $name = '';
    }
    if (isset($_POST['submit'])) {
        $email = $_POST['email'];
        $email = filter_var($email, FILTER_SANITIZE_EMAIL);
        $pass = sha1($_POST['pass']);
        $pass = filter_var($pass, FILTER_SANITIZE_STRING);
        $select_employee = $conn->prepare("SELECT * FROM `employees` WHERE email = ? AND password = ?");
        $select_employee->execute([$email, $pass]);
        $row = $select_employee->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $_SESSION['employee_id'] = $row['employee_id'];
            setcookie('employee_id', $row['employee_id'], time() + (86400 * 30), "/");
            $profession = trim($row['profession'] ?? '');
            if (empty($profession)) {
                header('Location: index.php');
                exit();
            }
            switch ($profession) {
                case 'Video Creators':
                    header('Location: ../employees/creators/dashboard.php');
                    break;
                case 'Delivery Personnel':
                    header('Location: ../employees/delivery_personnels/dashboard.php');
                    break;
                case 'Support Team':
                    header('Location: ../employees/support_team/contacts.php');
                    break;
                case 'Partner Managers':
                    header('Location: ../employees/partner_managers/dashboard.php');
                    break;
                case 'Moderators':
                    header('Location: ../employees/moderators/dashboard.php');
                    break;
                default:
                    header('Location: index.php');
                    break;
            }
            exit();
        }
        else {
            $message[] = 'Incorrect username or password!';
        }
    }    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="design.css">
</head>
<body>
    <?php include 'job_header.php'; ?>
    <div class="account-form-container">
        <section class="account-form">
            <form action="" method="post">
                <h3>Welcome Back!</h3>
                <input type="email" required name="email" maxlength="50" placeholder="Enter your email" class="input">
                <input type="password" required name="pass" maxlength="20" placeholder="Enter your password" class="input">
                <p>Don't have an Account? <a href="register.php">Register Now</a></p>
                <input type="submit" value="Login Now" name="submit" class="btn">
            </form>
        </section>
    </div>
    <?php include 'job_footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>
    <script src="script.js"></script>
</body>
</html>