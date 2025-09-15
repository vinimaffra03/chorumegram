<?php
class Ponto {
    public $id;
    public $nome;
    public $descricao;
    public $latitude;
    public $longitude;

    public function __construct($id, $nome, $descricao, $lat, $lng) {
        $this->id = $id;
        $this->nome = $nome;
        $this->descricao = $descricao;
        $this->latitude = $lat;
        $this->longitude = $lng;
    }
}
?>