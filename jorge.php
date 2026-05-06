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

            echo "Voce ganhou... ";

            $pkmn -> experiencia += $pkmn -> AumentarExperiencia($pkmn,$inimigo);

            

         } else { //Perdeu

            echo $pkmn -> nome . " desmaiou... voce perdeu. ";

            $pkmn -> experiencia += ($pkmn -> AumentarExperiencia($pkmn,$inimigo))/2;

         }

         // Informa o usuario quanto de exprenica ganhou.

        echo $pkmn -> nome . " ganhou " . $pkmn -> AumentarExperiencia($pkmn,$inimigo) . " de experiência. ";

        if($pkmn -> AumentarNivel($pkmn)){ // Informa o usuario se seu pokemon aumentou de nivel

            echo $pkmn -> nome ." Aumentou de nivel... nivel atual: ". $pkmn -> nivel . ".\n";

        } else {

            echo "\n";

        }

        $pkmn -> AumentarNivel($pkmn);

    }

    function AumentarNivel($pkmn){

        if($pkmn -> experiencia == 100){

        $pkmn -> experiencia = 0;
        $pkmn -> nivel ++;

        $pkmn -> AumentarVida($pkmn);
        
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

        if( $diferencaDeNivel <= 0){

            $diferencaDeNivel = 1 ;

        }

        $experiencia = 10 * $diferencaDeNivel;

        return $experiencia;

    }
    function MostraAtributos($pkmn){

        echo "\n";

        echo $pkmn -> nome . " | Tipo: " . $pkmn -> tipo . " | Nivel: " . $pkmn -> nivel . " | Exp " . $pkmn -> experiencia . "\n\n";

        echo "Atributos\n\n";

        echo "Pontos de vida:". $pkmn -> pontosDeVida;

        echo "\nAtaque:". $pkmn -> ataque;

        echo "\nDefesa:". $pkmn -> defesa;

        echo "\nVelocidade:". $pkmn -> velocidade . "\n\n";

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

$pokemon1 -> MostraAtributos($pokemon1);

$pokemon2 -> Batalhar($pokemon2,$pokemon1);

$pokemon2 -> MostraAtributos($pokemon2);

