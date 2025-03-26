<?php
     while($row = mysqli_fetch_assoc($query)){
        $sql2 = "SELECT * FROM chats WHERE (incoming_chat_id = {$row['user_id']}
                 OR outgoing_chat_id = {$row['user_id']}) AND (outgoing_chat_id = {$outgoing_id}
                 OR incoming_chat_id = {$outgoing_id}) ORDER BY chat_id DESC LIMIT 1";
                 $query2 = mysqli_query($conn, $sql2);
                 $row2 = mysqli_fetch_assoc($query2);
                (mysqli_num_rows($query2) > 0) ? $result = $row2['chat'] : $result = "No message available";
                (strlen($result) > 28) ? $chat = substr($result , 0, 28) . '....' : $chat = $result;
                if(mysqli_num_rows($query2) != 0){
                    if($row2['chat'] == '' && $row2['chat_img'] != ''){
                        $chat = 'image';
                    }
                }
                if(isset($row2['outgoing_chat_id'])){
                    ($outgoing_id == $row2['outgoing_chat_id']) ? $you = "You: " : $you = '';
                }else{
                    $you = '';
                }
                ($row['status'] == "Offline Now") ? $offline = "offline" : $offline = "";
                ($outgoing_id == $row['user_id']) ? $shid_me = "hide" : $hid_me = "";
            $output .= '<a href="chat.php?user_id='.$row['user_id'].'">
            <div class="content">
                <img src="..chat/uploaded_img/'.$row['img'].'" alt="">
                <div class="details">
                    <span>'.$row['name'].'</span>
                    <p>'.$you . $chat .'</p>
                </div>
            </div>
            <div class="status-dot '.$offline.'"></div>
        </a>';
        }
?>