<?php 
    @include '../components/connect.php';
    session_start();
    $outgoing_chat_id = $_SESSION['user_id'];
    $searchOn = mysqli_real_escape_string($conn, $_POST['searchOn']);
    $sql = "SELECT * FROM users WHERE NOT user_id = {$outgoing_id}
            AND(name LIKE '%{$searchOn}%' OR email LIKE '%{$searchOn}%')";
    $query = mysqli_query($conn, $sql);
    $output = "";
    if(mysqli_num_rows($query) == 0){
        $output .= "No users are available to chat";
    }
    elseif(mysqli_num_rows($query) > 0){
       include 'user_data.php';
    }
    echo $output;
?>