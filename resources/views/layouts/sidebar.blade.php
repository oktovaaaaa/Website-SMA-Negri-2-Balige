    <div class="sidebar">
        <div class="image-container text-center">
            <img src="{{ asset('assets/img/smandu.png') }}" alt="Smandu Logo"
                style="width: 50px; height: auto; margin: 10px;">
            <img src="{{ asset('assets/img/yasop.png') }}" alt="Yasop Logo"
                style="width: 50px; height: auto; margin: 10px;">
            <img src="{{ asset('assets/img/kemendikbud.png') }}" alt="Kemendikbud Logo"
                style="width: 50px; height: auto; margin: 10px;">
        </div>

        <nav id="navmenu" class="navmenu">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/profile.index') }}">
                        <i class="fas fa-user"></i> Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/berita.index') }}">
                        <i class="fas fa-newspaper"></i> Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/pengumuman.index') }}">
                        <i class="fas fa-bullhorn"></i> Pengumuman
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/galery.index') }}">
                        <i class="fas fa-images"></i> Galery
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/contact.index') }}">
                        <i class="fas fa-envelope"></i> Contact
                    </a>
                </li>
                <li class="nav-item">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-link btn btn-link"
                            style="display: inline; padding: 0; border: none; background: none;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>
