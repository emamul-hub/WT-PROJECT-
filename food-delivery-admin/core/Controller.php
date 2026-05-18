<?php

class Controller {

    public function view($view, $data = []) {

        extract($data);

        $viewPath = "app/views/" . $view . ".php";

        require_once "app/views/layouts/admin.php";
    }
}