<?php
function latihan_head($judul) {
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">'
       . '<meta name="viewport" content="width=device-width, initial-scale=1">'
       . '<title>' . htmlspecialchars($judul) . '</title>'
       . '<link rel="stylesheet" href="../assets/style.css"></head><body class="latihan">'
       . '<p><a href="index.php">&laquo; Menu latihan</a></p>';
}
