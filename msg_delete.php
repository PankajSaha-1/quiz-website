<?php
    include "db.php";
    if($_GET['delete']){
        $delete_id=$_GET['delete'];
        $sql="DELETE FROM contact_messages WHERE id='$delete_id'";
        $del=mysqli_query($conn,$sql);
    }
    header("location:messege.php");
    
?>



<?php