<?php

namespace com\leartik\ense\kategoriak;

class Kategoria
{
    private $id;
    private $izena;

    private $kategoria;

    public function __construct() {}


    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }


    public function setIzena($izena)
    {
        $this->izena = $izena;
    }
    public function getIzena()
    {
        return $this->izena;
    }
}
