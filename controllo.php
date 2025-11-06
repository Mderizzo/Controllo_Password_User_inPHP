<?php
    
    if (isset($_POST["user"]) && isset($_POST["password"])){
        
        
        define("user", "Marco");

        define("Password", "1234");

        //salvo utente inserito
    $user = ($_POST["user"]);

        //salvo la password inserita
    $password = ($_POST["password"]);

        if ($user == user && $password == Password){

            echo "<p>accesso permesso</p>";

        } else {

            echo "<p>errore di password o utente</p>";
        }
        
       }

    





?>