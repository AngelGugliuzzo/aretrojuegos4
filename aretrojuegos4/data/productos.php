<?php
function catalogo_completo()
{
    return [
        [
            "id" => 1,
            "consola" => "arcade",
            "categoria" => "accion",
            "titulo" => "contra",
            "publicacion" => "Febrero, 1987",
            "bajada" => "Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!",
            "portada" => "accion/contra.jpg",
            
        ],
        [
            "id" => 2,
            "consola" => "cz-spectrum",
            "categoria" => "accion",
            "titulo" => "metalslug",
            "publicacion" => "Febrero, 1987",
            "bajada" => "Gráficos estilo dibujo animado, disparos rápidos y acción sin parar. Muy divertido en modo de 2 jugadores",
             "portada"=>"accion/Metal.jpg",
            
        ],
        [
            "id" => 3,
            "consola" => "PC",
            "categoria" => "accion",
            "titulo" => "Doom",
            "publicacion" => "Marzo, 1993",
            "bajada" => "Revolucionó los juegos de disparos en primera persona. Enfrentás demonios en Marte con una escopeta.",
            "portada" => "accion/doom.jpg",
        ],
        [
            "id" => 4,
            "consola" => "c64",
            "categoria" => "accion",
            "titulo" => "ninja",
            "publicacion" => "Febrero, 1987",
            "bajada" => "Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!",
            "portada" => "accion/ninja.jpg",
        ],
        [
            "id" => 5,
            "consola" => "c64",
           "categoria" => "accion",
            "titulo" => "Castlevania ",
            "publicacion" => "Febrero, 1986",
            "bajada" => "Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!",
            "portada" => "accion/Castlevania.jpg",
        ],   //-------------------------------------------------------------------------
          [
            "id" => 6,
             "consola" => "c64",
            "categoria" => "pelea",
            "titulo" => "Street fighter II",
            "publicacion" => " 1987",
            "bajada" => "El clásico de lucha 1 vs 1. Ryu, Ken, Chun-Li y compañía. Combos, poderes y mucha competencia",
            "portada" => "pelea/streetfighter21991.jpg",
        ],
        [
            "id" => 7,
             "consola" => "c64",
           "categoria" => "pelea",
            "titulo" => "Mortal Kombat",
            "publicacion" => "1992",
            "bajada" => "Violento y famoso por sus Fatalities. Scorpion, Sub-Zero y Raiden peleando a muerte",
            "portada" => "pelea/mortalkombat1992.png",
        ],
        [
            "id" => 8,
             "consola" => "c64",
            "categoria" => "pelea",
            "titulo" => "Double Dragon ",
            "publicacion" => "1987",
            "bajada" => "Dos hermanos peleando contra pandillas para rescatar a una chica. Ideal en cooperativo!",
            "portada" => "pelea/double dragon.jpeg",
        ],
        [
            "id" => 9,
             "consola" => "c64",
            "categoria" => "pelea",
            "titulo" => "Final Fight",
            "publicacion" => "1989",
            "bajada" => "Elegís entre Cody, Guy o Haggar para limpiar las calles a puro puñetazo",
            "portada" => "pelea/FinalFight1989.png",
        ],
        [
            "id" => 10,
             
             "consola" => "c64",
            "categoria" => "pelea",
            "titulo" => "Streets of Rage",
            "publicacion" => "1991",
            "bajada" => "Otro beat ‘em up legendario. Mapa urbano, música increíble y peleas con armas y combos",
            "portada" => "pelea/streetsofrage1991.png",
        ],
        [
            "id" => 11,
             "consola" => "c64",
            "categoria" => "aventura",
            "titulo" => "contra",
            "publicacion" => "Febrero, 1987",
            "bajada" => "Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!",
            "portada" => "aventura/don.jpg",
        ],
        [
            "id" => 12,
             "consola" => "c64",
            "categoria" => "aventura",
            "titulo" => "gost and goblins",
            "publicacion" => "Febrero, 1987",
            "bajada" => "Jugás como un caballero (Sir Arthur) que pelea contra demonios y fantasmas para rescatar a una princesa. ¡Muy difícil puna aspiradora para atrapar fantasmas. Divertido y con mucha atmósfera espeluznante.",
            "portada" => "aventura/gost.png",
        ],
        [
            "id" => 13,
             "consola" => "c64",
            "categoria" => "aventura",
            "titulo" => "Haunted House",
            "publicacion" => "Febrero, 1989",
            "bajada" => "Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!",
            "portada" => "aventura/hauntedHouse.jpg",
        ],
        [
            "id" => 14,
             "consola" => "c64",
            "categoria" => "aventura",
            "titulo" => "pacman",
            "publicacion" => "diciembre, 1980",
            "bajada" => "Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!",
            "portada" => "aventura/pacman.jpg",
        ],
        [
            "id" => 15,
             "consola" => "c64",
            "categoria" => "aventura",
            "titulo" => "luigi",
            "publicacion" => "Febrero, 1987",
            "bajada" => "Juego de disparos en scroll lateral. Cooperativo, difícil y lleno de enemigos y explosiones. ¡Uno de los más intensos!",
            "portada" => "aventura/luigi.jpg",
        ],
       
    ];
};

function x_clase_juego(string $categoria)
{
    $resultado = [];
    $catalogo = catalogo_completo();

    foreach ($catalogo as $p) {
        if ($p["categoria"] == $categoria) {
            /// agregar elementos al array
            $resultado[] = $p;
        }
    }

    return $resultado;
}


/* devuelve los datos de un comic en particular  */

function juegos_x_id(int $idProducto)
{
    $catalogo = catalogo_completo();

    foreach ($catalogo as $p) {
        if ($p['id'] == $idProducto) {
            return $p;
        }
    }

    return null;
}

/* Funcion para traer todos los productos */

function catalogo_todos_juegos()
{
    $resultado = [];
    $catalogo = catalogo_completo();

    foreach ($catalogo as $p) {
         $resultado[] = $p;
    
    }
    
    return $resultado;
}
