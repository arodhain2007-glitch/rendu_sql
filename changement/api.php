<?php
// clé API TMDB
$apiKey = '1dc4e2156a5eae85aefd5d0278006710'; 

// URL pour les films populaires
$url = "https://api.themoviedb.org/3/movie/popular?api_key=$apiKey&language=fr-FR&page=1";

$response = file_get_contents($url);
//message d'erreur
if($response === FALSE){
    http_response_code(500);
    echo json_encode(['erreur'=>'Erreur lors de la récupération des films']);
    exit;
}

header('Content-Type: application/json');
echo $response;
?>