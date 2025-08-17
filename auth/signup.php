<?php
// process sign up is insert to databaseلما الشخص يدخل الباينات
// process sign up is select to database برضه لازم عشان لما يدخل بيانات اتاكد اذا موجود ولا لا

include "../connectfile.php";//--->../ لانو الساين جوا ملف والكونكت برا فهاي معناها ارجع لبرا  خطوة لورا

$username = filterRequest("username");
$email = filterRequest("email");
$password = filterRequest("password");

$stmt= $connect->prepare("INSERT INTO `users`(`username`, `email`, `password`)
 VALUES (?,?,?)");
 $stmt->execute(array($username,$email,$password));

 $count= $stmt->rowCount();
 if($count>0){
    echo json_encode(array("status"=>"success"));
 } else{
    echo json_encode(array("status"=>"failed"));
 }

 //الصفحة هاي قبل ما تبرطها بكود فرونت اختبرها عن طريق ثندر كلاينت جرب ارسل بيانات
 //وشوف الريكويست الي رح ترجع اذا تم ادخال البيانات رح ترجع كود جيسون في سكسسز
 // والي بقدر اتعامل معه في flutter
?>