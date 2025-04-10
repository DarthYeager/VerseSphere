<?php
    include '../components/connect.php';
    session_start();
    $admin_id = $_SESSION['admin_id'] ?? null;
    if (!$admin_id) {
        header('location:admin_login.php');
        exit;
    }
    if (isset($_GET['delete'])) {
        $delete_id = $_GET['delete'];
        $stmt = $conn->prepare("DELETE FROM `applications` WHERE application_id = :delete_id");
        $stmt->bindParam(':delete_id', $delete_id, PDO::PARAM_INT);
        $stmt->execute();
        header('location:applications.php');
        exit;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Applications</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="admin_style.css">
</head>
<body>
    <?php include '../components/admin_header.php'; ?>
    <section class="applications">
        <h1 class="heading">Job Applications</h1>
        <div class="box-container">
            <?php
                $stmt = $conn->query("SELECT * FROM `applications`");
                if ($stmt->rowCount() > 0) {
                    while ($fetch_application = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $documents = json_decode($fetch_application['documents'], true);
            ?>
            <div class="box">
                <p>Name: <span><?php echo htmlspecialchars($fetch_application['name']); ?></span></p>
                <p>Email: <span><?php echo htmlspecialchars($fetch_application['email']); ?></span></p>
                <p>Number: <span><?php echo htmlspecialchars($fetch_application['profession']); ?></span></p>
                <p>Eligibility: <span><?php echo htmlspecialchars($fetch_application['eligibility']); ?></span></p>
                <p>Documents:</p>
                    <ul>
                        <?php foreach ($documents as $doc): ?>
                            <li><a href="<?= htmlspecialchars($doc) ?>" class="option-btn" download>Download</a></li>
                        <?php endforeach; ?>
                    </ul>
                <p>Additional Information: <span><?php echo htmlspecialchars($fetch_application['other']); ?></span></p>
                <a href="accept_application.php?application_id=<?= $fetch_application['application_id'] ?>&employee_id=<?= $fetch_application['employee_id'] ?>&profession=<?= urlencode($fetch_application['profession']) ?>" onclick="return confirm('Accept this Application?');" class="option-btn">Accept</a>
                <a href="applications.php?delete=<?php echo $fetch_application['employee_id']; ?>" onclick="return confirm('Reject this Application?');" class="delete-btn">Reject</a>
            </div>
            <?php
                    }
                }
                else {
                    echo '<p class="empty">You have no applications!</p>';
                }
            ?>
        </div>
    </section>
    <script src="admin_script.js"></script>
</body>
</html>