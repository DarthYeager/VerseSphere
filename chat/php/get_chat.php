<?php
    session_start();
    if(isset($_SESSION['user_id'])){
        @include "../components/connect.php";
        $outgoing_chat_id = $_SESSION['user_id'];
        $incoming_chat_id = mysqli_real_escape_string($conn, $_POST['incoming_chat_id']);
        $output = "";
         $sql = "SELECT * FROM chats LEFT JOIN users ON users.user_id = chats.outgoing_chat_id
                    WHERE (outgoing_chat_id = {$outgoing_chat_id} AND incoming_chat_id = {$incoming_chat_id})
                    OR (outgoing_chat_id = {$incoming_chat_id} AND incoming_chat_id = {$outgoing_chat_id}) ORDER BY chat_id ";
        $query = mysqli_query($conn, $sql);
        $sql3 = mysqli_query($conn, "SELECT * FROM users WHERE user_id = '$incoming_chat_id' ")
                                    or die('query failed');
        $row2 = mysqli_fetch_assoc($sql3);
        if(mysqli_num_rows($query) > 0){
            while($row = mysqli_fetch_assoc($query)){
                if($row['outgoing_chat_id'] === $outgoing_chat_id){
                    if($row['chat'] == '' && $row['chat_img'] != ''){
                        $output .= '<div class="chat outgoing">
                        <div class="details">
                            <p><img src="uploaded_img/'.$row['chat_img'].'" alt=""></p>
                        </div>
                    </div>';
                    }else{
                        $output .= '<div class="chat outgoing">
                        <div class="details">
                            <p>'.$row['chat'].'</p>
                        </div>
                    </div>';
                    }
                }else{
                    if($row['chat'] == '' && $row['chat_img'] != ''){
                        $output .= ' <div class="chat incoming">
                        <img src="uploaded_img/'.$row2['image'].'" alt="">
                        <div class="details">
                            <p><img src="uploaded_img/'.$row['chat_img'].'" alt=""></p>
                        </div>
                    </div>';
                    }else{
                        $output .= ' <div class="chat incoming">
                        <img src="uploaded_img/'.$row2['image'].'" alt="">
                        <div class="details">
                            <p>'.$row['chat'].'</p>
                        </div>
                    </div>';
                    }
                }
            }
            }else{
                $output .= '<div class="text">
                <img src="uploaded_img/'.$row2['image'].'" alt="">
                <span>No message are available. Once you send message will appear here.</span>
            </div>';
        }
        echo $output;
    }else{
        header('location: login.php');
    }

?>