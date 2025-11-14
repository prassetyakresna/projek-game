<?php
require_once '../config.php';

session_destroy();
jsonResponse(true, 'Logout berhasil');
