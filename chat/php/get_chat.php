<?php
    session_start();
    if (isset($_SESSION['user_id'])) {
        include "../../components/connect.php";
        if (!$conn) {
            die("Database connection failed");
        }
        $outgoing_chat_id = (int)$_SESSION['user_id']; 
        $incoming_chat_id = (int)$_POST['incoming_chat_id'];
        $output = "";
        $sql = "SELECT chats.*, users.image AS sender_image FROM chats 
                LEFT JOIN users ON users.user_id = chats.outgoing_chat_id
                WHERE (outgoing_chat_id = :outgoing_chat_id AND incoming_chat_id = :incoming_chat_id)
                OR (outgoing_chat_id = :incoming_chat_id AND incoming_chat_id = :outgoing_chat_id)
                ORDER BY chat_id";
        
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':outgoing_chat_id', $outgoing_chat_id, PDO::PARAM_INT);
        $stmt->bindParam(':incoming_chat_id', $incoming_chat_id, PDO::PARAM_INT);
        $stmt->execute();
        $sql3 = "SELECT * FROM users WHERE user_id = :incoming_chat_id";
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
                                <p><img src="uploaded_img/' . $row['chat_img'] . '" alt=""></p>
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
                            <img src="../uploaded_files/user_images/' . $sender_image . '" alt="">
                            <div class="details">
                                <p><img src="uploaded_img/' . $row['chat_img'] . '" alt=""></p>
                            </div>
                        </div>';
                    }
                    else {
                        $output .= ' <div class="chat incoming">
                            <img src="../uploaded_files/user_images/' . $sender_image . '" alt="">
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
                <img src="../uploaded_files/user_images/' . $row2['image'] . '" alt="">
                <span>No messages available. Once you send a message, it will appear here.</span>
            </div>';
        }
        echo $output;
    }
    else {
        header('location: login.php');
    }
?>