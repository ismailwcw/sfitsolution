@extends('frontend.layouts.app')

@section('title', 'Websites & frontend development |  ')
@section('show_intouch', true)

@section('content')
<section class="cb-tophead">
                <div class="cb-tophead-container -lg">
                    <div class="cb-tophead-header">
                        <h1>Websites & frontend development</h1>
                    </div>
                    <div class="cb-tophead-title">
                        <h2>
                            World-class solutions for<br />
                            sites your users will love
                        </h2>
                    </div>
                </div>
            </section>
            <section class="cb-preview">
                <div class="cb-preview-container -sm">
                    <div class="cb-preview-main -lg">
                        <div class="cb-preview-media">
                            <video
                                src="{{ asset('frontend/assets/services/digital/main.mp4') }}"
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
            <section class="cb-overview" id="brief">
                <div class="cb-overview-content">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                Customized<br class="-gxs" />
                                for your needs
                            </h2>
                        </div>
                        <div class="cb-overview-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        Customized<br class="-gxs" />
                                        for your needs
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p>
                                            We're driven by userâ€‘centered
                                            design that drives productivity and
                                            increases revenue. Our expertise and
                                            ingenuity are remarkable, yet we
                                            always strive to outdo and
                                            outperform our previous
                                            achievements.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section
                class="cb-summary -inverse"
                data-cursor="-inverse"
                id="featured"
            >
                <div class="cb-summary-fill -top -primary"></div>
                <div class="cb-summary-content -rt">
                    <div class="cb-summary-container -lg">
                        <div class="cb-summary-header">
                            <h2>
                                Web<br />
                                projects
                            </h2>
                        </div>
                        <div class="cb-summary-cards">
                            <div class="cb-summary-col">
                                <div class="cb-summary-card">
                                    <a
                                        class="cb-card"
                                        href="{{ route('projects') }}"
                                        data-cursor-text="Explore"
                                        ><div
                                            class="cb-card-preview -undefined"
                                        >
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/projects/kzero/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/kzero/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="A digital product for passwordless authentication"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/kzero/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>Kelvin Zero</b> â€“ A digital
                                            product for passwordless
                                            authentication
                                        </div></a
                                    >
                                </div>
                                <div class="cb-summary-card">
                                    <a
                                        class="cb-card"
                                        href="{{ route('projects') }}"
                                        data-cursor-text="Explore"
                                        ><div class="cb-card-preview -sm">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/projects/riyadh/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/riyadh/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="Official website of Riyadh, Saudi Arabia's capital"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/riyadh/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>Riyadh</b> â€“ Official website
                                            of Riyadh, Saudi Arabia's capital
                                        </div></a
                                    >
                                </div>
                                <div class="cb-summary-card">
                                    <a
                                        class="cb-card"
                                        href="{{ route('projects') }}"
                                        data-cursor-text="Explore"
                                        ><div class="cb-card-preview">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/projects/zelt/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/zelt/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="Run HR, IT & Finance in one place"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/zelt/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>Zelt</b> â€“ Run HR, IT & Finance
                                            in one place
                                        </div></a
                                    >
                                </div>
                                <div class="cb-summary-card">
                                    <a
                                        class="cb-card"
                                        href="{{ route('projects') }}"
                                        data-cursor-text="Explore"
                                        ><div class="cb-card-preview -sm">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/projects/ferrumpipe/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/ferrumpipe/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="Galvanized steel metal frame manufacturer"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/ferrumpipe/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>Ferrumpipe</b> â€“ Galvanized
                                            steel metal frame manufacturer
                                        </div></a
                                    >
                                </div>
                            </div>
                            <div class="cb-summary-col">
                                <div class="cb-summary-card">
                                    <a
                                        class="cb-card"
                                        href="{{ route('projects') }}"
                                        data-cursor-text="Explore"
                                        ><div class="cb-card-preview">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/projects/magma/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/magma/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="The ultimate tool for building in the Web3 era"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/magma/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>Magma</b> â€“ The ultimate tool
                                            for building in the Web3 era
                                        </div></a
                                    >
                                </div>
                                <div class="cb-summary-card">
                                    <a
                                        class="cb-card"
                                        href="{{ route('projects') }}"
                                        data-cursor-text="Explore"
                                        ><div class="cb-card-preview -sm">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/projects/flipaclip/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/flipaclip/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="The best tool for stop-motion animation"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/flipaclip/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>FlipaClip</b> â€“ The best tool
                                            for stop-motion animation
                                        </div></a
                                    >
                                </div>
                                <div class="cb-summary-card">
                                    <a
                                        class="cb-card"
                                        href="{{ route('projects') }}"
                                        data-cursor-text="Explore"
                                        ><div class="cb-card-preview -sm">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/projects/potion/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/potion/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="Sales tool for increasing conversions"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/potion/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>Potion</b> â€“ Sales tool for
                                            increasing conversions
                                        </div></a
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-summary" id="milestones">
                <div class="cb-summary-fill -top"></div>
                <div class="cb-summary-content -rt">
                    <div class="cb-summary-container -lg">
                        <div class="cb-summary-header">
                            <h2>
                                Our criteria for<br class="-gxs" />
                                an exceptional site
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
                                        <h3>Tight-knit team</h3>
                                    </div>
                                    <div class="cb-summary-text">
                                        <p>
                                            Our development and design gurus
                                            work side by side. This has a major
                                            impact on building swift and
                                            responsive websites.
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
                                        <h3>We watch the clock</h3>
                                    </div>
                                    <div class="cb-summary-text">
                                        <p>
                                            Collaboration should benefit both
                                            sides and you can trust that we
                                            stick to deadlines.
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
                                        <h3>Problem solving</h3>
                                    </div>
                                    <div class="cb-summary-text">
                                        <p>
                                            Sometimes a specialized challenge
                                            comes up. Should you look for more
                                            experts? No. Our team will find an
                                            elegant solution that works for you.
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
                                        <h3>Contemporary approach</h3>
                                    </div>
                                    <div class="cb-summary-text">
                                        <p>
                                            The tools and technologies used to
                                            build a website really count. We
                                            always stay on the cutting edge with
                                            the latest trends.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-preview">
                <div class="cb-preview-content -ct">
                    <div class="cb-preview-container -sm">
                        <div class="cb-preview-main">
                            <div class="cb-preview-media">
                                <video
                                    src="{{ asset('frontend/assets/projects/flipaclip/screenshot/1.mp4') }}"
                                    autoplay=""
                                    playsinline=""
                                    loop=""
                                    muted=""
                                ></video>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview" id="stages">
                <div class="cb-overview-content -ct">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                The essential stages<br class="-gxs" />
                                of developing a site
                            </h2>
                        </div>
                        <div class="cb-overview-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        The essential stages<br class="-gxs" />
                                        of developing a site
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p></p>
                                        <ol class="-by2">
                                            <li>Research</li>
                                            <li>Identifying competitors</li>
                                            <li>Site structure</li>
                                            <li>Design concept</li>
                                            <li>Adaptive design</li>
                                            <li>Illustrations</li>
                                            <li>Interactive design</li>
                                            <li>Front-end development</li>
                                            <li>Back-end development</li>
                                            <li>Quality assurance</li>
                                            <li>Launch</li>
                                            <li>Support</li>
                                        </ol>
                                        <p></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview" id="awwwards">
                <div class="cb-overview-content -ct -rb">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                Agency of the Year<br class="-gxs" />
                                according to<br class="-gxs" />
                                Awwwards
                            </h2>
                        </div>
                        <div class="cb-overview-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        Agency of the Year<br class="-gxs" />
                                        according to<br class="-gxs" />
                                        Awwwards
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p>
                                            We know winning isnâ€™t everything.
                                            However, among the many awards
                                            weâ€™ve received, we highlight the
                                            most prestigious and respected among
                                            international design communities:
                                            the
                                            <a
                                                href="https://www.awwwards.com/ /"
                                                target="_blank"
                                                rel="noopener"
                                                >Awwwards</a
                                            >
                                            Agency of the Year trophy and the
                                            <a
                                                href="https://dribbble.com/ "
                                                target="_blank"
                                                rel="noopener"
                                                >Dribbble</a
                                            >
                                            100K Club Member Award.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-preview">
                <div class="cb-preview-main -lg">
                    <div class="cb-preview-media">
                        <video
                            src="{{ asset('frontend/assets/about/screenshot/3.mp4') }}"
                            autoplay=""
                            playsinline=""
                            loop=""
                            muted=""
                        ></video>
                    </div>
                </div>
            </section>
            <section class="cb-overview" id="partners">
                <div class="cb-overview-content -rb">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                We work with<br class="-gxs" />
                                people from all<br class="-gxs" />
                                over the world
                            </h2>
                        </div>
                        <div class="cb-overview-logos">
                            <div class="cb-overview-logo">
                                <picture
                                    ><img
                                        src="{{ asset('frontend/assets/about/partners/raiffeisen.svg') }}"
                                        loading="lazy"
                                        alt="Raiffeisen Bank"
                                /></picture>
                            </div>
                            <div class="cb-overview-logo">
                                <picture
                                    ><img
                                        src="{{ asset('frontend/assets/about/partners/mapbox.svg') }}"
                                        loading="lazy"
                                        alt="Mapbox"
                                /></picture>
                            </div>
                            <div class="cb-overview-logo">
                                <picture
                                    ><img
                                        src="{{ asset('frontend/assets/about/partners/cisco.svg') }}"
                                        loading="lazy"
                                        alt="Cisco"
                                /></picture>
                            </div>
                            <div class="cb-overview-logo">
                                <picture
                                    ><img
                                        src="{{ asset('frontend/assets/about/partners/spark.svg') }}"
                                        loading="lazy"
                                        alt="Spark"
                                /></picture>
                            </div>
                            <div class="cb-overview-logo">
                                <picture
                                    ><img
                                        src="{{ asset('frontend/assets/about/partners/tradingview.svg') }}"
                                        loading="lazy"
                                        alt="TradingView"
                                /></picture>
                            </div>
                            <div class="cb-overview-logo">
                                <picture
                                    ><img
                                        src="{{ asset('frontend/assets/about/partners/tinkoff.svg') }}"
                                        loading="lazy"
                                        alt="Tinkoff Back"
                                /></picture>
                            </div>
                            <div class="cb-overview-logo">
                                <picture
                                    ><img
                                        src="{{ asset('frontend/assets/about/partners/yandex.svg') }}"
                                        loading="lazy"
                                        alt="Yandex"
                                /></picture>
                            </div>
                            <div class="cb-overview-logo">
                                <picture
                                    ><img
                                        src="{{ asset('frontend/assets/about/partners/etihad.svg') }}"
                                        loading="lazy"
                                        alt="Bank al Etihad"
                                /></picture>
                            </div>
                            <div class="cb-overview-logo -gxs">
                                <picture
                                    ><img
                                        src="{{ asset('frontend/assets/about/partners/euroauto.svg') }}"
                                        loading="lazy"
                                        alt="EuroAuto"
                                /></picture>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview">
                <div class="cb-overview-content -ct -rb">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        Feedback from<br class="-gxs" />
                                        our clients
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-carousel">
                                    <div class="cb-overview-carousel-wrap">
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                                cite="https://goo.gl/maps/GFZ4eynSCtzShuye7"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>Potion</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                          was engaged in
                                                        developing our website
                                                        and additional marketing
                                                        materials, including
                                                        theming and various
                                                        creative assignments.
                                                        Their efforts were
                                                        highly satisfactory, and
                                                        we were impressed with
                                                        the   team's
                                                        collaborative approach.
                                                        Their team were amiable
                                                        and accommodating to all
                                                        of our requests, and
                                                        also provided invaluable
                                                        creative direction to
                                                        the project.
                                                    </p>
                                                </div>
                                                <div class="cb-overview-action">
                                                    <a
                                                        class="cb-btn cb-btn_cta -sm"
                                                        href="https://goo.gl/maps/GFZ4eynSCtzShuye7"
                                                        target="_blank"
                                                        rel="noopener"
                                                        ><span
                                                            class="cb-btn_cta-border"
                                                        ></span
                                                        ><span
                                                            class="cb-btn_cta-ripple"
                                                            ><span></span></span
                                                        ><span
                                                            class="cb-btn_cta-title"
                                                            ><span
                                                                data-text="See the interview"
                                                                >See the
                                                                interview</span
                                                            ></span
                                                        ></a
                                                    >
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b
                                                            >Cisco Systems,
                                                            Inc.</b
                                                        >
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        On behalf of the Cisco -
                                                        Tetration team, I would
                                                        like to thank  
                                                        for the very successful
                                                        collaboration and design
                                                        contribution to our
                                                        product. Our teams
                                                        worked in sync, and we
                                                        did not experience any
                                                        discomfort in
                                                        communication.
                                                    </p>
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                                cite="https://goo.gl/maps/vXw8q3wwSr1EbgoX8"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b
                                                            >Zelt Technology
                                                            Ltd.</b
                                                        >
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        We have worked with
                                                          on our new image
                                                        Zelt website. The team
                                                        performed great in terms
                                                        of creating a unique
                                                        design style and
                                                        developing complex 3D
                                                        animations.
                                                    </p>
                                                </div>
                                                <div class="cb-overview-action">
                                                    <a
                                                        class="cb-btn cb-btn_cta -sm"
                                                        href="https://goo.gl/maps/vXw8q3wwSr1EbgoX8"
                                                        target="_blank"
                                                        rel="noopener"
                                                        ><span
                                                            class="cb-btn_cta-border"
                                                        ></span
                                                        ><span
                                                            class="cb-btn_cta-ripple"
                                                            ><span></span></span
                                                        ><span
                                                            class="cb-btn_cta-title"
                                                            ><span
                                                                data-text="See the interview"
                                                                >See the
                                                                interview</span
                                                            ></span
                                                        ></a
                                                    >
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                                cite="https://goo.gl/maps/8GwhtiBsHrfTmiNA7"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>Punto Pago</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        It was pleasure to work
                                                        with  , we
                                                        developed App together
                                                        that has 4.8 rating in
                                                        store and more than 100
                                                        000 installs. My
                                                        recommendations!
                                                    </p>
                                                </div>
                                                <div class="cb-overview-action">
                                                    <a
                                                        class="cb-btn cb-btn_cta -sm"
                                                        href="https://goo.gl/maps/8GwhtiBsHrfTmiNA7"
                                                        target="_blank"
                                                        rel="noopener"
                                                        ><span
                                                            class="cb-btn_cta-border"
                                                        ></span
                                                        ><span
                                                            class="cb-btn_cta-ripple"
                                                            ><span></span></span
                                                        ><span
                                                            class="cb-btn_cta-title"
                                                            ><span
                                                                data-text="See the interview"
                                                                >See the
                                                                interview</span
                                                            ></span
                                                        ></a
                                                    >
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>Ferrumpipe, LLC</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        It was a great pleasure
                                                        working with  
                                                        team. Previously we had
                                                        only out-dated website
                                                        created in mid 2000th,
                                                        we were excited to
                                                        create new one but had
                                                        no idea how to do it, no
                                                        thoughts regards the
                                                        visuals and ways how to
                                                        present our company and
                                                        production.
                                                    </p>
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>Euro Auto LLC</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        We've been working with
                                                          for more than a
                                                        year now. Our previous
                                                        experience with
                                                        outsource teams was not
                                                        always positive. In the
                                                        case of  ,
                                                        everything is perfect:
                                                        adequate estimation and
                                                        work on time, the desire
                                                        to dive into the
                                                        details, the desire to
                                                        make a good product, a
                                                        complete understanding
                                                        of what they are doing
                                                        and why they are doing
                                                        that.
                                                    </p>
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b
                                                            >Visual Blasters
                                                            LLC</b
                                                        >
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        On behalf of the
                                                        FlipaClip App team, I
                                                        would like to thank
                                                          for the
                                                        successful collaboration
                                                        and development of
                                                        FlipaClip.com.  
                                                        proved to be a reliable
                                                        and responsible partner
                                                        that we were comfortable
                                                        collaborating with.
                                                    </p>
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                                cite="https://goo.gl/maps/9nLhQc6WnPVarrYQ9"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>Magma</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        Thanks to the  
                                                        team for their
                                                        professionalism and
                                                        collaboration. We
                                                        contacted   for a
                                                        website creation and we
                                                        are pleased of the work
                                                        that has been done.
                                                        Strongly recommended!
                                                    </p>
                                                </div>
                                                <div class="cb-overview-action">
                                                    <a
                                                        class="cb-btn cb-btn_cta -sm"
                                                        href="https://goo.gl/maps/9nLhQc6WnPVarrYQ9"
                                                        target="_blank"
                                                        rel="noopener"
                                                        ><span
                                                            class="cb-btn_cta-border"
                                                        ></span
                                                        ><span
                                                            class="cb-btn_cta-ripple"
                                                            ><span></span></span
                                                        ><span
                                                            class="cb-btn_cta-title"
                                                            ><span
                                                                data-text="See the interview"
                                                                >See the
                                                                interview</span
                                                            ></span
                                                        ></a
                                                    >
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>Kelvin Zero</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        Thanks to  , we
                                                        now boast a compelling
                                                        brand identity and a
                                                        user experience that
                                                        truly resonates with our
                                                        audience. The project
                                                        presented numerous
                                                        challenges, and our
                                                        specific requirements
                                                        were certainly
                                                        demanding. Weâ€™re
                                                        genuinely impressed with
                                                        the creativity and rigor
                                                          brought to the
                                                        table.
                                                    </p>
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                                cite="https://maps.app.goo.gl/AXWL7J7S5sQjR2iv6"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>DaoWay</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        We've had an amazing
                                                        experience working with
                                                          designers. They
                                                        brought class, skill and
                                                        creativity to the
                                                        project. Looking forward
                                                        to work with the team
                                                        again soon!
                                                    </p>
                                                </div>
                                                <div class="cb-overview-action">
                                                    <a
                                                        class="cb-btn cb-btn_cta -sm"
                                                        href="https://maps.app.goo.gl/AXWL7J7S5sQjR2iv6"
                                                        target="_blank"
                                                        rel="noopener"
                                                        ><span
                                                            class="cb-btn_cta-border"
                                                        ></span
                                                        ><span
                                                            class="cb-btn_cta-ripple"
                                                            ><span></span></span
                                                        ><span
                                                            class="cb-btn_cta-title"
                                                            ><span
                                                                data-text="See the interview"
                                                                >See the
                                                                interview</span
                                                            ></span
                                                        ></a
                                                    >
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>Genesis Vision</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        Genesis Vision Team
                                                        would like to express
                                                        our sincere gratitude to
                                                        the   team for
                                                        cooperation, excellent
                                                        work and high-level
                                                        professionalism. We
                                                        ordered branding, web
                                                        design and mobile app
                                                        design.  
                                                        designers are
                                                        extraordinary productive
                                                        specialists and are
                                                        creative in solving all
                                                        assigned tasks.
                                                    </p>
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>Rally Reader</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        We chose   to
                                                        build our mobile app and
                                                        website. They were
                                                        fabulous, highly
                                                        professional partners.
                                                        Their work was
                                                        wonderfully original,
                                                        the account team was
                                                        always responsive to
                                                        feedback, and they
                                                        delivered every aspect
                                                        of the project on time
                                                        and on budget. We look
                                                        forward to working with
                                                        them on the next phase
                                                        of our product.
                                                    </p>
                                                </div>
                                            </blockquote>
                                        </div>
                                        <div class="cb-overview-carousel-item">
                                            <blockquote
                                                class="cb-overview-info"
                                                cite="https://maps.app.goo.gl/YGvPCzuMAjLyWXg7A"
                                            >
                                                <div class="cb-overview-author">
                                                    <div
                                                        class="cb-overview-author-line"
                                                    ></div>
                                                    <div
                                                        class="cb-overview-author-name"
                                                    >
                                                        <b>Nurse CE Club</b>
                                                    </div>
                                                </div>
                                                <div class="cb-overview-text">
                                                    <p>
                                                        We have worked with
                                                          for several
                                                        projects now including
                                                        both mobile and web
                                                        UX/UI designs. Stephan
                                                        and his team has been
                                                        great to work with and
                                                        we are really happy with
                                                        the process and the end
                                                        results/deliverables. We
                                                        will continue to work
                                                        with them on new
                                                        projects!
                                                    </p>
                                                </div>
                                                <div class="cb-overview-action">
                                                    <a
                                                        class="cb-btn cb-btn_cta -sm"
                                                        href="https://maps.app.goo.gl/YGvPCzuMAjLyWXg7A"
                                                        target="_blank"
                                                        rel="noopener"
                                                        ><span
                                                            class="cb-btn_cta-border"
                                                        ></span
                                                        ><span
                                                            class="cb-btn_cta-ripple"
                                                            ><span></span></span
                                                        ><span
                                                            class="cb-btn_cta-title"
                                                            ><span
                                                                data-text="See the interview"
                                                                >See the
                                                                interview</span
                                                            ></span
                                                        ></a
                                                    >
                                                </div>
                                            </blockquote>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <!-- Blade partial candidate: outro CTA end -->
@endsection



