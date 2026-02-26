<?php

    class Errors extends Controllers{

        public function __construct()
        {
            return parent::__construct();
        }

        public function notFound()
        {
            $this->Views->getView($this,"Error");
        }
    }

    $notFound = new Errors();
    $notFound->notFound();