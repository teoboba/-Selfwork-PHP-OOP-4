<?php

class Car {
   private $num_telaio;

   public function __construct($telaio){
      $this->num_telaio = $telaio;
   }

   protected function getTelaio(){
      return $this->num_telaio;
   }
}

class Fiat extends Car {
   protected $license;
   protected $name;

   public function __construct($name, $license, $telaio){
      
   parent::__construct($telaio);
   $this->name = $name;
   $this->license = $license;
   }

public function printDetails(){
   
   echo "La mia macchina è $this->name , con targa $this->license e numero di telaio " . $this->getTelaio() . "\n";
}

}

$myCar = new Fiat ("Panda", "ND 123 OJ", "1234");
$myCar->printDetails();