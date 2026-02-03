<?php
namespace com\leartik\ense\produktuak;

class Produktua
{
    private $id;
    private $nombre;
    private $marca;
    private $modelo;
    private $kategoria;
    private $kategoria_id; 
    private $anio;
    private $informacion;
    private $precio;
    private $descuento;
    private $novedad;

    public function __construct()
    {
    }

    public function setId($id)
    {
        $this->id = $id;
    }
    public function getId()
    {
        return $this->id;
    }


    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
    public function getNombre()
    {
        return $this->nombre;
    }


    public function setMarca($marca)
    {
        $this->marca = $marca;
    }
    public function getMarca()
    {
        return $this->marca;
    }


    public function setModelo($modelo)
    {
        $this->modelo = $modelo;
    }
    public function getModelo()
    {
        return $this->modelo;
    }


    public function setKategoria($kategoria)
    {
        $this->kategoria = $kategoria;
    }
    public function getKategoria()
    {
        return $this->kategoria;
    }
    
    
    public function setKategoriaId($kategoria_id)
    {
        $this->kategoria_id = $kategoria_id;
    }
    public function getKategoriaId()
    {
        return $this->kategoria_id;
    }

    public function setAnio($anio)
    {
        $this->anio = $anio;
    }
    public function getAnio()
    {
        return $this->anio;
    }


    public function setInformacion($informacion)
    {
        $this->informacion = $informacion;
    }
    public function getInformacion()
    {
        return $this->informacion;
    }


    public function setPrecio($precio)
    {
        $this->precio = $precio;
    }
    public function getPrecio()
    {
        return $this->precio;
    }


    public function setDescuento($descuento)
    {
        $this->descuento = $descuento;
    }
    public function getDescuento()
    {
        return $this->descuento;
    }
    

    public function setNovedad($novedad)
    {
        $this->novedad = $novedad;
    }
    public function getNovedad()
    {
        return $this->novedad;
    }
}
?>