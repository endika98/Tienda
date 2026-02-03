<?php
namespace com\leartik\ense\denda;

class Saskia {
    private $detaileak;

    public function __construct() {
        $this->detaileak = array();
    }

    public function setDetaileak($detaileak) {
        $this->detaileak = $detaileak;
    }

    public function getDetaileak() {
        return $this->detaileak;
    }

    
    public function detaileaGehitu(Detailea $detaileaBerria) {
        $idNuevo = $detaileaBerria->getProduktua()->getId();
        $detaileaExistente = $this->getDetaileaByProduktuaId($idNuevo);

        if ($detaileaExistente != null) {
            $kantitateaZaharra = $detaileaExistente->getKopurua();
            $kantitateaBerria = $detaileaBerria->getKopurua();
            $detaileaExistente->setKopurua($kantitateaZaharra + $kantitateaBerria);
        } else {
            $this->detaileak[] = $detaileaBerria;
        }
    }

    

    public function getDetaileaByProduktuaId($id) {
        foreach ($this->detaileak as $detailea) {
            if ($detailea->getProduktua()->getId() == $id) {
                return $detailea;
            }
        }
        return null;
    }

    public function detaileaEzabatu($idProducto) {
        foreach ($this->detaileak as $key => $detailea) {
            if ($detailea->getProduktua()->getId() == $idProducto) {
                unset($this->detaileak[$key]);
                $this->detaileak = array_values($this->detaileak);
                return;
            }
        }
    }

    
    public function getGuztira() {
        $totala = 0;
        
        foreach ($this->detaileak as $detailea) {
            
            
            $totala += $detailea->getGuztira();
        }
        return $totala;
    }
}
?>