@extends('frontend.layouts.app')

@section('title', 'Services |  ')
@section('show_intouch', true)

@section('content')
<section class="cb-tophead">
                <div class="cb-tophead-container -lg">
                    <div class="cb-tophead-header"><h1>Our services</h1></div>
                    <div class="cb-tophead-title -lg">
                        <h2>Going beyond whatâ€™s possible</h2>
                    </div>
                </div>
            </section>
            <section class="cb-preview" data-cursor="-inverse" id="showreel">
                <div class="cb-preview-container -sm">
                    <div class="cb-preview-main -lg">
                        <div class="cb-preview-media">
                            <video
                                src="{{ asset('frontend/assets/services/main.mp4') }}"
                                preload="auto"
                                autoplay=""
                                playsinline=""
                                loop=""
                                muted=""
                            ></video>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-summary" data-cursor="-inverse" id="solutions">
                <div class="cb-summary-content -rt">
                    <div class="cb-summary-container -lg">
                        <div class="cb-summary-header">
                            <h2>Our solutions</h2>
                        </div>
                        <div class="cb-summary-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-summary-grid">
                            <div class="cb-summary-grid-col -left">
                                <div class="cb-summary-caption">
                                    <h3>Websites and platforms</h3>
                                </div>
                            </div>
                            <div class="cb-summary-grid-col -right">
                                <div class="cb-summary-info">
                                    <div class="cb-summary-text">
                                        <p>
                                            In our team, developers work
                                            alongside designers. This is crucial
                                            in creating a fast and responsive
                                            website that would excite the
                                            audience.
                                        </p>
                                    </div>
                                </div>
                                <div class="cb-summary-action">
                                    <a
                                        class="cb-btn cb-btn_cta"
                                        href="{{ route('service.digital') }}"
                                        ><span class="cb-btn_cta-border"></span
                                        ><span class="cb-btn_cta-ripple"
                                            ><span></span></span
                                        ><span class="cb-btn_cta-title"
                                            ><span data-text="Read more"
                                                >Read more</span
                                            ></span
                                        ></a
                                    >
                                </div>
                            </div>
                        </div>
                        <div class="cb-summary-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-summary-grid">
                            <div class="cb-summary-grid-col -left">
                                <div class="cb-summary-caption">
                                    <h3>Mobile applications</h3>
                                </div>
                            </div>
                            <div class="cb-summary-grid-col -right">
                                <div class="cb-summary-info">
                                    <div class="cb-summary-text">
                                        <p>
                                              doesn't do cookie-cutter
                                            solutions. Every mobile app involves
                                            stages of target audience research
                                            and prototype testing. The result? A
                                            product thatâ€™s perfectly suited to
                                            your users.
                                        </p>
                                    </div>
                                </div>
                                <div class="cb-summary-action">
                                    <a
                                        class="cb-btn cb-btn_cta"
                                        href="{{ route('services') }}"
                                        ><span class="cb-btn_cta-border"></span
                                        ><span class="cb-btn_cta-ripple"
                                            ><span></span></span
                                        ><span class="cb-btn_cta-title"
                                            ><span data-text="Read more"
                                                >Read more</span
                                            ></span
                                        ></a
                                    >
                                </div>
                            </div>
                        </div>
                        <div class="cb-summary-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-summary-grid">
                            <div class="cb-summary-grid-col -left">
                                <div class="cb-summary-caption">
                                    <h3>Strategy and branding</h3>
                                </div>
                            </div>
                            <div class="cb-summary-grid-col -right">
                                <div class="cb-summary-info">
                                    <div class="cb-summary-text">
                                        <p>
                                            We identify your brand by developing
                                            a logo, corporate identity, user
                                            manuals, any mockups, and souvenir
                                            products. Whatever it takes to get
                                            your brand noticed.
                                        </p>
                                    </div>
                                </div>
                                <div class="cb-summary-action">
                                    <a
                                        class="cb-btn cb-btn_cta"
                                        href="{{ route('services') }}"
                                        ><span class="cb-btn_cta-border"></span
                                        ><span class="cb-btn_cta-ripple"
                                            ><span></span></span
                                        ><span class="cb-btn_cta-title"
                                            ><span data-text="Read more"
                                                >Read more</span
                                            ></span
                                        ></a
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-summary -inverse" id="benefits">
                <div class="cb-summary-fill -inverse -top"></div>
                <div class="cb-summary-content -rt">
                    <div class="cb-summary-container -lg">
                        <div class="cb-summary-header">
                            <h2>
                                Benefits of<br class="-gxs" />
                                working with us
                            </h2>
                        </div>
                        <div class="cb-summary-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-summary-grid">
                            <div class="cb-summary-grid-col -left">
                                <div class="cb-summary-icon -rotating">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 80 80"
                                    >
                                        <path
                                            stroke="currentColor"
                                            stroke-width="4"
                                            d="M22.72 71.22a9 9 0 0 0 8.36 3.33l27.32-3.97A9 9 0 0 0 65.46 65l10.22-25.64a9 9 0 0 0-1.3-8.9L57.29 8.77a9 9 0 0 0-8.36-3.33L21.6 9.42a9 9 0 0 0-7.06 5.57L4.32 40.64a9 9 0 0 0 1.3 8.9l17.1 21.68Z"
                                        ></path>
                                        <path
                                            stroke="currentColor"
                                            stroke-width="4"
                                            d="m27.21 23.61 5.13 35.6L60.56 36.9 27.2 23.6Z"
                                        ></path>
                                        <path
                                            stroke="currentColor"
                                            stroke-width="4.08"
                                            d="m26.97 72.69 6.11-15.62"
                                        ></path>
                                        <path
                                            stroke="currentColor"
                                            stroke-width="4.08"
                                            d="m59.39 37.31 15.59-2.92"
                                        ></path>
                                        <path
                                            stroke="currentColor"
                                            stroke-width="4.08"
                                            d="m18.46 11.87 9.67 12.62"
                                        ></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="cb-summary-grid-col -right">
                                <div class="cb-summary-info">
                                    <div class="cb-summary-caption -offset">
                                        <h3>Time zones ainâ€™t no thing</h3>
                                    </div>
                                    <div class="cb-summary-text">
                                        <p>
                                            Wherever you are in the world,
                                            youâ€™ll feel like weâ€™re right
                                            around the corner. With 12 years of
                                            experience, our business processes
                                            are seamless and time differences
                                            donâ€™t matter.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cb-summary-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-summary-grid">
                            <div class="cb-summary-grid-col -left">
                                <div class="cb-summary-icon -rotating -cw">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 65 65"
                                    >
                                        <path
                                            d="m34.2 25.05-1.7-13.26-1.7 13.26-7.28-11.2 4.22 12.68-11.43-6.94 9.3 9.6-13.3-1.3 12.55 4.61-12.55 4.6 13.3-1.28-9.3 9.6 11.43-6.95-4.22 12.69 7.28-11.21 1.7 13.26 1.7-13.26 7.28 11.2-4.22-12.68 11.43 6.94-9.3-9.6 13.3 1.3-12.55-4.61 12.55-4.6-13.3 1.28 9.3-9.6-11.43 6.95 4.23-12.69-7.29 11.21ZM46.6 3.22l-6.62 19.9L57.9 12.24 43.31 27.3l20.88-2.03-19.7 7.23 19.7 7.23L43.3 37.7l14.6 15.06-17.93-10.88 6.62 19.9L35.17 44.2 32.5 65l-2.67-20.8L18.4 61.77l6.62-19.9L7.1 52.76 21.7 37.7.82 39.73l19.7-7.23L.8 25.27 21.7 27.3 7.1 12.24l17.92 10.88-6.62-19.9L29.83 20.8 32.5 0l2.67 20.8L46.6 3.23Z"
                                            fill="currentColor"
                                        ></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="cb-summary-grid-col -right">
                                <div class="cb-summary-info">
                                    <div class="cb-summary-caption -offset">
                                        <h3>Impossible? Weâ€™re on it</h3>
                                    </div>
                                    <div class="cb-summary-text">
                                        <p>
                                            â€œImpossibleâ€ simply does not
                                            exist in our vocabulary. We develop
                                            products exactly as they were at the
                                            design stage, no simplifications, no
                                            shortcuts, no BS.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cb-summary-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-summary-grid">
                            <div class="cb-summary-grid-col -left">
                                <div class="cb-summary-icon -stroka">
                                    <svg
                                        viewBox="0 0 64 64"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <rect
                                            x="16"
                                            y="2"
                                            width="32"
                                            height="60"
                                            rx="16"
                                            fill="none"
                                            stroke="currentColor"
                                            stroke-width="4"
                                        ></rect>
                                        <rect
                                            x="2"
                                            y="48"
                                            width="32"
                                            height="60"
                                            rx="16"
                                            fill="none"
                                            transform="rotate(-90 2 48)"
                                            stroke="currentColor"
                                            stroke-width="4"
                                        ></rect>
                                    </svg>
                                </div>
                            </div>
                            <div class="cb-summary-grid-col -right">
                                <div class="cb-summary-info">
                                    <div class="cb-summary-caption -offset">
                                        <h3>Flexible work terms</h3>
                                    </div>
                                    <div class="cb-summary-text">
                                        <p>
                                            Just like we stick to a fixed
                                            budget, we stay within a set Time
                                            and Materials framework. Whatever
                                            terms we agree to will depend on
                                            your project needs.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cb-summary-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-summary-grid">
                            <div class="cb-summary-grid-col -left">
                                <div class="cb-summary-icon -rotating -cw">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none"
                                        viewBox="0 0 80 80"
                                    >
                                        <path
                                            stroke="currentColor"
                                            stroke-width="4"
                                            d="M44.95 77.68A38.02 38.02 0 0 1 2.32 44.95 38.02 38.02 0 0 1 35.05 2.32a38.02 38.02 0 0 1 42.63 32.73 38.02 38.02 0 0 1-32.73 42.63Z"
                                        ></path>
                                        <path
                                            stroke="currentColor"
                                            stroke-width="4"
                                            d="M44.95 77.68a25.01 25.01 0 0 1-6.51-49.58 25.01 25.01 0 0 1 6.51 49.58Z"
                                        ></path>
                                        <path
                                            stroke="currentColor"
                                            stroke-width="4"
                                            d="M41.56 51.9a25.01 25.01 0 0 1-6.51-49.58 25.01 25.01 0 0 1 6.51 49.58Z"
                                        ></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="cb-summary-grid-col -right">
                                <div class="cb-summary-info">
                                    <div class="cb-summary-caption -offset">
                                        <h3>Full spectrum of services</h3>
                                    </div>
                                    <div class="cb-summary-text">
                                        <p>
                                            Any solution your business needs,
                                            weâ€™re on it: UI/UX design, logo
                                            creation, mobile app design,
                                            frontend and backend development,
                                            technical support.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- Blade partial candidate: outro CTA end -->
@endsection



