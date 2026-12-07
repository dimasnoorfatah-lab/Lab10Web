<?php
require_once __DIR__ . '/../class/Database.php';
require __DIR__ . "/_layout_top.php";
latihan_head("Latihan 3 - Database");
echo "<h2>Latihan 3 - Class Database</h2>";

try {
    $db = new Database();
    echo '<div class="msg">Koneksi database berhasil.</div>';

    // Uji insert (prepared statement) - tanda kutip & karakter khusus aman
    if (isset($_GET["insert"])) {
        $email = "uji" . time() . "@example.com";
        echo $db->insertUser("O'Brien \"Uji\" <b>", $email)
            ? '<div class="msg">Insert berhasil.</div>' : '<div class="error">Insert gagal.</div>';
    }
    // Uji delete
    if (isset($_GET["hapus"])) {
        $id = filter_var($_GET["hapus"], FILTER_VALIDATE_INT);
        if ($id) {
            echo $db->deleteUser($id)
                ? '<div class="msg">Delete berhasil.</div>' : '<div class="error">Delete gagal.</div>';
        }
    }

    echo '<p><a href="?insert=1">[Uji insert user]</a></p>';
    echo "<table><tr><th>ID</th><th>Nama</th><th>Email</th><th>Aksi</th></tr>";
    foreach ($db->getAllUsers() as $u) {
        echo "<tr><td>" . (int)$u["id"] . "</td><td>" . htmlspecialchars($u["nama"])
           . "</td><td>" . htmlspecialchars($u["email"])
           . '</td><td><a href="?hapus=' . (int)$u["id"] . '">Hapus</a></td></tr>';
    }
    echo "</table>";
    echo "<p><b>Kenapa input tidak boleh digabung langsung ke SQL?</b> Karena input dapat berisi potongan SQL "
       . "(SQL injection), mis. <code>' OR '1'='1</code>. Prepared statement memisahkan perintah SQL dari data, "
       . "sehingga input selalu diperlakukan sebagai nilai, bukan perintah.</p>";
    $db->close();
} catch (RuntimeException $e) {
    echo '<div class="error">' . htmlspecialchars($e->getMessage()) . '</div>';
}
echo "</body></html>";
