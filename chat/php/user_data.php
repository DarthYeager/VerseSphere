<?php
    include '../../components/connect.php';
    if (!isset($_SESSION['user_id'])) {
        header('location: ../../login.php');
        exit();
    }
    $outgoing_chat_id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE user_id != :outgoing_chat_id";
    $query = $conn->prepare($sql);
    $query->execute(['outgoing_chat_id' => $outgoing_chat_id]);
    while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
        $sql2 = "SELECT * FROM chats WHERE 
                 (incoming_chat_id = :user_id OR outgoing_chat_id = :user_id) 
                 AND (outgoing_chat_id = :outgoing_chat_id OR incoming_chat_id = :outgoing_chat_id) 
                 ORDER BY chat_id DESC LIMIT 1";     
        $stmt2 = $conn->prepare($sql2);
        $stmt2->execute([
            'user_id' => $row['user_id'], 
            'outgoing_chat_id' => $outgoing_chat_id
        ]);
        $row2 = $stmt2->fetch(PDO::FETCH_ASSOC);
        $result = ($row2) ? $row2['chat'] : "No message available";
        $chat = (strlen($result) > 28) ? substr($result, 0, 28) . '....' : $result;
        if ($row2 && empty($row2['chat']) && !empty($row2['chat_img'])) {
            $chat = 'image';
        }
        $you = (isset($row2['outgoing_chat_id']) && $outgoing_chat_id == $row2['outgoing_chat_id']) ? "You: " : '';
        $offline = ($row['status'] == "Offline Now") ? "offline" : "";
        $hid_me = ($outgoing_chat_id == $row['user_id']) ? "hide" : "";
        $output .= '<a href="chat.php?user_id='.htmlspecialchars($row['user_id']).'">
            <div class="content">
                <img src="../uploaded_files/user_images/'.htmlspecialchars($row['image']).'" alt="">
                <div class="details">
                    <span>'.htmlspecialchars($row['name']).'</span>
                    <p>'.htmlspecialchars($you . $chat).'</p>
                </div>
            </div>
            <div class="status-dot '.$offline.'"></div>
        </a>';
    }
?>