<<?php
$target_dir = "uploads/";
$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

if(isset($_POST["submit"])) {
    // ตรวจสอบว่าเป็นรูปภาพจริงหรือไม่
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check === false) {
        $uploadOk = 0;
    }

    // ตรวจสอบว่าไฟล์ซ้ำหรือไม่
    if (file_exists($target_file)) {
        $uploadOk = 0;
    }

    // ตรวจสอบขนาดไฟล์ (ไม่เกิน 500KB)
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        $uploadOk = 0;
    }

    // ตรวจสอบนามสกุลไฟล์
    if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
        $uploadOk = 0;
    }

    // ถ้าทุกอย่างผ่าน (uploadOk ยังเป็น 1) ให้ทำการแสดงรูป
    if ($uploadOk == 1) {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            // แสดงรูปภาพที่อัปโหลดสำเร็จเพียงอย่างเดียว
            echo "<div style='text-align:center; margin-top:20px;'>";
            echo "<h2>Upload Success!</h2>";
            echo "<img src='" . $target_file . "' style='max-width:500px; border-radius:10px; box-shadow: 0 4px 8px rgba(0,0,0,0.2);'>";
            echo "</div>";
        } else {
            echo "Error uploading file.";
        }
    } else {
        echo "Invalid file or file already exists.";
    }
}
?>