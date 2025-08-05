<div id="navWrapper" class="nav-container">
    <header class="custom-heade">
        <div class="header-row d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="logo-container">
                <img src="{{ asset('assets/img/logo.svg') }}" alt="Logo">
            </a>

            <!-- Mobile Toggle Button -->
            <button class="mobile-toggle d-md-none" onclick="toggleDrawer()">☰</button>

            <!-- Desktop Navigation -->
            <nav class="nav-links d-none d-md-flex gap-3">
                <a href="{{ url('/') }}">Home</a>
                @foreach (getPageNames() as $pageName)
                    <a href="{{ url('downloader/' . $pageName) }}">{{ ucfirst($pageName) }}</a>
                @endforeach
            </nav>
        </div>

        <!-- Mobile Drawer Menu -->
        <div class="nav-drawer" id="navDrawer">
            <a href="{{ url('/') }}">Home</a>
            @foreach (getPageNames() as $pageName)
                <a href="{{ url('downloader/' . $pageName) }}">{{ ucfirst($pageName) . " Videos" }}</a>
            @endforeach
        </div>
    </header>
</div>
