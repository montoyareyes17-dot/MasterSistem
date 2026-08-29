<header
    class="header-area bg-white mb-4 rounded-bottom-15"
    id="header-area"
>
    <div class="row align-items-center">
        <div class="col-lg-4 col-sm-6">
            <div class="left-header-content">
                <ul
                    class="d-flex align-items-center ps-0 mb-0 list-unstyled justify-content-center justify-content-sm-start"
                >
                    <li>
                        <button
                            class="header-burger-menu bg-transparent p-0 border-0"
                            id="header-burger-menu"
                        >
                            <span
                                class="material-symbols-outlined"
                                >menu</span
                            >
                        </button>
                    </li>
                    <li>
                        <form
                            class="src-form position-relative"
                        >
                            <input
                                type="text"
                                class="form-control"
                                placeholder="Search here....."
                            />
                            <button
                                type="submit"
                                class="src-btn position-absolute top-50 end-0 translate-middle-y bg-transparent p-0 border-0"
                            >
                                <span
                                    class="material-symbols-outlined"
                                    >search</span
                                >
                            </button>
                        </form>
                    </li>
                    <li>
                        <div
                            class="dropdown notifications apps"
                        >
                            <button
                                class="btn btn-secondary border-0 p-0 position-relative"
                                type="button"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <span
                                    class="material-symbols-outlined"
                                    >apps</span
                                >
                            </button>
                            <div
                                class="dropdown-menu dropdown-lg p-0 border-0 py-4 px-3 max-h-312"
                                data-simplebar
                            >
                                <div
                                    class="notification-menu d-flex flex-wrap justify-content-between gap-4"
                                >
                                    <a
                                        href="https://www.figma.com/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/figma.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>Figma</span>
                                    </a>
                                    <a
                                        href="https://www.dribbble.com/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/dribbble.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>Dribbble</span>
                                    </a>
                                    <a
                                        href="https://www.spotify.com/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/spotify.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>Spotify</span>
                                    </a>
                                    <a
                                        href="https://www.github.com/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/github.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>Github</span>
                                    </a>
                                    <a
                                        href="https://www.google.com/drive/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/gdrive.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>GDrive</span>
                                    </a>
                                    <a
                                        href="https://www.trello.com/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/trello.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>Trello</span>
                                    </a>
                                    <a
                                        href="https://www.slak.com/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/slak.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>Slak</span>
                                    </a>
                                    <a
                                        href="https://www.pinterest.com/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/pinterest.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>Pinterest</span>
                                    </a>
                                    <a
                                        href="https://www.facebook.com/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/facebook.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>Facebook</span>
                                    </a>
                                    <a
                                        href="https://www.linkedin.com/"
                                        target="_blank"
                                        class="dropdown-item p-0 text-center"
                                    >
                                        <img
                                            src="assets/images/linkedin.svg"
                                            class="wh-25"
                                            alt="united-states"
                                        />
                                        <span>Linkedin</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>

        <div class="col-lg-8 col-sm-6">
            <div class="right-header-content mt-2 mt-sm-0">
                <ul
                    class="d-flex align-items-center justify-content-center justify-content-sm-end ps-0 mb-0 list-unstyled"
                >
                    @if (auth()->user()->company)
                        <li class="header-right-item flex-grow-1 text-center text-sm-start">
                            <span class="fw-semibold fs-16">{{ auth()->user()->company->razon_social }}</span>
                        </li>
                    @endif
                    <li class="header-right-item">
                        <div class="light-dark">
                            <button
                                class="switch-toggle settings-btn dark-btn p-0 bg-transparent"
                                id="switch-toggle"
                            >
                                <span class="dark"
                                    ><i
                                        class="material-symbols-outlined"
                                        >light_mode</i
                                    ></span
                                >
                                <span class="light"
                                    ><i
                                        class="material-symbols-outlined"
                                        >dark_mode</i
                                    ></span
                                >
                            </button>
                        </div>
                    </li>
                    <li class="header-right-item">
                        <button
                            class="fullscreen-btn bg-transparent p-0 border-0"
                            id="fullscreen-button"
                        >
                            <i
                                class="material-symbols-outlined text-body"
                                >fullscreen</i
                            >
                        </button>
                    </li>
                    <li class="header-right-item">
                        <div class="dropdown admin-profile">
                            <div
                                class="d-xxl-flex align-items-center bg-transparent border-0 text-start p-0 cursor dropdown-toggle"
                                data-bs-toggle="dropdown"
                            >
                                <div class="flex-shrink-0">
                                    <img
                                        class="rounded-circle wh-40 administrator"
                                        src="assets/images/administrator.jpg"
                                        alt="admin"
                                    />
                                </div>
                                <div class="flex-grow-1 ms-2">
                                    <div
                                        class="d-flex align-items-center justify-content-between"
                                    >
                                        <div
                                            class="d-none d-xxl-block"
                                        >
                                            <div
                                                class="d-flex align-content-center"
                                            >
                                                <h3>{{ Str::of(auth()->user()->name)->before(' ') }}</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div
                                class="dropdown-menu border-0 bg-white dropdown-menu-end"
                            >
                                <div
                                    class="d-flex align-items-center info"
                                >
                                    <div class="flex-shrink-0">
                                        <img
                                            class="rounded-circle wh-30 administrator"
                                            src="assets/images/administrator.jpg"
                                            alt="admin"
                                        />
                                    </div>
                                    <div
                                        class="flex-grow-1 ms-2"
                                    >
                                        <h3 class="fw-medium">
                                            {{ auth()->user()->name }}
                                        </h3>
                                        @if (auth()->user()->company)
                                            <span class="fs-12"
                                                >{{ auth()->user()->company->razon_social }} - RUC {{ auth()->user()->company->ruc }}</span
                                            >
                                        @else
                                            <span class="fs-12"
                                                >Administrador de la plataforma</span
                                            >
                                        @endif
                                    </div>
                                </div>
                                <ul
                                    class="admin-link ps-0 mb-0 list-unstyled"
                                >
                                    <li>
                                        <a
                                            class="dropdown-item d-flex align-items-center text-body"
                                            href="my-profile.html"
                                        >
                                            <i
                                                class="material-symbols-outlined"
                                                >account_circle</i
                                            >
                                            <span class="ms-2"
                                                >My
                                                Profile</span
                                            >
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            class="dropdown-item d-flex align-items-center text-body"
                                            href="chat.html"
                                        >
                                            <i
                                                class="material-symbols-outlined"
                                                >chat</i
                                            >
                                            <span class="ms-2"
                                                >Messages</span
                                            >
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            class="dropdown-item d-flex align-items-center text-body"
                                            href="to-do-list.html"
                                        >
                                            <i
                                                class="material-symbols-outlined"
                                                >format_list_bulleted
                                            </i>
                                            <span class="ms-2"
                                                >My Task</span
                                            >
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            class="dropdown-item d-flex align-items-center text-body"
                                            href="my-profile.html"
                                        >
                                            <i
                                                class="material-symbols-outlined"
                                                >credit_card
                                            </i>
                                            <span class="ms-2"
                                                >Billing</span
                                            >
                                        </a>
                                    </li>
                                </ul>
                                <ul
                                    class="admin-link ps-0 mb-0 list-unstyled"
                                >
                                    <li>
                                        <a
                                            class="dropdown-item d-flex align-items-center text-body"
                                            href="settings.html"
                                        >
                                            <i
                                                class="material-symbols-outlined"
                                                >settings
                                            </i>
                                            <span class="ms-2"
                                                >Settings</span
                                            >
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            class="dropdown-item d-flex align-items-center text-body"
                                            href="tickets.html"
                                        >
                                            <i
                                                class="material-symbols-outlined"
                                                >support</i
                                            >
                                            <span class="ms-2"
                                                >Support</span
                                            >
                                        </a>
                                    </li>
                                    <li>
                                        <a
                                            class="dropdown-item d-flex align-items-center text-body"
                                            href="lock-screen.html"
                                        >
                                            <i
                                                class="material-symbols-outlined"
                                                >lock</i
                                            >
                                            <span class="ms-2"
                                                >Lock
                                                Screen</span
                                            >
                                        </a>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button
                                                type="submit"
                                                class="dropdown-item d-flex align-items-center text-body border-0 bg-transparent w-100 text-start"
                                            >
                                                <i
                                                    class="material-symbols-outlined"
                                                    >logout</i
                                                >
                                                <span class="ms-2"
                                                    >Logout</span
                                                >
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </li>
                    <li class="header-right-item">
                        <button
                            class="theme-settings-btn p-0 border-0 bg-transparent"
                            type="button"
                            data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasScrolling"
                            aria-controls="offcanvasScrolling"
                        >
                            <i
                                class="material-symbols-outlined"
                                data-bs-toggle="tooltip"
                                data-bs-placement="left"
                                data-bs-title="Click On Theme Settings"
                                >settings</i
                            >
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</header>
