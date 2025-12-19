 <nav class="bottom-nav d-lg-none">
        <div class="container">
            <ul class="nav justify-content-between w-100">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                        <i class="fas fa-home"></i>
                        <span class="d-block">Home</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('send') ? 'active' : '' }}" href="{{ route('send') }}">
                        <i class="fas fa-paper-plane"></i>
                        <span class="d-block">Send</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link deposit-btn {{ request()->routeIs('deposit') ? 'active' : '' }}" href="{{ route('deposit') }}">
                        <i class="fas fa-plus"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('history') ? 'active' : '' }}" href="{{ route('history') }}">
                        <i class="fas fa-history"></i>
                        <span class="d-block">History</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('me') ? 'active' : '' }}" href="{{ route('me') }}">
                        <i class="fas fa-user"></i>
                        <span class="d-block">Account</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
