<?php
$myfile = fopen("newfile.txt", "a") or die("Unable to open file!");
$txt = "Jame 200\n";
fwrite($myfile, $txt);
$txt = "Jame 700\n";
fwrite($myfile, $txt);
fclose($myfile);
echo "บันทึกข้อมูลเรียบร้อย";
?>