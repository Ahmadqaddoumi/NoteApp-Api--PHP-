<?php


include "../connectfile.php";
// اما هون بالايديت لازم اضيف الاي دي الخاص بالملاحظة عشان اعرف شو هي الملاحظة الي بدي اعدلها
$noteid = filterRequest("id");//"id" مهم هذول الاسماء لازم تكت نفسهم بفلاتر
$title = filterRequest("title");//"title" مهم هذول الاسماء لازم تكت نفسهم بفلاتر
$content =filterRequest("content");//"content" مهم هذول الاسماء لازم تكت نفسهم بفلاتر
$imagename =filterRequest("imagename");

// هاي عشان يشوف اذا الشخص عدل ولا لا فبسال هل الجلوبال اراي فيها فايل اذا اه معناتو اعمل اوفر رايد
if(isset($_FILES["file"])){
   deleteFiles("../upload", $imagename);
$imagename= imageUpload("file");


}


$stmt= $connect->prepare("UPDATE `notes` SET 
`notes_title`= ? ,`notes_content`= ? ,`notes_image`=? WHERE notes_id= ?");
 $stmt->execute(array($title,$content,$imagename,$noteid));

 $count= $stmt->rowCount();
 if($count>0){
    echo json_encode(array("status"=>"success"));
 } else{
    echo json_encode(array("status"=>"failed"));
 }


?>