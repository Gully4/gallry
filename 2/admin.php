<?php

$file = 'ucapan.json';

$data = [];

if(file_exists($file)){

    $json = file_get_contents($file);

    $data = json_decode($json, true);

    if(!is_array($data)){
        $data = [];
    }
}

?>