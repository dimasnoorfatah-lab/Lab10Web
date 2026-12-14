<aside class="sidebar">
    <div class="side-title">Navigasi</div>
    <nav>
        <?php if (Auth::check()): ?>
            <a href="<?= h(url('dashboard/index')) ?>">Dashboard</a>
            <a href="<?= h(url('artikel/index')) ?>">Daftar Artikel</a>
            <a href="<?= h(url('artikel/tambah')) ?>">Tambah Artikel</a>
            <a href="<?= h(url('artikel/api-demo')) ?>">Demo API (Fetch)</a>
            <a href="<?= h(url('auth/logout')) ?>">Logout</a>
        <?php else: ?>
            <a href="<?= h(url('auth/login')) ?>">Login</a>
            <a href="<?= h(url('auth/register')) ?>">Registrasi</a>
            <a href="<?= h(url('artikel/api-demo')) ?>">Demo API (Fetch)</a>
        <?php endif; ?>
    </nav>
</aside>
<div class="content">
