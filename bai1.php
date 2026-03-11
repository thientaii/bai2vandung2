<?php

function mayTinh($a, $b, $phepTinh){
    switch($phepTinh){
        case '+':
            return $a + $b;

        case '-':
            return $a - $b;

        case '*':
            return $a * $b;

        case '/':
            if($b == 0){
                return "Lỗi: Không thể chia cho 0.";
            }
            return $a / $b;

        default:
            return "Lỗi: Phép tính không hợp lệ.";
    }
}

echo "10 + 5 = ".mayTinh(10,5,'+')."<br>";
echo "10 - 5 = ".mayTinh(10,5,'-')."<br>";
echo "10 * 5 = ".mayTinh(10,5,'*')."<br>";
echo "10 / 0 = ".mayTinh(10,0,'/')."<br>";

?>