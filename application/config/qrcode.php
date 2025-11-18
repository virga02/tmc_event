<?php
defined('BASEPATH') or exit('No direct script access allowed');

$config['cacheable']    = true; // Cache aktif
$config['cachedir']     = './application/cache/'; // Folder cache
$config['errorlog']     = './application/logs/'; // Folder error log
$config['imagedir']     = './assets/images/qrcode/'; // Folder penyimpanan QR Code
$config['quality']      = true; // Kualitas gambar
$config['size']         = 1024; // Ukuran QR Code
$config['black']        = [255, 255, 255]; // Warna hitam
$config['white']        = [0, 0, 0]; // Warna putih
