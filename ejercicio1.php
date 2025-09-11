<?php
// --- Categorías parametrizadas ---
$categorias = [
    "todos" => "Todos",
    "principales" => "Personajes Principales",
    "villanos" => "Villanos",
    "amigos" => "Amigos de Shrek",
    "secundarios" => "Personajes Secundarios"
];

// --- Personajes disponibles ---
$personajes = [
    [
        "nombre" => "Shrek",
        "descripcion" => "Un ogro verde que vive en un pantano, protagonista de la saga.",
        "categoria" => "principales",
        "imagen" => "personajes/shrek.jpg"
    ],
    [
        "nombre" => "Burro",
        "descripcion" => "El mejor amigo de Shrek, parlanchín y divertido.",
        "categoria" => "amigos",
        "imagen" => "personajes/burro.jpg"
    ],
    [
        "nombre" => "Fiona",
        "descripcion" => "La princesa que se enamora de Shrek.",
        "categoria" => "principales",
        "imagen" => "personajes/fiona.jpg"
    ],
    [
        "nombre" => "Hada Madrina",
        "descripcion" => "La villana principal en Shrek 2, madre del Príncipe Encantador.",
        "categoria" => "villanos",
        "imagen" => "personajes/hada_madrina.jpg"
    ],
    [
        "nombre" => "Gato con Botas",
        "descripcion" => "Un hábil espadachín con botas, amigo de Shrek.",
        "categoria" => "amigos",
        "imagen" => "personajes/gato.jpg"
    ]
];

// --- Filtrado por categoría ---
$categoriaSeleccionada = $_GET['categoria'] ?? 'todos';

$personajesFiltrados = array_filter($personajes, function($p) use ($categoriaSeleccionada) {
    if ($categoriaSeleccionada === 'todos') return true;
    return $p['categoria'] === $categoriaSeleccionada;
});
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Personajes de Shrek</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f2f2;
            margin: 0;
            padding: 0;
        }
        header {
            background: #6aa84f;
            padding: 15px;
            text-align: center;
            color: white;
        }
        nav {
            background: #38761d;
            display: flex;
            justify-content: center;
            padding: 10px;
        }
        nav a {
            margin: 0 15px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .contenedor {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            margin: 20px;
        }
        .card {
            background: white;
            border: 1px solid #ccc;
            border-radius: 10px;
            width: 220px;
            margin: 10px;
            padding: 15px;
            text-align: center;
            box-shadow: 2px 2px 6px rgba(0,0,0,0.2);
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px;
        }
        .card h3 {
            margin: 10px 0 5px;
        }
        .card p {
            font-size: 14px;
            color: #444;
        }
    </style>
</head>
<body>
    <header>
        <h1>Personajes de Shrek</h1>
    </header>
    <nav>
        <?php foreach($categorias as $key => $cat): ?>
            <a href="?categoria=<?= $key ?>"><?= $cat ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="contenedor">
        <?php foreach($personajesFiltrados as $p): ?>
            <div class="card">
                <img src="<?= $p['imagen'] ?>" alt="<?= $p['nombre'] ?>">
                <h3><?= $p['nombre'] ?></h3>
                <p><?= $p['descripcion'] ?></p>
                <small><b>Categoría:</b> <?= ucfirst($p['categoria']) ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
