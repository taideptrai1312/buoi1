<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buổi 1 php</title>
</head>
<body>
    <?php
        // 1. in ra màn hình
        echo "Hello world! <br>";
        // xuống dòng dùng br
        echo "Hi <br>";
        
        // 2. Biến
        // Cú pháp $ + tên biến = giá trị Biến
        $ten = "Tai";
        $tuoi = 20;
        echo $ten." ". $tuoi . " tuổi <br>";

        // 3. Hằng
        define("soPi", "3.14");
        echo soPi . "<br>";
        
        // 4. Phân biệt dấu " " và ' '
        echo '$ten' . "<br>";
        echo "$ten" . "<br>";

        // 5. Chuỗi 
        # kiểm tra độ dài chuỗi 
        echo strlen($ten) . "<br>";
        # đếm số từ
        echo str_word_count($ten) . "<br>";
        # tìm kiếm kí tự trong chuỗi
        echo strpos($ten, "a") . "<br>";
        # thay thế kí tự trong chuỗi
        echo str_replace("Tai", "Moi", $ten) . "<br>";

        // 6. Toán tử
        $soThuNhat = 10;
        $soThuHai = 5;
        
        # phép + - * /
        # += -= /= %=
        # so sánh == != > < >= <= ===
        echo $soThuNhat + $soThuHai  . "<br>";

        // 7. Câu điều kiện
        //  if("điều kiện){
        //     logic
        // }
        //     elseif("điều kiện"){
        //     //logic
        // }
        //     else{
        //         //logic
        //     }   

        $tong = $soThuNhat + $soThuHai;
        if($tong < 15){
            echo $tong . "nhỏ hơn 15";
        }
        elseif($tong == 15){
            echo $tong;
        }
        else {
            echo "lớn hơn 15";
        }

        // 8. switch case 
        $color = "red";
        switch ($color){
            case "red":
                echo "is red";
                break;
            case "blue":
                echo "is blue";
                break;
            default:
                echo "no color";
                break;
        }
        
        // 9. for
        for ($i=0; $i<10; $i++){
            echo $i . "<br>";
        }
        // 10. Mảng
        $mang = ["Tai", "Moi", "Moi Tyson"];
        echo count($mang). "<br>";
        echo $mang[2]. "<br>";
        print_r($mang);
        $mang[0] = "Moi Cuise";
        //thêm
        $mang[] = "Jonny Moi";
        print_r($mang);
        // xóa
        unset($mang[3]);
        print_r($mang);

    ?>
</body>
</html>