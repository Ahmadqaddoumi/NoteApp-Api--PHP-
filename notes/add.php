<?php


include "../connectfile.php";
//هون انا مو بحاجة لل اي دي تبع الملاحظة لانو هو اصلا لسا مو موجود لاني هون لسا بدي 
// اضضيف الملاحظة فال اي دي لسا مو موجود وهو اوتو انكرمنت ففش داعي اضيفو
$title = filterRequest("title");//"title" هون لو سميته هيك لازم بفلاتر نفس الاشي
$content = filterRequest("content");
$userid =filterRequest("id");

$imagename= imageUpload("file");
 
//يعني لو الصزرة انرفعت ضيفلي الملاحظة على الداتا بيس
if($imagename!="fail"){
$stmt= $connect->prepare("INSERT INTO `notes`(`notes_title`, `notes_content`, `notes_users`,`notes_image`)
 VALUES (?,?,?,?)" );
 $stmt->execute(array($title,$content ,$userid,$imagename));

 $count= $stmt->rowCount();
 if($count>0){
    echo json_encode(array("status"=>"success"));
 } else{
    echo json_encode(array("status"=>"failed"));
 }
} else{
   echo json_encode(array("status"=>"failed")); 
}




?>