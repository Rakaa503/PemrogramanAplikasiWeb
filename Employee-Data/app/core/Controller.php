<?php

class Controller
{
    protected function view($file, $data = [])
    {
        extract($data);

        require __DIR__ . '/../views/' . $file . '.php';
    }

    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}
