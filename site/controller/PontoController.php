<?php
require_once "model/Ponto.php";
require_once "model/PontoDAO.php";

class PontoController {

    private $dao;

    public function __construct() {
        $this->dao = new PontoDAO();
    }

    public function home() {
        include "view/home.php";
    }

    public function form() {
        include "view/form.php";
    }

    public function salvar() {
        $ponto = new Ponto(
            null,
            $_POST['nome'],
            $_POST['descricao'],
            $_POST['latitude'],
            $_POST['longitude']
        );
        $this->dao->inserir($ponto);
        header("Location: index.php?action=listar");
    }

    public function listar() {
        $pontos = $this->dao->todos();
        include "view/lista.php";
    }

    public function mapa($id) {
        $ponto = $this->dao->buscarPorId($id);
        include "view/mapa.php";
    }
}
?>