<?php
    class Usuario {
        // Atributos
        protected $id_user;
        protected $nome_user;
        protected $email;
        protected $senha;

        // Construtor
        public function __construct() {}

        // Getter e Setters
        public function setIdUser($id_user) {$this->id_user = $id_user;}
        public function getIdUser() {return $this->id_user;}

        public function setNomeUser($nome_user) {$this->nome_user = $nome_user;}
        public function getNomeUser() {return $this->nome_user;}

        public function setEmail($email) {$this->email = $email;}
        public function getEmail() {return $this->email;}

        public function setSenha($senha) {$this->senha = $senha;}
        public function getSenha() {return $this->senha;}

        // Métodos
        public function login($email, $senha) {
            if ($this->email == $email && $this->senha == $senha) {
                echo 'Login realizado com sucesso!';
            } else {
                echo 'Email ou senha incorretos.';
            }
        }

        public function logout() {
            echo 'Logout realizado com sucesso!';
        }
    }
?>