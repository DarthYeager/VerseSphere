<?php
    session_start();
    include '../components/connect.php';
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
                $email = $employee['email'];
            }
            else {
                $name = '';
                $email = '';
            }
        }
        catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    }
    else {
        header('Location: login.php');
        exit();
    }
    if (!isset($_GET['job_id']) || empty($_GET['job_id'])) {
        die("<p class='error'>Job ID missing in URL!</p>");
    }
    $job_id = $_GET['job_id'];
    $select_job = $conn->prepare("SELECT * FROM jobs WHERE job_id = :job_id");
    $select_job->bindParam(':job_id', $job_id, PDO::PARAM_INT);
    $select_job->execute();
    if ($select_job->rowCount() === 0) {
        die("<p class='empty'>No job found!</p>");
    }
    $fetch_job = $select_job->fetch(PDO::FETCH_ASSOC);
    $profession = $fetch_job['profession'];
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $eligibility = $_POST['eligibility'];
        $other = trim($_POST['other']);
        $uploadedFiles = [];
        $uploadDir = "../uploaded_files/";
        foreach ($_FILES['documents']['name'] as $key => $fileName) {
            if ($_FILES['documents']['error'][$key] == 0) {
                $uploadDir = "../uploaded_files/";
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                foreach ($_FILES['documents']['name'] as $key => $fileName) {
                    if ($_FILES['documents']['error'][$key] == 0) {
                        $targetPath = $uploadDir . basename($fileName);
                        if (file_exists($targetPath)) {
                            $uploadedFiles[] = $targetPath;
                        }
                        else {
                            if (move_uploaded_file($_FILES['documents']['tmp_name'][$key], $targetPath)) {
                                $uploadedFiles[] = $targetPath;
                            }
                        }
                    }
                }
            }
        }
        $documentsJson = json_encode($uploadedFiles);
        try {
            $insertQuery = "INSERT INTO applications (employee_id, profession, name, email, eligibility, documents, other) 
                                VALUES (:employee_id, :profession, :name, :email, :eligibility, :documents, :other)";
            $stmt = $conn->prepare($insertQuery);
            $stmt->bindParam(':employee_id', $employee_id);
            $stmt->bindParam(':profession', $profession);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':eligibility', $eligibility);
            $stmt->bindParam(':documents', $documentsJson);
            $stmt->bindParam(':other', $other);
            if ($stmt->execute()) {
                $message[] = "Application submitted successfully!";
            } else {
                echo '<p class="empty">Error in submitting application</p>';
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
    <title>Apply for Job</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="design.css">
</head>

<body>
    <?php include 'job_header.php'; ?>
    <section class="application-form">
        <h1 class="heading">Job Application Form</h1>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="hidden" name="employee_id" value="<?= $employee_id ?>">
            <p>Profession <span>*</span></p>
            <input type="text" name="profession" value="<?= htmlspecialchars($profession) ?>" readonly>
            <p>Name <span>*</span></p>
            <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" readonly>
            <p>Email <span>*</span></p>
            <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" readonly>
            <p>Eligibility <span>*</span></p>
            <div class="radio-group">
                <input type="radio" id="eligibility-yes" name="eligibility" value="Yes" required>
                <label for="eligibility-yes">Yes</label>
                <input type="radio" id="eligibility-no" name="eligibility" value="No" required>
                <label for="eligibility-no">No</label>
            </div>
            <p>Upload All your Documents (PDFs only, multiple allowed) <span>*</span></p>
            <input type="file" name="documents[]" accept=".pdf" multiple required class="box">
            <p>Other Information <span>*</span></p>
            <textarea name="other" placeholder="Additional information (optional)"></textarea>
            <p>
                <input type="checkbox" name="declaration" required> I declare that all the information provided is true.
            </p>
            <input type="submit" value="Submit Application" class="btn">
        </form>
    </section>
    <?php include 'job_footer.php'; ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="script.js"></script>
</body>

</html>