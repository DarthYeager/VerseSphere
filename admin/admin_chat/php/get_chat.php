<?php
    session_start();
    if (isset($_SESSION['admin_id'])) {
        include "../../../components/connect.php";
        if (!$conn) {
            die("Database connection failed");
        }
        $outgoing_chat_id = (int)$_SESSION['admin_id']; 
        $incoming_chat_id = (int)$_POST['incoming_chat_id'];
        $output = "";
        $sql = "SELECT admin_chats.*, admin.image AS sender_image FROM admin_chats 
                LEFT JOIN admin ON admin.admin_id = admin_chats.outgoing_chat_id
                WHERE (outgoing_chat_id = :outgoing_chat_id AND incoming_chat_id = :incoming_chat_id)
                OR (outgoing_chat_id = :incoming_chat_id AND incoming_chat_id = :outgoing_chat_id)
                ORDER BY chat_id";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':outgoing_chat_id', $outgoing_chat_id, PDO::PARAM_INT);
        $stmt->bindParam(':incoming_chat_id', $incoming_chat_id, PDO::PARAM_INT);
        $stmt->execute();
        $sql3 = "SELECT * FROM admin WHERE admin_id = :incoming_chat_id";
        $stmt3 = $conn->prepare($sql3);
        $stmt3->bindParam(':incoming_chat_id', $incoming_chat_id, PDO::PARAM_INT);
        $stmt3->execute();
        $row2 = $stmt3->fetch(PDO::FETCH_ASSOC);
        if ($stmt->rowCount() > 0) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $sender_image = $row['sender_image']; 
                $receiver_image = $row2['image'];
                if ($row['outgoing_chat_id'] == $outgoing_chat_id) { 
                    if ($row['chat'] == '' && $row['chat_img'] != '') {
                        $output .= '<div class="chat outgoing">
                            <div class="details">
                                <p><img src="../admin_chat/uploaded_img/' . $row['chat_img'] . '" alt=""></p>
                            </div>
                        </div>';
                    } else {
                        $output .= '<div class="chat outgoing">
                            <div class="details">
                                <p>' . $row['chat'] . '</p>
                            </div>
                        </div>';
                    }
                }
                else { 
                    if ($row['chat'] == '' && $row['chat_img'] != '') {
                        $output .= ' <div class="chat incoming">
                            <img src="../../uploaded_files/admin_images/' . $sender_image . '" alt="">
                            <div class="details">
                                <p><img src="../admin_chat/uploaded_img/' . $row['chat_img'] . '" alt=""></p>
                            </div>
                        </div>';
                    }
                    else {
                        $output .= ' <div class="chat incoming">
                            <img src="../../uploaded_files/admin_images/' . $sender_image . '" alt="">
                            <div class="details">
                                <p>' . $row['chat'] . '</p>
                            </div>
                        </div>';
                    }
                }
            }
        }
        else {
            $output .= '<div class="text">
                <img src="../../uploaded_files/admin_images/' . $row2['image'] . '" alt="">
                <span>No messages available. Once you send a message, it will appear here.</span>
            </div>';
        }
        echo $output;
    }
    else {
        header('location: login.php');
    }
?>