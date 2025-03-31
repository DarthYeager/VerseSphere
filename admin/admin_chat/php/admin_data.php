<?php
    include '../../../components/connect.php';
    if (!isset($_SESSION['admin_id'])) {
        header('location: ../../../login.php');
        exit();
    }
    $outgoing_chat_id = $_SESSION['admin_id'];
    $sql = "SELECT * FROM admin WHERE admin_id != :outgoing_chat_id";
    $query = $conn->prepare($sql);
    $query->execute(['outgoing_chat_id' => $outgoing_chat_id]);
    while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
        $sql2 = "SELECT * FROM admin_chats WHERE 
                 (incoming_chat_id = :admin_id OR outgoing_chat_id = :admin_id) 
                 AND (outgoing_chat_id = :outgoing_chat_id OR incoming_chat_id = :outgoing_chat_id) 
                 ORDER BY admin_id DESC LIMIT 1";     
        $stmt2 = $conn->prepare($sql2);
        $stmt2->execute([
            'admin_id' => $row['admin_id'], 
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
        $hid_me = ($outgoing_chat_id == $row['admin_id']) ? "hide" : "";
        $output .= '<a href="chat.php?admin_id='.htmlspecialchars($row['admin_id']).'">
            <div class="content">
                <img src="../../../uploaded_files/admin_images/'.htmlspecialchars($row['image']).'" alt="">
                <div class="details">
                    <span>'.htmlspecialchars($row['name']).'</span>
                    <p>'.htmlspecialchars($you . $chat).'</p>
                </div>
            </div>
            <div class="status-dot '.$offline.'"></div>
        </a>';
    }
?>