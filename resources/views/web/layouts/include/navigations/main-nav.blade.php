<nav class="navbar navbar-light navbar-glass navbar-top navbar-expand-lg" style="display: none;">
    <button class="btn navbar-toggler-humburger-icon navbar-toggler me-1 me-sm-3" type="button"
        data-bs-toggle="collapse" data-bs-target="#navbarStandard" aria-controls="navbarStandard"
        aria-expanded="false" aria-label="Toggle Navigation"><span class="navbar-toggle-icon"><span
                class="toggle-line"></span></span></button>
    <a class="navbar-brand me-1 me-sm-3" href="/">
        <div class="d-flex align-items-center"><img class="me-2"
                src="../../../assets/img/icons/spot-illustrations/falcon.png" alt=""
                width="40" /><span class="font-sans-serif">falcon</span></div>
    </a>
    <div class="collapse navbar-collapse scrollbar" id="navbarStandard">
        <ul class="navbar-nav" data-top-nav-dropdowns="data-top-nav-dropdowns">
            <li class="nav-item"><a class="nav-link " href="{{route('user.dashboard.home')}}">Dashboard</a></li>
             <li class="nav-item"><a class="nav-link " href="{{route('user.dashboard.wishlist')}}">Wishlist</a></li>
           
            {{-- <li class="nav-item dropdown"><a class="nav-link dropdown-toggle" href="#" role="button"
                    data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
                    id="pagess">Pages</a>
                <div class="dropdown-menu dropdown-caret dropdown-menu-card border-0 mt-0" aria-labelledby="pagess">
                    <div class="card navbar-card-pages shadow-none dark__bg-1000">
                        <div class="card-body scrollbar max-h-dropdown"><img class="img-dropdown"
                                src="../../../assets/img/icons/spot-illustrations/authentication-corner.png"
                                width="130" alt="" />
                            <div class="row">
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">Simple Auth</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/simple/login.html">Login</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/simple/logout.html">Logout</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/simple/register.html">Register</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/simple/forgot-password.html">Forgot
                                            password</a><a class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/simple/confirm-mail.html">Confirm
                                            mail</a><a class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/simple/reset-password.html">Reset
                                            password</a><a class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/simple/lock-screen.html">Lock
                                            screen</a>
                                    </div>
                                </div>
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">Card Auth</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/card/login.html">Login</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/card/logout.html">Logout</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/card/register.html">Register</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/card/forgot-password.html">Forgot
                                            password</a><a class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/card/confirm-mail.html">Confirm
                                            mail</a><a class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/card/reset-password.html">Reset
                                            password</a><a class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/card/lock-screen.html">Lock screen</a>
                                    </div>
                                </div>
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">Split Auth</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/split/login.html">Login</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/split/logout.html">Logout</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/split/register.html">Register</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/split/forgot-password.html">Forgot
                                            password</a><a class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/split/confirm-mail.html">Confirm
                                            mail</a><a class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/split/reset-password.html">Reset
                                            password</a><a class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/split/lock-screen.html">Lock
                                            screen</a>
                                    </div>
                                </div>
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">Layouts</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../demo/navbar-vertical.html">Navbar vertical</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../demo/navbar-top.html">Top nav</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../demo/navbar-double-top.html">Double top<span
                                                class="badge rounded-pill ms-2 badge-subtle-success">New</span></a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../demo/combo-nav.html">Combo nav</a>
                                        <p class="nav-link text-700 mb-0 fw-bold">Others</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/starter.html">Starter</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/landing.html">Landing</a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">User</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/user/profile.html">Profile</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/user/settings.html">Settings</a>
                                    </div>
                                </div>
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">Pricing</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/pricing/pricing-default.html">Pricing default</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/pricing/pricing-alt.html">Pricing alt</a>
                                    </div>
                                </div>
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">Errors</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/errors/404.html">404</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/errors/500.html">500</a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">Miscellaneous</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/miscellaneous/associations.html">Associations</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/miscellaneous/invite-people.html">Invite people</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/miscellaneous/privacy-policy.html">Privacy policy</a>
                                    </div>
                                </div>
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">FAQ</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/faq/faq-basic.html">Faq basic</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/faq/faq-alt.html">Faq alt</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/faq/faq-accordion.html">Faq accordion</a>
                                    </div>
                                </div>
                                <div class="col-6 col-xxl-3">
                                    <div class="nav flex-column">
                                        <p class="nav-link text-700 mb-0 fw-bold">Other Auth</p><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../pages/authentication/wizard.html">Wizard</a><a
                                            class="nav-link py-1 link-600 fw-medium"
                                            href="../../../index-2.html#authentication-modal"
                                            data-bs-toggle="modal">Modal</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </li> --}}
           
        </ul>
    </div>
    <ul class="navbar-nav navbar-nav-icons ms-auto flex-row align-items-center">
        <li class="nav-item px-2">
            <div class="theme-control-toggle fa-icon-wait"><input
                    class="form-check-input ms-0 theme-control-toggle-input" id="themeControlToggle"
                    type="checkbox" data-theme-control="theme" value="dark" /><label
                    class="mb-0 theme-control-toggle-label theme-control-toggle-light" for="themeControlToggle"
                    data-bs-toggle="tooltip" data-bs-placement="left" title="Switch to light theme"><span
                        class="fas fa-sun fs-0"></span></label><label
                    class="mb-0 theme-control-toggle-label theme-control-toggle-dark" for="themeControlToggle"
                    data-bs-toggle="tooltip" data-bs-placement="left" title="Switch to dark theme"><span
                        class="fas fa-moon fs-0"></span></label></div>
        </li>

         
         @livewire('cart-heading')

        <li class="nav-item dropdown">
            <a class="nav-link notification-indicator notification-indicator-primary px-0 fa-icon-wait"
                id="navbarDropdownNotification" role="button" data-bs-toggle="dropdown" aria-haspopup="true"
                aria-expanded="false" data-hide-on-body-scroll="data-hide-on-body-scroll"><span
                    class="fas fa-bell" data-fa-transform="shrink-6" style="font-size: 33px;"></span></a>
            <div class="dropdown-menu dropdown-caret dropdown-caret dropdown-menu-end dropdown-menu-card dropdown-menu-notification dropdown-caret-bg"
                aria-labelledby="navbarDropdownNotification">
                <div class="card card-notification shadow-none">
                    <div class="card-header">
                        <div class="row justify-content-between align-items-center">
                            <div class="col-auto">
                                <h6 class="card-header-title mb-0">Notifications</h6>
                            </div>
                            <div class="col-auto ps-0 ps-sm-3"><a class="card-link fw-normal" href="#">Mark
                                    all as read</a></div>
                        </div>
                    </div>
                    <div class="scrollbar-overlay" style="max-height:19rem">
                        <div class="list-group list-group-flush fw-normal fs--1">
                            <div class="list-group-title border-bottom">NEW</div>
                            <div class="list-group-item">
                                <a class="notification notification-flush notification-unread" href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-2xl me-3">
                                            <img class="rounded-circle" src="../../../assets/img/team/1-thumb.png"
                                                alt="" />
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1"><strong>Emma Watson</strong> replied to your comment :
                                            "Hello world 😍"</p>
                                        <span class="notification-time"><span class="me-2" role="img"
                                                aria-label="Emoji">💬</span>Just now</span>
                                    </div>
                                </a>
                            </div>
                            <div class="list-group-item">
                                <a class="notification notification-flush notification-unread" href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-2xl me-3">
                                            <div class="avatar-name rounded-circle"><span>AB</span></div>
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1"><strong>Albert Brooks</strong> reacted to <strong>Mia
                                                Khalifa's</strong> status</p>
                                        <span class="notification-time"><span
                                                class="me-2 fab fa-gratipay text-danger"></span>9hr</span>
                                    </div>
                                </a>
                            </div>
                            <div class="list-group-title border-bottom">EARLIER</div>
                            <div class="list-group-item">
                                <a class="notification notification-flush" href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-2xl me-3">
                                            <img class="rounded-circle"
                                                src="../../../assets/img/icons/weather-sm.jpg" alt="" />
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1">The forecast today shows a low of 20&#8451; in California.
                                            See today's weather.</p>
                                        <span class="notification-time"><span class="me-2" role="img"
                                                aria-label="Emoji">🌤️</span>1d</span>
                                    </div>
                                </a>
                            </div>
                            <div class="list-group-item">
                                <a class="border-bottom-0 notification-unread  notification notification-flush"
                                    href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-xl me-3">
                                            <img class="rounded-circle" src="../../../assets/img/logos/oxford.png"
                                                alt="" />
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1"><strong>University of Oxford</strong> created an event :
                                            "Causal Inference Hilary 2019"</p>
                                        <span class="notification-time"><span class="me-2" role="img"
                                                aria-label="Emoji">✌️</span>1w</span>
                                    </div>
                                </a>
                            </div>
                            <div class="list-group-item">
                                <a class="border-bottom-0 notification notification-flush" href="#!">
                                    <div class="notification-avatar">
                                        <div class="avatar avatar-xl me-3">
                                            <img class="rounded-circle" src="../../../assets/img/team/10.jpg"
                                                alt="" />
                                        </div>
                                    </div>
                                    <div class="notification-body">
                                        <p class="mb-1"><strong>James Cameron</strong> invited to join the group:
                                            United Nations International Children's Fund</p>
                                        <span class="notification-time"><span class="me-2" role="img"
                                                aria-label="Emoji">🙋‍</span>2d</span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-center border-top"><a class="card-link d-block"
                            href="../../social/notifications.html">View all</a></div>
                </div>
            </div>
        </li>

        <li class="nav-item dropdown"><a class="nav-link pe-0 ps-2" id="navbarDropdownUser" role="button"
                data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="avatar avatar-xl">
                    <img class="rounded-circle" src="../../../assets/img/team/3-thumb.png" alt="" />
                </div>
            </a>
            <div class="dropdown-menu dropdown-caret dropdown-caret dropdown-menu-end py-0"
                aria-labelledby="navbarDropdownUser">
                <div class="bg-white dark__bg-1000 rounded-2 py-2">
                    <a class="dropdown-item fw-bold text-warning" href="#!"><span
                            class="fas fa-crown me-1"></span><span>Go Pro</span></a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#!">Set status</a>
                    <a class="dropdown-item" href="../../../pages/user/profile.html">Profile &amp; account</a>
                    <a class="dropdown-item" href="#!">Feedback</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="../../../pages/user/settings.html">Settings</a>
                   @if(Auth::check())
                     <a class="dropdown-item" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        Logout
                    </a>
                   @else
                    <a class="dropdown-item" href="{{ route('login') }}">
                        Login
                    </a>
                   @endif

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </div>
            </div>
        </li>
    </ul>
</nav>
