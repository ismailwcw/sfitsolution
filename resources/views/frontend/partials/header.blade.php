<header class="cb-navbar">
            <div class="cb-navbar-backdrop"></div>
            <div class="cb-navbar-fill"></div>
            <div class="cb-navbar-strip">
                <div class="cb-navbar-container">
                    <div class="cb-navbar-grid">
                        <div class="cb-navbar-grid-col -left">
                            <a class="cb-navbar-logo" href="{{ route('home') }}" aria-label="Home">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 94 20" fill="none">

                                    <!-- Border -->
                                    <rect 
                                        x="0.5" 
                                        y="0.5" 
                                        width="93" 
                                        height="19" 
                                        rx="3" 
                                        stroke="currentColor" 
                                        stroke-width="1.5"
                                    />

                                    <!-- Main Text (fills top area) -->
                                    <text 
                                        x="50%" 
                                        y="11" 
                                        text-anchor="middle"
                                        dominant-baseline="middle"
                                        font-family="Arial Black, Impact, sans-serif"
                                        font-size="9"
                                        font-weight="900"
                                        fill="currentColor"
                                        stroke="currentColor"
                                        stroke-width="0.6"
                                        letter-spacing="0.2"
                                    >
                                        S F IT
                                    </text>

                                    <!-- Sub Text (tight bottom fill) -->
                                    <text 
                                        x="50%" 
                                        y="17.5" 
                                        text-anchor="middle"
                                        font-family="Arial Black, Impact, sans-serif"
                                        font-size="4.2"
                                        font-weight="900"
                                        fill="currentColor"
                                        stroke="currentColor"
                                        stroke-width="0.35"
                                        letter-spacing="0.2"
                                    >
                                        Corporation
                                    </text>

                                    </svg>
                            </a>
                        </div>
                        <div class="cb-navbar-grid-col -right">
                            <nav class="cb-navbar-navs">
                                <div class="cb-navbar-nav">
                                    <a
                                        class="cb-navbar-nav-toggle"
                                        href="{{ route('services') }}"
                                        ><span class="cb-navbar-nav-title"
                                            ><span data-text="Services"
                                                >Services</span
                                            ></span
                                        ></a
                                    >
                                </div>
                                <div class="cb-navbar-nav">
                                    <a
                                        class="cb-navbar-nav-toggle"
                                        href="{{ route('projects') }}"
                                        ><span class="cb-navbar-nav-title"
                                            ><span data-text="Projects"
                                                >Projects</span
                                            ></span
                                        ></a
                                    >
                                </div>
                                <div class="cb-navbar-nav">
                                    <a
                                        class="cb-navbar-nav-toggle"
                                        href="{{ route('about') }}"
                                        ><span class="cb-navbar-nav-title"
                                            ><span data-text="Company"
                                                >Company</span
                                            ></span
                                        ></a
                                    >
                                </div>
                                <div class="cb-navbar-nav">
                                    <a
                                        class="cb-navbar-nav-toggle"
                                        href="{{ route('blog') }}"
                                        ><span class="cb-navbar-nav-title"
                                            ><span data-text="Blog"
                                                >Blog</span
                                            ></span
                                        ></a
                                    >
                                </div>
                                <div class="cb-navbar-nav">
                                    <a
                                        class="cb-navbar-nav-toggle"
                                        href="{{ route('members') }}"
                                        ><span class="cb-navbar-nav-title"
                                            ><span data-text="Team"
                                                >Team</span
                                            ></span
                                        ></a
                                    >
                                </div>
                                <div class="cb-navbar-nav">
                                    <a
                                        class="cb-navbar-nav-toggle"
                                        href="{{ route('contacts') }}"
                                        ><span class="cb-navbar-nav-title"
                                            ><span data-text="Contacts"
                                                >Contacts</span
                                            ></span
                                        ></a
                                    >
                                </div>
                            </nav>
                            <div class="cb-navbar-toggle">
                                <button
                                    class="cb-btn cb-btn_menu"
                                    aria-label="Toggle menu"
                                    aria-controls="navbar-menu"
                                    tabindex="0"
                                >
                                    <span></span><span></span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="cb-navbar-menu" id="navbar-menu">
                <div class="cb-navbar-menu-top">
                    <div class="cb-navbar-menu-caption"><h3>Menu</h3></div>
                    <div class="cb-navbar-menu-navs">
                        <div class="cb-navbar-menu-nav">
                            <a class="cb-btn cb-btn_nav" href="{{ route('services') }}"
                                ><span class="cb-btn_nav-title"
                                    ><span data-text="Services"
                                        >Services</span
                                    ></span
                                ></a
                            >
                        </div>
                        <div class="cb-navbar-menu-nav">
                            <a class="cb-btn cb-btn_nav" href="{{ route('projects') }}"
                                ><span class="cb-btn_nav-title"
                                    ><span data-text="Projects"
                                        >Projects</span
                                    ></span
                                ></a
                            >
                        </div>
                        <div class="cb-navbar-menu-nav">
                            <a class="cb-btn cb-btn_nav" href="{{ route('about') }}"
                                ><span class="cb-btn_nav-title"
                                    ><span data-text="Company"
                                        >Company</span
                                    ></span
                                ></a
                            >
                        </div>
                        <div class="cb-navbar-menu-nav">
                            <a class="cb-btn cb-btn_nav" href="{{ route('blog') }}"
                                ><span class="cb-btn_nav-title"
                                    ><span data-text="Blog">Blog</span></span
                                ></a
                            >
                        </div>
                        <div class="cb-navbar-menu-nav">
                            <a class="cb-btn cb-btn_nav" href="{{ route('members') }}"
                                ><span class="cb-btn_nav-title"
                                    ><span data-text="Team">Team</span></span
                                ></a
                            >
                        </div>
                        <div class="cb-navbar-menu-nav">
                            <a class="cb-btn cb-btn_nav" href="{{ route('contacts') }}"
                                ><span class="cb-btn_nav-title"
                                    ><span data-text="Contacts"
                                        >Contacts</span
                                    ></span
                                ></a
                            >
                        </div>
                    </div>
                </div>
                <div class="cb-navbar-menu-bottom">
                    <div class="cb-navbar-menu-caption -rb">
                        <h3>Get in touch</h3>
                    </div>
                    <div class="cb-navbar-menu-links" data-btn-links="">
                        <div class="cb-navbar-menu-link">
                            <a
                                class="cb-btn cb-btn_link -underline"
                                href="#mailto:info@sfitsolution.net"
                                >info@sfitsolution.net/</a
                            >
                        </div>
                        <div class="cb-navbar-menu-link">
                            <a
                                class="cb-btn cb-btn_link"
                                href="#"
                                >Our workflow</a
                            >
                        </div>
                    </div>
                </div>
            </div>
        </header>

