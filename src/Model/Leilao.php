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

    public function avaliar()
    {
        if(count($this->lances) == 0) {
            throw new \DomainException('Leilão vazio não pode ser avaliado');
        }
    }

    public function recebeLance(Lance $lance)
    {
        if(!empty($this->lances) && $lance->getUsuario() == $this->lances[array_key_last($this->lances)]->getUsuario()) {
            throw new \DomainException('Usuário não pode propor 2 lances consecutivos');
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
            throw new \DomainException('Usuário não pode propor mais de 5 lances por leilão');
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
