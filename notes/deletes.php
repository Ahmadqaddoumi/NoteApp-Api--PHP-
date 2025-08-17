<?php

//لازم عند حذف كل ملاحظة احذف الصورة كمان من السيرفر
include "../connectfile.php";

$noteid = filterRequest("id");
$imagename= filterRequest("imagename");// 


$stmt= $connect->prepare("DELETE FROM `notes` WHERE `notes_id`= ?");
 $stmt->execute(array($noteid));

 $count= $stmt->rowCount();
 if($count>0){
   deleteFiles("../upload", $imagename);
    echo json_encode(array("status"=>"success"));
 } else{
    echo json_encode(array("status"=>"failed"));
 }


?>