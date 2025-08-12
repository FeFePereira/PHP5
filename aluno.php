<?php
class Aluno {
    public $nome;
    public $nascimento;
    public $curso; 
    public $matricula; 

    public function idade() {
        $dataNasc = new DateTime($this->nascimento);
        $hoje = new DateTime();
        $diferenca = $hoje->diff($dataNasc);
        return $diferenca->y;
    }
}
?>