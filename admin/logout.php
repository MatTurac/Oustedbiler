<?php
require_once __DIR__ . '/../includes/auth.php';
ob_logout();
header('Location: login.php');
