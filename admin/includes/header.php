
<header class="border-b bg-white admin__navigation-container user-select-none">
    <div class="admin__navigation-content">
        <div class="d-flex align-items-center gap-3">
            <i class="fas fa-bars"></i>
            <h2 class="text-2xl font-bold">Admin Dashboard</h2>
        </div>

        <div class="d-flex align-items-center gap-3">
            <button class="rounded-full p-2 admin__notifications">
                <i class="fas fa-bell"></i>
            </button>

            <div class="dropdown">
                <button class="btn btn-danger d-flex align-items-center gap-2 admin__user-toggle"
                    data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-circle-user"></i>
                    <span><?php echo $_SESSION["user"] ?? "" ?></span>
                </button>
                <ul class="dropdown-menu">
                    <li>
                        <h6 class="dropdown-header">Hello, </h6>
                    </li>
                    <li>
                        <a href="#" class="d-flex align-items-center gap-2 dropdown-item">
                            <i class="fas fa-user"></i> Profile
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a href="/" class="d-flex align-items-center gap-2 dropdown-item">
                            <i class="fas fa-right-from-bracket"></i> Log Out
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>