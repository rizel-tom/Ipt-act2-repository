<?php
header('Content-Type: application/json');

$jsonData = file_get_contents('movies.json');
$movies = json_decode($jsonData, true);

// Filter by genre (case-insensitive array match)
if (isset($_GET['genre']) && $_GET['genre'] !== '') {
    $genre = strtolower($_GET['genre']);
    $movies = array_filter($movies, function ($movie) use ($genre) {
        $movieGenres = array_map('strtolower', $movie['genres']);
        return in_array($genre, $movieGenres);
    });
}

// Filter by theater availability (boolean match)
if (isset($_GET['in_theaters']) && $_GET['in_theaters'] !== '') {
    $inTheaters = filter_var($_GET['in_theaters'], FILTER_VALIDATE_BOOLEAN);
    $movies = array_filter($movies, function ($movie) use ($inTheaters) {
        return $movie['in_theaters'] === $inTheaters;
    });
}

echo json_encode(array_values($movies), JSON_PRETTY_PRINT);
?>
