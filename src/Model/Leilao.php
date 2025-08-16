<?php

namespace Alura\Leilao\Model;

class Leilao
{
    /** @var Lance[] */
    private $lances;
    /** @var string */
    private $descricao;

    public function __construct(string $descricao)
    {
        $this->descricao = $descricao;
        $this->lances = [];
    }

    public function recebeLance(Lance $lance)
    {
        if(!empty($this->lances) && $lance->getUsuario() == $this->lances[array_key_last($this->lances)]->getUsuario()) {
            return;
        }


        $usuario = $lance->getUsuario();
        $totalLancesUsuario = array_reduce(
            $this->lances, 
            function(int $totalAcumulado, Lance $lanceAtual) use ($usuario){
                if($lanceAtual->getUsuario() == $usuario) {
                    $totalAcumulado++;
                }

                return $totalAcumulado;
            }, 
            0
        );

        if($totalLancesUsuario >= 5) {
            return;
        }

        $this->lances[] = $lance;
    }

    /**
     * @return Lance[]
     */
    public function getLances(): array
    {
        return $this->lances;
    }
}
