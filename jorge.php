<?php

class Pokemon{

    public $nome;
    public $tipo;
    public $experiencia;
    public $nivel;
    public $pontosDeVida;

    public $ataque;
    public $defesa;
    public $velocidade;

    function __construct($nome,$tipo,$experiencia,$nivel,$pontosDeVida,$ataque,$defesa,$velocidade)
    {
    $this -> nome = $nome;
    $this -> tipo = $tipo;
    $this -> experiencia = $experiencia;
    $this -> nivel = $nivel;
    $this -> pontosDeVida = $pontosDeVida;

    $this -> ataque = $ataque;
    $this -> defesa = $defesa;
    $this -> velocidade = $velocidade;
    }

    function Batalhar($pkmn,$inimigo){

        $n = random_int(0,1);

        if($n == 1){//Venceu

            echo "Voce ganhou...". $pkmn -> nome ." ganhou ". $pkmn -> AumentarExperiencia($pkmn,$inimigo). " de experiênica.\n";

            $pkmn -> experiencia += $pkmn -> AumentarExperiencia($pkmn,$inimigo);

            $pkmn -> AumentarNivel($pkmn);

         } else {

            echo $pkmn -> nome . " desmaiou... voce perdeu.\n";

            $pkmn -> experiencia += ($pkmn -> AumentarExperiencia($pkmn,$inimigo))/2;

            $pkmn -> AumentarNivel($pkmn);

            $pkmn -> AumentarVida($pkmn);

         }
        
    }

    function AumentarNivel($pkmn){

        if($pkmn -> experiencia == 100){

        $pkmn -> experiencia = 0;
        $pkmn -> nivel ++;

        return true;

        }else{

            return false;

        }

    }

    function AumentarVida($pkmn){

        $pkmn -> pontosDeVida += $pkmn -> nivel * 10;

    }

    function AumentarExperiencia($pkmn,$inimigo){

        $diferencaDeNivel = $inimigo -> nivel - $pkmn -> nivel ;

        if( $diferencaDeNivel == 0){

            $diferencaDeNivel = 1 ;

        }

        $experiencia = 10 * $diferencaDeNivel;

        return $experiencia;

    }

}

$pokemon1 = new Pokemon(
"Jorge",
"Performatico",
80,
1,
100,
5,
4,
8
);



$pokemon2 = new Pokemon(
"Matheus",
"Niche",
0,
3,
100,
8,
7,
4
);

$pokemon1 -> Batalhar($pokemon1,$pokemon2);

print_r($pokemon1);