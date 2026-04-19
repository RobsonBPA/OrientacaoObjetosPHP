<?php
    require_once 'Usuario.php';

    class Gerente extends Usuario {
        // Atributo
        protected $setor;

        // Construtor
        public function __construct() {}

        // Getter e Setters
        public function setSetor($setor) {$this->setor = $setor;}
        public function getSetor() {return $this->setor;}

        // Método
        public function gerenciarSistema() {
            echo 'Gerando relatório do setor ' . $this->setor . '...';
        }
    }
?>