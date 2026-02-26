<?php

    class HomeModel extends Mysql
    {
        public function __construct(){

            parent::__construct();
        }

        public function datosPersonales(){

            $datos['nombre'] = "franco iglesias";
            $datos['email'] = "francoigls@gmail.com";
            $datos['sitioweb'] = "www.francoigls.com";

            return $datos;
        }
    }
