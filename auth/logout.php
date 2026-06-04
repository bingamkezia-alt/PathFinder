<?php
require_once '../config/config.php';
session_destroy();
redirect(APP_URL . '/auth/login.php');
