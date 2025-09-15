<?php
require_once "Database.php";
require_once "Ponto.php";

class PontoDAO {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getConnection();
    }

    public function inserir(Ponto $ponto) {
        $sql = "INSERT INTO pontos (nome, descricao, latitude, longitude) VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$ponto->nome, $ponto->descricao, $ponto->latitude, $ponto->longitude]);
    }

    public function todos() {
        $stmt = $this->pdo->query("SELECT * FROM pontos");
        $pontos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $pontos[] = new Ponto($row['id'], $row['nome'], $row['descricao'], $row['latitude'], $row['longitude']);
        }
        return $pontos;
    }

    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM pontos WHERE id=?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return new Ponto($row['id'], $row['nome'], $row['descricao'], $row['latitude'], $row['longitude']);
    }
}
?>