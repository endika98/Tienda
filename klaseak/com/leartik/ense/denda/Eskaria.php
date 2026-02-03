<?php
namespace com\leartik\ense\denda;


use com\leartik\ense\bezeroak\Bezeroa;

class Eskaria {
    private $id;
    private $data;
    private $egoera; 
    
    
    private $bezeroa;   
    private $detaileak; 

    public function __construct() {
        $this->detaileak = [];
    }

    
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getData() { return $this->data; }
    public function setData($data) { $this->data = $data; }

    public function getEgoera() { return $this->egoera; }
    public function setEgoera($egoera) { $this->egoera = $egoera; }

    
    public function setBezeroa($bezeroa) { $this->bezeroa = $bezeroa; }
    public function getBezeroa() { return $this->bezeroa; }

    public function setDetaileak($detaileak) { $this->detaileak = $detaileak; }
    public function getDetaileak() { return $this->detaileak; }

    
    
    public function getGuztira() {
        $total = 0;
        if (!empty($this->detaileak)) {
            foreach ($this->detaileak as $detailea) {
                
                
                $prod = $detailea->getProduktua();
                if ($prod) {
                    $total += ($prod->getPrecio() * $detailea->getKopurua());
                }
            }
        }
        return $total;
    }
}
?>