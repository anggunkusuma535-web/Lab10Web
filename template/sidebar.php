
<nav>
    <h3>Menu Navigasi</h3>

    <ul>
        <?php if (Auth::check()): ?>

            <li>
                <a href="/Lab10Web/dashboard/index">
                    Dashboard
                </a>
            </li>

            <li>
                <a href="/Lab10Web/user/index">
                    Data User
                </a>
            </li>

            <li>
                <a href="/Lab10Web/user/tambah">
                    Tambah User
                </a>
            </li>

            <li>
                <a href="/Lab10Web/kategori/index">
                    Data Kategori
                </a>
            </li>

            <li>
                <a href="/Lab10Web/kategori/tambah">
                    Tambah Kategori
                </a>
            </li>

            <li>
                <a href="/Lab10Web/auth/logout">
                    Logout
                </a>
            </li>

        <?php else: ?>

            <li>
                <a href="/Lab10Web/auth/login">
                    Login
                </a>
            </li>

            <li>
                <a href="/Lab10Web/auth/register">
                    Registrasi
                </a>
            </li>

        <?php endif; ?>
    </ul>
</nav>
