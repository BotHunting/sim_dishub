<?php
// DELEGATE: koneksi terpusat ada di config/database.php (via assets/config.php shim)
// (memperbaiki path yang sebelumnya kurang '/' — bug lama)
require_once __DIR__ . '/../../assets/config.php';
// variabel $koneksi langsung bisa digunakan
