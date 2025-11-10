<?php

function e($str){
    return htmlspecialchars($str ?? '' , ENT_QUOTES, 'UTF-8');


}

function flash_set($key, $msg){
    $_SESSION ['flash'][$key] = $msg;

}

function flash_get($key){
    $val = $_SESSION['flash'][$key] ?? null;
    if($val) unset($_SESSION['flash'][$key]);
    return $val;
}