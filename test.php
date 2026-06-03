<?php

include 'koneksi.php';

if($conn){
    echo "Koneksi Berhasil";
}else{
    echo "Koneksi Gagal";
}