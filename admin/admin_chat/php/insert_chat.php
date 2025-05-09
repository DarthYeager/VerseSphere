<?php
    session_start();
    if (isset($_SESSION['admin_id'])) {
        include "../../../components/connect.php";
        $outgoing_chat_id = $_SESSION['admin_id'];
        $incoming_chat_id = $_POST['incoming_chat_id'];
        $chat = $_POST['chat'];
        if (!empty($chat)) {
            $sql = "INSERT INTO `admin_chats` (`outgoing_chat_id`, `incoming_chat_id`, `chat`) VALUES (:outgoing_chat_id, :incoming_chat_id, :chat)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':outgoing_chat_id', $outgoing_chat_id, PDO::PARAM_INT);
            $stmt->bindParam(':incoming_chat_id', $incoming_chat_id, PDO::PARAM_INT);
            $stmt->bindParam(':chat', $chat, PDO::PARAM_STR);
            $stmt->execute();
        }
        if (isset($_FILES['send_image']) && $_FILES['send_image']['error'] === UPLOAD_ERR_OK) {
            $send_image = $_FILES['send_image']['name'];
            $send_image_tmp_name = $_FILES['send_image']['tmp_name'];
            $image_folder = '../admin_chat/uploaded_img/' . $send_image;
            if (file_exists($image_folder)) {
                $image_rename = $send_image;
            }
            else {
                $image_rename = time() . '_' . $send_image;
                $image_folder = '../admin_chat/uploaded_img/' . $image_rename;
            }
            if (move_uploaded_file($send_image_tmp_name, $image_folder)) {
                $sql_img = "INSERT INTO `admin_chats` (`outgoing_chat_id`, `incoming_chat_id`, `chat_img`) VALUES (:outgoing_chat_id, :incoming_chat_id, :image_rename)";
                $stmt_img = $conn->prepare($sql_img);
                $stmt_img->bindParam(':outgoing_chat_id', $outgoing_chat_id, PDO::PARAM_INT);
                $stmt_img->bindParam(':incoming_chat_id', $incoming_chat_id, PDO::PARAM_INT);
                $stmt_img->bindParam(':image_rename', $image_rename, PDO::PARAM_STR);
                $stmt_img->execute();
            }
        }
    }
    else {
        header('location: ../../admin_login.php');
    }
?>