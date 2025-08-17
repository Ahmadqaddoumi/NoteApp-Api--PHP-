<?php
define('MB', 1048576);// const
function filterRequest($requestname){

  return  htmlspecialchars(string: strip_tags($_POST[$requestname]));
}

function imageUpload($imageRequest){

  global $msgerror;
  // حطيت راند عشان اسم الصورة ما يكرر لانو يونيك لازم فجطيت قبله رقم
  $imagename= rand(1000,10000) .$_FILES[$imageRequest]["name"];
  $imagetmp= $_FILES[$imageRequest]["tmp_name"];
  $imagesize= $_FILES[$imageRequest]["size"];
  $allowExt=array("jpg","png","gif","mp3","pdf");
  $stringToArray= explode(".", $imagename);
  $ext=  end($stringToArray);
  $ext=strtolower($ext);

  // اذا كان فش اسم ولاحقته غير موجودة من ضمن الاراي 
  if(!empty($imagename) && !in_array( $ext, $allowExt)){
    $msgerror[]="Ext";
  }

  // هون انا قايلهىاذا الصورة اكبر من 2 ميجا رجعلي خطأ
  if($imagesize> 2* MB)// وحدة قياس اميج هون بايت لازم احولها ميجا عن طريق الضرب بالديفين الي عرفتو فوق
  {
     $msgerror[]= "size";
  }

  if(empty($msgerror)){
    // بوخذ الصورة من المسار المؤقت وبرفعها على السيرفر بالمسار الي لنت رح تحدده
    //../upload/  بستخدمها مثلا لما اعمل اختبار للا اي بي اي من خلال ملف الاد فلازم استخدم دوت دوت عشان ا\لع برا ملف نوتس
    // واصير على مستوى ملف الفنكشنز
  move_uploaded_file($imagetmp, "../upload/". $imagename);
  return $imagename;
  } else{
    return "fail";
  }

}


function deleteFiles($dir, $imagename){
  // بتحقق هل الملف موجود قبل ما اجرب احذف
  if(file_exists($dir . "/" . $imagename)){
    unlink($dir . "/" . $imagename);//  هاي فنكشن بلت ان بتحذفلي الملف
  }
}


// ما تحفظو هاض الفنكشن للحماية عشان مو اي شخص يقدر يوصل للايب بي اي ويعدل
// فانت لاحظ للاتصال بالاي بي اي في تحت يوزر نيم وباسسورد
function checkAuthenticate(){
    if (isset($_SERVER['PHP_AUTH_USER'])  && isset($_SERVER['PHP_AUTH_PW'])) {

        if ($_SERVER['PHP_AUTH_USER'] != "wael" ||  $_SERVER['PHP_AUTH_PW'] != "wael12345"){
            header('WWW-Authenticate: Basic realm="My Realm"');
            header('HTTP/1.0 401 Unauthorized');
            echo 'Page Not Found';
            exit;
        }
    } else {
        exit;
    }
}

?>