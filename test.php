<?php
/*
// كل وظيفة الي بعمله هسا عشان لما نيجي نرفع صور لانو اخطر اشي رفع الملفات 
// لانو ممكن هكر يرفع ملف بي اش بي وانت مفكر حالك قاعد بترفع الايميج
// فانا قبل اي رفع لاوم اتكاد من الامتداد تبع الملف عن طريق الاكسبلود مع ان اراي

$text="image.jpg";

$strtoarray= explode(".",$text);//  وظيفتها تحول السترنج لاراي
// وبدها تو بارمتر السيبيريتر وال المتغير 

echo "<pre>";
print_r($strtoarray);
echo "</pre>";
echo "<br/>";

$ext= end($strtoarray);// return the last element in array;
echo  $ext;
echo "<br/>";

$allowExt= array("jpg","png","gif");

if(in_array($ext,$allowExt)){

    echo"Yes";
}else{
    echo"No";
}*/

//////////////////////////file
$file= $_FILES["file"];

echo "<pre>";
print_r($file);
echo "</pre>";


?>