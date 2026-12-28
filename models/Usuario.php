<?php

class Usuario{
    private $id, $nome, $email, $senha;
    private PDO $conn;

    public function __construct(PDO $conn)
    {
        $this->conn = $conn;
    }

    public function cadastrar($nome, $email, $senha){
        try {
            $query = "INSERT INTO usuarios (nome, email, senha_hash) VALUES (?, ?, ?)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$nome, $email, $senha]);
        } catch (PDOException $e) {
            error_log($e->getMessage());
            echo ("Erro ao cadastrar");
        }
        
    }

    public function editar($id, $nome, $email){
        try {
            $query = "UPDATE usuarios SET nome = ?, email = ? WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$nome, $email, $id]);
        } catch (PDOException $e){
            error_log($e->getMessage());
            echo ("Erro ao editar informações");
        }
    }

    public function deletar($id){
        try {
            $query = "DELETE FROM usuarios WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
        } catch (PDOException $e){
            error_log($e->getMessage());
            echo ("Erro ao editar informações");
        }
    }

    public function listar(){
        try{
            $query = "SELECT nome, email FROM usuarios";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e){
            error_log($e->getMessage());
            echo ("Erro ao pegar informações");
        }
    }

    public function buscarPorId($id){
        try{
            $query = "SELECT nome, email FROM usuarios WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$id]);
            
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e){
            error_log($e->getMessage());
        }

    }

    public function buscarParaLogin($email){
        try {
            $query = "SELECT * FROM usuarios WHERE email = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$email]);

            return $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e){
                error_log($e->getMessage());
            }
    }
}