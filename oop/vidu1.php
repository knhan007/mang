<?php
    class xe{
        public $mau;
        public $tocdo;
        public function chay():void{
            echo "xe đang chạy".$this->tocdo."km/h";}
    
    }
    $xe1 = new xe();
    $xe1->mau = "Đỏ";
    $xe1->tocdo = 100;
    $xe1->chay(); 
    echo "xe có màu: ".$xe1->mau." và tốc độ: ".$xe1->tocdo."km/h";
?>