<?php

require_once __DIR__ . '/../auth.php';

logout_user();
header('Location: ' . url_to('index.php'));
exit;

