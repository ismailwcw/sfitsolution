<footer class="cb-footer" data-cursor="-inverse">
                <div class="cb-footer-container">
                    <div class="cb-footer-grid">
                        <div class="cb-footer-grid-col -left">
                            <div class="cb-footer-locations">
                                <address class="cb-footer-location">
                                    <div class="cb-footer-location-action">
                                        <a
                                            class="cb-btn cb-btn_cta -sm -inverse"
                                            href="mailto:{{ $pageSettings->email ?? 'info@sfitsolution.net' }}"
                                            ><span
                                                class="cb-btn_cta-border"
                                            ></span
                                            ><span class="cb-btn_cta-ripple"
                                                ><span></span></span
                                            ><span class="cb-btn_cta-title"
                                                ><span
                                                    data-text="{{ $pageSettings->email ?? 'not found' }}"
                                                    >{{ $pageSettings->email ?? 'not found' }}</span
                                                ></span
                                            ></a
                                        >
                                    </div>
                                    <div class="cb-footer-location-caption">
                                        Main office
                                    </div>
                                    <div class="cb-footer-location-address">
                                        901 N Pitt Street<br />
                                        Alexandria VA, 22314
                                    </div>
                                </address>
                                <address class="cb-footer-location">
                                    <div class="cb-footer-location-action">
                                        <a
                                            class="cb-btn cb-btn_cta -sm -inverse"
                                            href="tel:{{ preg_replace('/\D+/', '', $pageSettings->phone_number ?? '+13015499309') }}"
                                            ><span
                                                class="cb-btn_cta-border"
                                            ></span
                                            ><span class="cb-btn_cta-ripple"
                                                ><span></span></span
                                            ><span class="cb-btn_cta-title"
                                                ><span
                                                    data-text="{{ $pageSettings->phone_number ?? 'not found' }}"
                                                    >{{ $pageSettings->phone_number ?? 'not found' }}</span
                                                ></span
                                            ></a
                                        >
                                    </div>
                                    <div class="cb-footer-location-caption">
                                        Second office
                                    </div>
                                    <div class="cb-footer-location-address">
                                        Na Perstyne<br />
                                        342/1, 11000 Prague
                                    </div>
                                </address>
                            </div>
                        </div>
                        <div class="cb-footer-grid-col -right">
                            <div class="cb-footer-navs">
                                <a class="cb-footer-nav" href="{{ route('services') }}"
                                    ><span class="cb-footer-nav-title"
                                        ><span data-text="Services"
                                            >Services</span
                                        ></span
                                    ></a
                                ><a class="cb-footer-nav" href="{{ route('blog') }}"
                                    ><span class="cb-footer-nav-title"
                                        ><span data-text="Blog"
                                            >Blog</span
                                        ></span
                                    ></a
                                ><a class="cb-footer-nav" href="{{ route('projects') }}"
                                    ><span class="cb-footer-nav-title"
                                        ><span data-text="Projects"
                                            >Projects</span
                                        ></span
                                    ></a
                                ><a
                                    class="cb-footer-nav"
                                    href="#"
                                    rel="noopener"
                                    target="_blank"
                                    ><span class="cb-footer-nav-title"
                                        ><span data-text="Workflow"
                                            >Workflow</span
                                        ></span
                                    ></a
                                ><a class="cb-footer-nav" href="{{ route('about') }}"
                                    ><span class="cb-footer-nav-title"
                                        ><span data-text="Company"
                                            >Company</span
                                        ></span
                                    ></a
                                ><a class="cb-footer-nav" href="{{ route('contacts') }}"
                                    ><span class="cb-footer-nav-title"
                                        ><span data-text="Contacts"
                                            >Contacts</span
                                        ></span
                                    ></a
                                >
                            </div>
                        </div>
                    </div>
                    <div class="cb-footer-bgrid">
                        <div class="cb-footer-bgrid-col -left">
                            <div class="cb-footer-links">
                                <a class="cb-footer-link" href="#"
                                    ><span data-text="Privacy Policy"
                                        >Privacy Policy</span
                                    ></a
                                >
                            </div>
                            <div class="cb-footer-copy">2025, S F IT Solution</div>
                        </div>
                        <div class="cb-footer-bgrid-col -right">
                            <div class="cb-footer-socials">
                                <div class="cb-footer-social">
                                    <a
                                        class="cb-btn cb-btn_round -inverse"
                                        href="{{ $pageSettings->instagram_link ?? '#' }}"
                                        title="Instagram"
                                        rel="noopener"
                                        target="_blank"
                                        ><span class="cb-btn_round-icon"
                                            ><svg
                                                class="cb-svgsprite -instagram"
                                            >
                                                <use
                                                    xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#instagram') }}"
                                                ></use></svg></span
                                    ></a>
                                </div>
                                <div class="cb-footer-social">
                                    <a
                                        class="cb-btn cb-btn_round -inverse"
                                        href="{{ $pageSettings->youtube_link ?? '#' }}"
                                        title="YouTube"
                                        rel="noopener"
                                        target="_blank"
                                        ><span class="cb-btn_round-icon"
                                            ><svg class="cb-svgsprite -youtube">
                                                <use
                                                    xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#youtube') }}"
                                                ></use></svg></span
                                    ></a>
                                </div>
                                <div class="cb-footer-social">
                                    <a
                                        class="cb-btn cb-btn_round -inverse"
                                        href="{{ $pageSettings->github_link ?? '#' }}"
                                        title="GitHub"
                                        rel="noopener"
                                        target="_blank"
                                        ><span class="cb-btn_round-icon"
                                            ><svg class="cb-svgsprite -github">
                                                <use
                                                    xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#github') }}"
                                                ></use></svg></span
                                    ></a>
                                </div>
                                <div class="cb-footer-social">
                                    <a
                                        class="cb-btn cb-btn_round -inverse"
                                        href="{{ $pageSettings->facebook_link ?? '#' }}"
                                        title="Facebook"
                                        rel="noopener"
                                        target="_blank"
                                        ><span class="cb-btn_round-icon"
                                            ><svg
                                                class="cb-svgsprite -facebook"
                                            >
                                                <use
                                                    xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#facebook') }}"
                                                ></use></svg></span
                                    ></a>
                                </div>
                                <div class="cb-footer-social">
                                    <a
                                        class="cb-btn cb-btn_round -inverse"
                                        href="{{ $pageSettings->dribbble_link ?? '#' }}"
                                        title="Dribbble"
                                        rel="noopener"
                                        target="_blank"
                                        ><span class="cb-btn_round-icon"
                                            ><svg
                                                class="cb-svgsprite -dribbble"
                                            >
                                                <use
                                                    xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#dribbble') }}"
                                                ></use></svg></span
                                    ></a>
                                </div>
                                <div class="cb-footer-social">
                                    <a
                                        class="cb-btn cb-btn_round -inverse"
                                        href="{{ $pageSettings->behance_link ?? '#' }}"
                                        title="Behance"
                                        rel="noopener"
                                        target="_blank"
                                        ><span class="cb-btn_round-icon"
                                            ><svg class="cb-svgsprite -behance">
                                                <use
                                                    xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#behance') }}"
                                                ></use></svg></span
                                    ></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>


