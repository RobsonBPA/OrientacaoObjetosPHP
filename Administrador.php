<?php
    require_once 'Usuario.php';

    class Administrador extends Usuario {
        // Atributo
        protected $nivel_acesso;

        // Construtor
        public function __construct() {}

        // Getter e Setters
        public function setNivelAcesso($nivel_acesso) {$this->nivel_acesso = $nivel_acesso;}
        public function getNivelAcesso() {return $this->nivel_acesso;}

        // Método
        public function gerenciarSistema() {
            echo 'Gerenciando o sistema...';
        }
    }
?>