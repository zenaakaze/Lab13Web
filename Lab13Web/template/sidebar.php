<nav>
<?php if (Auth::check()): ?>
    <a href="/Lab10Web/dashboard/index">Dashboard</a>
    <a href="/Lab10Web/profil/index">Profil</a>
    <a href="/Lab10Web/artikel/index">Daftar Artikel</a>
    <a href="/Lab10Web/artikel/tambah">Tambah Artikel</a>
    <a href="/Lab10Web/artikel/api-demo">Demo API</a>
    <?php if ((Auth::user()["role"] ?? "") === "admin"): ?>
        <a href="/Lab10Web/admin/kelola">Kelola</a>
    <?php endif; ?>
    <a href="/Lab10Web/auth/logout">Logout</a>
<?php else: ?>
    <a href="/Lab10Web/artikel/index">Daftar Artikel</a>
    <a href="/Lab10Web/artikel/api-demo">Demo API</a>
    <a href="/Lab10Web/auth/login">Login</a>
    <a href="/Lab10Web/auth/register">Registrasi</a>
<?php endif; ?>
</nav>
