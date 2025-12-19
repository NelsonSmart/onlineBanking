<div class="sidebar d-none d-lg-block" style="width: 250px;">
        <div class="p-4">
            <h5 class="text-muted mb-4">MENU</h5>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('deposit') ? 'active' : '' }}" href="{{ route('deposit') }}"><i class="fas fa-money-bill-wave"></i> Deposit</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('send') ? 'active' : '' }}" href="{{ route('send') }}"><i class="fas fa-paper-plane"></i> Send</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('history') ? 'active' : '' }}" href="{{ route('history') }}"><i class="fas fa-exchange-alt"></i> Transactions</a>
                </li>
            </ul>

            <h5 class="text-muted mt-5 mb-4">ACCOUNT</h5>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('card') ? 'active' : '' }}" href="{{ route('card') }}"><i class="fas fa-credit-card"></i> My Cards</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="fas fa-headset"></i> Support</a>
                </li>
            </ul>

            <div class="mt-5">
                <a href="{{ route('logout') }}"
                                       onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();" class="btn btn-outline-danger w-100"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
                                  <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                        @csrf
                                    </form>
            </div>
        </div>
    </div>
