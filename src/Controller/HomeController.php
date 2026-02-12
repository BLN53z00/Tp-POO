<?php

namespace App\Controller;

class HomeController extends AppController
{
    public function index(): void
    {
        $voiture = ["Scenic", "Renault"];
        echo $voiture[1];
        $voiture = ["model" => "Scenic", "brand" => "Renault"];
        echo $voiture["brand"];
        $this->render("home/index.html.php", ["username" => "pjehan"]);
    }

    public function about(): void
    {
        echo "<h1>À propos</h1>";
    }
}