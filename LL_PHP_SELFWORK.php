<?php

// classificazione animale
// vertebrati
class Vertebrate {

    public function __construct() {
        $this->printVertebrate();
    }

    protected function printVertebrate() {
        echo "Sono un animale vertebrato \n";
    }
}
    // sangue caldo
    class WarmBlood extends Vertebrate {

        public function __construct() {
            // richiama funzione del padre
            parent::__construct();
            // attiva funzione protected 
            $this->printWarmBlood();
        }

        // metodo per stampa
        protected function printWarmBlood() {
            echo "Sono un animale a sangue caldo \n";
        }
    }
        // mammiferi
        class Mammal extends WarmBlood{
            // costruttore
            public function __construct(){
                parent::__construct();
                $this->printMammal();
            }
            // metodo protected 
            protected function printMammal(){
                echo "Sono un mammifero \n";
            }
        }

        // uccelli
        class Birds extends WarmBlood{
            // costruttore
            public function __construct(){
                parent::__construct();
                $this->printBirds();
            }
            // metodo protected 
            protected function printBirds(){
                echo "Sono un uccello \n";
            }
        }


    // sangue freddo
    class ColdBlood extends Vertebrate {

        public function __construct() {
            // richiama funzione del padre
            parent::__construct();
            $this->printColdBlood();
        }

        // metodo 
        protected function printColdBlood() {
            echo "Sono un animale a sangue freddo \n";
        }
    }

        // pesci
        class Fish extends ColdBlood{
            // costruttore
            public function __construct(){
                parent::__construct();
                $this->printFish();
            }
            // metodo protected 
            protected function printFish(){
                echo "Sono un pesce \n";
            }
        }

        // rettili
        class Reptiles extends ColdBlood{
            // costruttore
            public function __construct(){
                parent::__construct();
                $this->printReptiles();
            }
            // metodo protected 
            protected function printReptiles(){
                echo "Sono un rettile \n";
            }
        }

        // anfibi
        class Amphibians extends ColdBlood{
            // costruttore
            public function __construct(){
                parent::__construct();
                $this->printAmphibians();
            }
            // metodo protected 
            protected function printAmphibians(){
                echo "Sono un anfibio \n";
            }
        }


$rana = new Amphibians();

?>