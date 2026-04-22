@extends('frontend.layouts.app')

@section('title', $pageSettings->title ?? 'Home')
@section('show_intouch', true)
@section('show_outro', true)

@section('content')
            <section class="cb-tophead">
                <div class="cb-tophead-container -lg">
                    <div class="cb-tophead-title">
                        <h1>Design agency focused on AI-driven products</h1>
                    </div>
                    <div class="cb-tophead-text">
                        <p>
                              is a digital design and technology partner
                            focused on smart interactions, delightful UX, and
                            cutting-edge AI solutions.
                        </p>
                    </div>
                </div>
            </section>
            <section class="cb-preview" data-cursor="-inverse" id="showreel">
                <div class="cb-preview-container -sm">
                    <div
                        class="cb-preview-main -lg"
                        data-modal-open="#modal-showreel"
                        data-cursor-icon="play"
                    >
                        <div class="cb-preview-media">
                            <video
                                preload="auto"
                                autoplay=""
                                playsinline=""
                                loop=""
                                muted=""
                            >
                                <source
                                    src="{{ asset('frontend/assets/showreel/short.mp4') }}"
                                    media="(min-width:768px)"
                                />
                                <source src="{{ asset('frontend/assets/showreel/short-sm.mp4') }}" />
                            </video>
                        </div>
                    </div>
                </div>
            </section>
            <div class="cb-modal cb-modal_box" id="modal-showreel">
                <div
                    class="cb-modal_box-backdrop"
                    data-modal-close=""
                    data-cursor-icon="times"
                ></div>
                <div class="cb-modal_box-dialog -full" data-modal-dialog="">
                    <div class="cb-modal_box-embedded">
                        <video preload="none" loop="" playsinline="">
                            <source
                                src="{{ asset('frontend/assets/showreel/full-1440-60.mp4') }}"
                                media="(min-width:1200px)"
                            />
                            <source src="{{ asset('frontend/assets/showreel/full-1080-60.mp4') }}" />
                        </video>
                    </div>
                </div>
            </div>
            <section class="cb-summary" id="about">
                <div class="cb-summary-content -rt">
                    <div class="cb-summary-container -lg">
                        <div class="cb-summary-grid -middle">
                            <div class="cb-summary-grid-col -left -gsm">
                                <div class="cb-summary-figure">
                                    <div class="cb-summary-figure-media">
                                        <video
                                            preload="auto"
                                            autoplay=""
                                            playsinline=""
                                            loop=""
                                            muted=""
                                        >
                                            <source
                                                src="{{ asset('frontend/assets/home/summary/2.mp4') }}"
                                                media="(min-width:768px)"
                                            />
                                            <source src="//:0" />
                                        </video>
                                    </div>
                                </div>
                            </div>
                            <div class="cb-summary-grid-col -right">
                                <div class="cb-summary-brief">
                                    <p>
                                        Since 2010, we have been helping our
                                        clients find exceptional solutions for
                                        their businesses, creating memorable
                                        websites and digital products.
                                    </p>
                                    <p>
                                          doesn't do cookie-cutter
                                        solutions and we build products exactly
                                        as they were during the design phase, no
                                        short cuts or simplifications.
                                    </p>
                                </div>
                                <div class="cb-summary-action">
                                    <a
                                        class="cb-btn cb-btn_cta -afull"
                                        href="{{ route('services') }}"
                                        ><span class="cb-btn_cta-border"></span
                                        ><span class="cb-btn_cta-ripple"
                                            ><span></span></span
                                        ><span class="cb-btn_cta-title"
                                            ><span data-text="What we do"
                                                >What we do</span
                                            ></span
                                        ></a
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-summary -inverse" data-cursor="-inverse" id="featured">
                <div class="cb-summary-fill -top -primary"></div>
                <div class="cb-summary-content -rt">
                    <div class="cb-summary-container -lg">
                        <div class="cb-summary-header">
                            <h2>Featured projects</h2>
                        </div>
                        <div class="cb-summary-cards">
                            <div class="cb-summary-col">
                                <div class="cb-summary-card">
                                    <a
                                        class="cb-card"
                                        href="{{ route('projects.puntopago') }}"
                                        data-cursor-text="Explore"
                                        ><div class="cb-card-preview -">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/projects/puntopago/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/puntopago/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="The First Super-App in Latin America"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/puntopago/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>Punto Pago</b> â€“ The First
                                            Super-App in Latin America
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
                                                        src="{{ asset('frontend/assets/projects/daoway/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/daoway/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="Astrology planner app: plan, achieve, thrive"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/daoway/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>DaoWay</b> â€“ Astrology planner
                                            app: plan, achieve, thrive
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
                                                        src="{{ asset('frontend/assets/projects/qvino/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/qvino/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="Wine marketplace with interactive learning"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/qvino/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>Qvino</b> â€“ Wine marketplace
                                            with interactive learning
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
                                                        src="{{ asset('frontend/assets/projects/cisco/cover.jpg') }}"
                                                        srcset="
                                                            frontend/assets/projects/cisco/cover%402x.jpg 2x
                                                        "
                                                        loading="lazy"
                                                        alt="Cloud based network management"
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/projects/cisco/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-caption">
                                            <b>Cisco</b> â€“ Cloud based network
                                            management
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
                        </div>
                        <div class="cb-summary-more -center">
                            <a
                                class="cb-btn cb-btn_cta -afull -inverse"
                                href="{{ route('projects') }}"
                                ><span class="cb-btn_cta-border"></span
                                ><span class="cb-btn_cta-ripple"
                                    ><span></span></span
                                ><span class="cb-btn_cta-title"
                                    ><span data-text="View all projects"
                                        >View all projects</span
                                    ></span
                                ></a
                            >
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-summary" id="services">
                <div class="cb-summary-fill -top"></div>
                <div class="cb-summary-content -rt">
                    <div class="cb-summary-container -lg">
                        <div class="cb-summary-header">
                            <h2>Our services</h2>
                        </div>
                        <div class="cb-summary-cards -reverse">
                            <div class="cb-summary-col">
                                <div class="cb-summary-card">
                                    <div class="cb-summary-text">
                                        <p>
                                            From motion design to AI-powered
                                            products â€” we design and build
                                            interfaces for the future.
                                        </p>
                                    </div>
                                </div>
                                <div class="cb-summary-card">
                                    <div class="cb-card">
                                        <div class="cb-card-preview">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/services/branding/cover.png') }}"
                                                        srcset="
                                                            frontend/assets/services/branding/cover%402x.png 2x
                                                        "
                                                        loading="lazy"
                                                        alt=""
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/services/branding/cover_3.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-title">
                                            Brand Identity
                                        </div>
                                        <div class="cb-card-text">
                                            <p>
                                                Strategic design that positions
                                                AI products for trust and
                                                clarity.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="cb-summary-col">
                                <div class="cb-summary-card">
                                    <div class="cb-card">
                                        <div class="cb-card-preview -sm">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/services/design/cover.png') }}"
                                                        srcset="
                                                            frontend/assets/services/design/cover%402x.png 2x
                                                        "
                                                        loading="lazy"
                                                        alt=""
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/services/design/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-title">
                                            AI-enhanced UX/UI design
                                        </div>
                                        <div class="cb-card-text">
                                            <p>
                                                Interfaces that adapt, predict,
                                                and respond intelligently.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="cb-summary-card">
                                    <div class="cb-card">
                                        <div class="cb-card-preview -sm">
                                            <div
                                                class="cb-card-preview-media -image"
                                            >
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/services/development/cover.png') }}"
                                                        srcset="
                                                            frontend/assets/services/development/cover%402x.png 2x
                                                        "
                                                        loading="lazy"
                                                        alt=""
                                                /></picture>
                                            </div>
                                            <div
                                                class="cb-card-preview-media -video"
                                            >
                                                <video
                                                    src="{{ asset('frontend/assets/services/development/cover.mp4') }}"
                                                    preload="none"
                                                    playsinline=""
                                                    loop=""
                                                    muted=""
                                                ></video>
                                            </div>
                                        </div>
                                        <div class="cb-card-title">
                                            Custom development
                                        </div>
                                        <div class="cb-card-text">
                                            <p>
                                                Frontend + backend + AI
                                                integrations â€” built for
                                                performance and scalability.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="cb-summary-more -center">
                            <a
                                class="cb-btn cb-btn_cta -afull"
                                href="{{ route('services') }}"
                                ><span class="cb-btn_cta-border"></span
                                ><span class="cb-btn_cta-ripple"
                                    ><span></span></span
                                ><span class="cb-btn_cta-title"
                                    ><span data-text="View all services"
                                        >View all services</span
                                    ></span
                                ></a
                            >
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-summary -inverse" data-cursor="-inverse" id="blog">
                <div class="cb-summary-fill -top -inverse"></div>
                <div class="cb-summary-content -rt">
                    <div class="cb-summary-container -lg">
                        <div class="cb-summary-header"><h2>Blog</h2></div>
                        <div class="cb-summary-entries">
                            <div class="cb-summary-entry">
                                <a
                                    class="cb-entry"
                                    href="{{ route('blog.how-make-ui-ux-website-development') }}"
                                    ><div class="cb-entry-grid">
                                        <div class="cb-entry-grid-col">
                                            <div class="cb-entry-thumbnail">
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/uploads/54299d9789b57642a5b0bd39efb37175_03a4f580f1_w1080.webp') }}"
                                                        loading="lazy"
                                                        alt="How to Make UI/UX website // Frontend development"
                                                /></picture>
                                            </div>
                                        </div>
                                        <div class="cb-entry-grid-col">
                                            <div class="cb-entry-category">
                                                Design Course
                                            </div>
                                            <div class="cb-entry-title">
                                                How to Make UI/UX website //
                                                Frontend development
                                            </div>
                                            <div class="cb-entry-date">
                                                10/23/2024
                                            </div>
                                        </div>
                                    </div></a
                                >
                            </div>
                            <div class="cb-summary-entry">
                                <a class="cb-entry" href="{{ route('blog') }}"
                                    ><div class="cb-entry-grid">
                                        <div class="cb-entry-grid-col">
                                            <div class="cb-entry-thumbnail">
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/uploads/0dc60d465222db37738a6e2222207dce_0175db0d83_w1080.webp') }}"
                                                        loading="lazy"
                                                        alt="How to Cook an Emotional Site // Web Development"
                                                /></picture>
                                            </div>
                                        </div>
                                        <div class="cb-entry-grid-col">
                                            <div class="cb-entry-category">
                                                Design Course
                                            </div>
                                            <div class="cb-entry-title">
                                                How to Cook an Emotional Site //
                                                Web Development
                                            </div>
                                            <div class="cb-entry-date">
                                                10/21/2024
                                            </div>
                                        </div>
                                    </div></a
                                >
                            </div>
                            <div class="cb-summary-entry">
                                <a class="cb-entry" href="{{ route('blog') }}"
                                    ><div class="cb-entry-grid">
                                        <div class="cb-entry-grid-col">
                                            <div class="cb-entry-thumbnail">
                                                <picture
                                                    ><img
                                                        src="{{ asset('frontend/assets/uploads/016aefcc0949accfcd0c31034dec17d6_d25cd7a401_w1080.webp') }}"
                                                        loading="lazy"
                                                        alt="  Mouse Follower"
                                                /></picture>
                                            </div>
                                        </div>
                                        <div class="cb-entry-grid-col">
                                            <div class="cb-entry-category">
                                                Dev Source
                                            </div>
                                            <div class="cb-entry-title">
                                                  Mouse Follower
                                            </div>
                                            <div class="cb-entry-date">
                                                4/11/2022
                                            </div>
                                        </div>
                                    </div></a
                                >
                            </div>
                        </div>
                        <div class="cb-summary-more">
                            <a
                                class="cb-btn cb-btn_cta -afull -inverse"
                                href="{{ route('blog') }}"
                                ><span class="cb-btn_cta-border"></span
                                ><span class="cb-btn_cta-ripple"
                                    ><span></span></span
                                ><span class="cb-btn_cta-title"
                                    ><span data-text="Visit our blog"
                                        >Visit our blog</span
                                    ></span
                                ></a
                            >
                        </div>
                    </div>
                </div>
            </section>
@endsection



