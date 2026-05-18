<?php

class HomeController extends Controller {

    public function index() {

        $data = [
            "title" => "Admin Dashboard"
        ];

        $this->view("home", $data);
    }
}