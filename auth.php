<?php
if(session_status()===PHP_SESSION_NONE) session_start();
function requiereSesion(){ if(empty($_SESSION['id_usuario'])){header('Location: index.php?sesion=1');exit;} }
