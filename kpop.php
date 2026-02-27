<?php

// ARTISTA A BUSCAR (CAMBIA AQUÍ)

$artistName = $_GET["artist"] ?? "ASTRO";

// BUSCAR ARTISTA

$searchUrl = "https://musicbrainz.org/ws/2/artist?query=" .
    urlencode('artist:"' . $artistName . '"') .
    "&fmt=json";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $searchUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERAGENT => "MiApp/1.0 (correo@ejemplo.com)"
]);
$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (empty($data["artists"])) {
    die("Artista no encontrado");
}

$artist = $data["artists"][0];
$artistMbid = $artist["id"];
$artistRealName = $artist["name"];

// OBTENER ÁLBUMES

$albumsUrl = "https://musicbrainz.org/ws/2/release-group?artist={$artistMbid}&type=album&fmt=json";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $albumsUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_USERAGENT => "MiApp/1.0 (correo@ejemplo.com)"
]);
$responseAlbums = curl_exec($ch);
curl_close($ch);

$albumsData = json_decode($responseAlbums, true);


// MOSTRAR RESULTADOS

?>
<form method="GET">
    <input type="text" name="artist" placeholder="Buscar artista..." required>
    <button type="submit">Buscar</button>
</form>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?php echo $artistRealName; ?></title>
    <style>
        img { width: 200px; margin: 10px 0; }
    </style>
</head>
<body>

<h1><?php echo $artistRealName; ?></h1>

<h2>Álbumes</h2>

<?php
if (!empty($albumsData["release-groups"])) {
    foreach ($albumsData["release-groups"] as $album) {
        $title = htmlspecialchars($album["title"]);
        $releaseGroupMbid = $album["id"];

        // URL de la portada
        $coverUrl = "https://coverartarchive.org/release-group/{$releaseGroupMbid}/front";

        echo "<div>";
        echo "<h3>{$title}</h3>";
        echo "<img src='{$coverUrl}' onerror=\"this.src='https://via.placeholder.com/200x200?text=Sin+Portada'\">";
        echo "</div>";
    }
} else {
    echo "No se encontraron álbumes.";
}
?>

</body>
</html>
