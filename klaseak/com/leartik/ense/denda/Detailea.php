<?php
namespace com\leartik\ense\denda;


use com\leartik\ense\produktuak\Produktua;

class Detailea {
    private $produktua;
    private $kopurua;

    public function __construct() {
    }

    public function setProduktua(Produktua $produktua) {
        $this->produktua = $produktua;
    }

    public function getProduktua() {
        return $this->produktua;
    }

    public function setKopurua($kopurua) {
        $this->kopurua = $kopurua;
    }

    public function getKopurua() {
        return $this->kopurua;
    }

    
    public function getGuztira() {
        if ($this->produktua) {
            return $this->produktua->getPrecio() * $this->kopurua;
        }
        return 0;
    }
}
?>