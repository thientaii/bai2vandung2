<?php

function daoNguocChuoi($chuoi){
    return strrev($chuoi);
}

$chuoi = "free fire";

echo "Chuỗi đảo ngược của chuỗi $chuoi là: ".daoNguocChuoi($chuoi);

?>