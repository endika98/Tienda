<?php
namespace com\leartik\ense\bezeroak;

class Bezeroa {
    private $id;
    private $izena;
    private $abizenak;
    private $helbidea;
    private $herria;
    private $postaKodea;
    private $probintzia;
    private $emaila;
    private $pasahitza; 

    
    public function __construct() {}

    
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getIzena() { return $this->izena; }
    public function setIzena($izena) { $this->izena = $izena; }

    public function getAbizenak() { return $this->abizenak; }
    public function setAbizenak($abizenak) { $this->abizenak = $abizenak; }

    public function getHelbidea() { return $this->helbidea; }
    public function setHelbidea($helbidea) { $this->helbidea = $helbidea; }

    public function getHerria() { return $this->herria; }
    public function setHerria($herria) { $this->herria = $herria; }

    public function getPostaKodea() { return $this->postaKodea; }
    public function setPostaKodea($postaKodea) { $this->postaKodea = $postaKodea; }

    public function getProbintzia() { return $this->probintzia; }
    public function setProbintzia($probintzia) { $this->probintzia = $probintzia; }

    public function getEmaila() { return $this->emaila; }
    public function setEmaila($emaila) { $this->emaila = $emaila; }

    public function getPasahitza() { return $this->pasahitza; }
    public function setPasahitza($pasahitza) { $this->pasahitza = $pasahitza; }
}
?>