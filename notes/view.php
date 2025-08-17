<?php
// انا رح اقدر اعرض ملاحظات كل شخص لما يفتح تطبيق كيف اكيد عن طريق الاي دي لانو برايمري كي وما بتكرر


include "../connectfile.php";

//استخدمت بس نوتس يوزر لانو انا هون بهمني اعرض كل الملاحظات الخاصة بهاض اليوزر
$userid = filterRequest("id");


$stmt= $connect->prepare("SELECT * FROM notes WHERE `notes_users`= ?");
 $stmt->execute(array($userid));

$data=$stmt->fetchAll(PDO::FETCH_ASSOC);
 
 $count= $stmt->rowCount();
 if($count>0){
    echo json_encode(array("status"=>"success", "data"=>$data));
 } else{
    echo json_encode(array("status"=>"failed"));
 }



?>