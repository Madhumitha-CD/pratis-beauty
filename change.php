<?php
include('admin/config.php');
$get = mysqli_query($conn, "SELECT * FROM our_jewellery  ");




while($st=mysqli_fetch_array($get)){
    $a=$st['image_path'];
    $v=explode('/',$a);
   
   
    $b=$v[2] ;
   
    $newString = substr($b, 4); // Removes the first 4 characters
    $o=$v[0]."/".$v[1]."/".$newString ;
     // Outputs ", World!"

    $sql=mysqli_query($conn ,"UPDATE our_jewellery SET image_path ='$o'WHERE image_path='$a' ");

}

?>