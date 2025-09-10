//câu9:

<?php
function inMaTran() {
    
    for ($i = 0; $i < 5; $i++) {
        for ($j = 0; $j < 7; $j++) {
            // In dấu * cho viền ngoài
            if ($i == 0 || $i == 4 || $j == 0 || $j == 6) {
                echo "* ";
            } else {
                
                echo "&nbsp;&nbsp;";
            }
        }
        echo "<br>";
    }
}

// Test hàm
inMaTran();
?>

// Câu 10: 

<?php

function tinhTrungBinhCong($mang) {
    if (empty($mang)) {
        return 0;
    }
    
    $tong = 0;
    $soPhanTu = count($mang);
    
    foreach ($mang as $giaTri) {
        $tong += $giaTri;
    }
    
    return $tong / $soPhanTu;
}

// Kiểm thử
$mangSo = [1, 2, 3, 4, 5];
$trungBinh = tinhTrungBinhCong($mangSo);
echo "Trung bình cộng của mảng là: $trungBinh";
?>

//Câu 8: 

<?php

function giaiPhuongTrinhBac2($a, $b, $c) {
    // Kiểm tra các hệ số
    if ($a == 0) {
        echo "Không phải phương trình bậc 2";
        return;
    }
    
    // Tính delta
    $delta = $b * $b - 4 * $a * $c;
    
    // Kiểm tra và giải phương trình
    if ($delta < 0) {
        echo "Phương trình vô nghiệm";
    } elseif ($delta == 0) {
        $x = -$b / (2 * $a);
        echo "Phương trình có nghiệm kép x = $x";
    } else {
        $x1 = (-$b + sqrt($delta)) / (2 * $a);
        $x2 = (-$b - sqrt($delta)) / (2 * $a);
        echo "Phương trình có 2 nghiệm:<br>";
        echo "x1 = $x1<br>";
        echo "x2 = $x2";
    }
}

// Kiểm thử
giaiPhuongTrinhBac2(1, -5, 6); // x1 = 3, x2 = 2
?>