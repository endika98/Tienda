<?php
namespace com\leartik\ense\mensajes;


if (!class_exists('com\leartik\ense\mensajes\Komentarioa')) {

    class Komentarioa {
        private $id;
        private $id_produktua;
        private $izena;
        private $apellidos; 
        private $telefono; 
        private $email; 
        private $komentarioaren_testua; 
        private $urtea;
        private $erantzunda;
        private $fecha_envio; 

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

        public function setId_produktua($id_produktua)
        {
            $this->id_produktua = $id_produktua;
        }
        public function getId_produktua()
        {
            return $this->id_produktua;
        }
        
        public function setIzena($izena)
        {
            $this->izena = $izena;
        }
        public function getIzena()
        {
            return $this->izena;
        }

        public function setApellidos($apellidos)
        {
            $this->apellidos = $apellidos;
        }
        public function getApellidos()
        {
            return $this->apellidos;
        }
        
        public function getAbizenak()
        {
            return $this->apellidos;
        }
        public function setAbizenak($abizenak)
        {
            $this->apellidos = $abizenak;
        }
        
        public function setTelefono($telefono)
        {
            $this->telefono = $telefono;
        }
        public function getTelefono()
        {
            return $this->telefono;
        }
        
        public function getTelefonoa()
        {
            return $this->telefono;
        }
        public function setTelefonoa($telefonoa)
        {
            $this->telefono = $telefonoa;
        }
        
        public function setEmail($email)
        {
            $this->email = $email;
        }
        public function getEmail()
        {
            return $this->email;
        }

        public function setKomentarioaren_testua($komentarioaren_testua)
        {
            $this->komentarioaren_testua = $komentarioaren_testua;
        }
        public function getKomentarioaren_testua()
        {
            return $this->komentarioaren_testua;
        }

        public function setErantzunda($erantzunda)
        {
            $this->erantzunda = $erantzunda;
        }
        public function getErantzunda()
        {
            return $this->erantzunda;
        }

        public function setUrtea($urtea)
        {
            $this->urtea = $urtea;
        }
        public function getUrtea()
        {
            return $this->urtea;
        }


        public function setFechaEnvio($fecha_envio) 
        {
            $this->fecha_envio = $fecha_envio;
        }

        public function getFechaEnvio() 
        {
            return $this->fecha_envio;
        }

        public function getFechaFormateada() 
        {
            if ($this->fecha_envio) {
                
                return date('d/m/y H:i', strtotime($this->fecha_envio));
            }
            return "-";
        }
    }
}
?>