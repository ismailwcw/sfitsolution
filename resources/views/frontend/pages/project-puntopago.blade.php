@extends('frontend.layouts.app')

@section('title', 'Punto Pago |   Projects')
@section('show_intouch', true)

@section('content')
<section class="cb-tophead">
                <div class="cb-tophead-container -lg">
                    <div class="cb-tophead-header"><h1>Punto Pago</h1></div>
                    <div class="cb-tophead-title">
                        <h2>
                            The First<br />
                            Super-App in<br />
                            Latin America
                        </h2>
                    </div>
                </div>
            </section>
            <section class="cb-preview">
                <div class="cb-preview-container -sm">
                    <div class="cb-preview-main -lg">
                        <div class="cb-preview-media">
                            <video
                                src="{{ asset('frontend/assets/projects/puntopago/main.mp4') }}"
                                autoplay=""
                                playsinline=""
                                loop=""
                                muted=""
                            ></video>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview" id="challenge">
                <div class="cb-overview-content -rp">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h2>The challenge</h2>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p>
                                            For several years weâ€™ve been
                                            helping Punto Pago explore new
                                            digital marketing niches. During
                                            this time they have worked their way
                                            from being a utility bills payment
                                            service to launching a superapp as
                                            well as a whole Punto Pago ecosystem
                                            with bank cards, loans, payments and
                                            a marketplace.
                                        </p>
                                        <p>
                                            Launching the product helped
                                            increase average revenue per user by
                                            growing the size of the basket of
                                            consumer goods. Punto Pago provides
                                            multiple services, including
                                            payments, spending's control and
                                            fast delivery marketplace. A lot of
                                            services into an instant place that
                                            give you access to a range of useful
                                            services just in one tap.
                                        </p>
                                    </div>
                                    <div class="cb-overview-links">
                                        <a
                                            class="cb-overview-link"
                                            href="https://www.puntopago.net/"
                                            rel="noopener"
                                            target="_blank"
                                            ><span>Launch project</span></a
                                        ><a
                                            class="cb-overview-link"
                                            href="https://apps.apple.com/app/punto-pago/id1415876448"
                                            rel="noopener"
                                            target="_blank"
                                            ><span>App store</span></a
                                        ><a
                                            class="cb-overview-link"
                                            href="https://play.google.com/store/apps/details?id=com.puntopago.puntopagoapp&hl=es_CL"
                                            rel="noopener"
                                            target="_blank"
                                            ><span>Google Play</span></a
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-preview">
                <div class="cb-preview-content -cp">
                    <div class="cb-preview-container -sm">
                        <div class="cb-preview-main">
                            <div class="cb-preview-media">
                                <picture
                                    ><source
                                        srcset="
                                            frontend/assets/projects/puntopago/screenshot/1.jpg,
                                            frontend/assets/projects/puntopago/screenshot/1%401.5x.jpg 1.5x
                                        "
                                        media="(min-width:1600px)" />
                                    <img
                                        src="{{ asset('frontend/assets/projects/puntopago/screenshot/1.jpg') }}"
                                        loading="lazy"
                                        alt=""
                                /></picture>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-preview">
                <div class="cb-preview-content -mt -cb">
                    <div class="cb-preview-container -sm">
                        <div class="cb-preview-main">
                            <div class="cb-preview-media">
                                <picture
                                    ><source
                                        srcset="
                                            frontend/assets/projects/puntopago/screenshot/2.jpg,
                                            frontend/assets/projects/puntopago/screenshot/2%401.5x.jpg 1.5x
                                        "
                                        media="(min-width:1600px)" />
                                    <img
                                        src="{{ asset('frontend/assets/projects/puntopago/screenshot/2.jpg') }}"
                                        loading="lazy"
                                        alt=""
                                /></picture>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview">
                <div class="cb-overview-content -rb">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                Product goals<br class="-gxs" />
                                and objectives
                            </h2>
                        </div>
                        <div class="cb-overview-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        Product goals<br class="-gxs" />
                                        and objectives
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p>
                                            Our initial task was a full
                                            rebranding and creating a mobile app
                                            with an average load of 500k users
                                            per day. Punto Pago required a new
                                            strategy as they were moving towards
                                            being a multifunctional app. Users
                                            needed to be able to check their
                                            account status and make a payment at
                                            any time. The mobile app made it
                                            possible identifying the existing
                                            clients as well as attracting new
                                            ones.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-splitshow">
                <div class="cb-splitshow-content -ct">
                    <div class="cb-splitshow-container -lg">
                        <div class="cb-splitshow-items">
                            <div class="cb-splitshow-col -left">
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -sm">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/1.png') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/1%402x.png 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                    <div class="cb-splitshow-caption">
                                        Complete brand overhaul and development
                                        of a new strategy
                                    </div>
                                </div>
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -sm">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/2.jpg') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/2%402x.jpg 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                </div>
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -lg">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/3.jpg') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/3%402x.jpg 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="cb-splitshow-col -right">
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -lg">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/4.png') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/4%402x.png 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                    <div class="cb-splitshow-caption">
                                        Redesigning terminals for paying bills
                                        in stores, business centers, and hotels
                                    </div>
                                </div>
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -sm">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/5.jpg') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/5%402x.jpg 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview">
                <div class="cb-overview-content -ct -rb">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                Multi-service platform<br class="-gxs" />
                                and fintech app
                            </h2>
                        </div>
                        <div class="cb-overview-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        Punto Pago is not just<br
                                            class="-gxs"
                                        />
                                        an app
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p>
                                            Punto Pago provides multiple
                                            services, including payments,
                                            spendings control and fast delivery
                                            marketplace. We have explored the
                                            best scaling options considering
                                            growth and focused on not just
                                            consumer numbers, but transaction
                                            numbers.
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
                                <picture
                                    ><source
                                        srcset="
                                            frontend/assets/projects/puntopago/screenshot/3.jpg,
                                            frontend/assets/projects/puntopago/screenshot/3%401.5x.jpg 1.5x
                                        "
                                        media="(min-width:1600px)" />
                                    <img
                                        src="{{ asset('frontend/assets/projects/puntopago/screenshot/3.jpg') }}"
                                        loading="lazy"
                                        alt=""
                                /></picture>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview">
                <div class="cb-overview-content -ct -rb">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                Development app<br class="-gxs" />
                                for iOS and Android
                            </h2>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-preview">
                <div class="cb-preview-container -sm">
                    <div class="cb-preview-main -lg">
                        <div class="cb-preview-media">
                            <picture
                                ><source
                                    srcset="
                                        frontend/assets/projects/puntopago/screenshot/4.jpg,
                                        frontend/assets/projects/puntopago/screenshot/4%401.5x.jpg 1.5x
                                    "
                                    media="(min-width:1600px)" />
                                <img
                                    src="{{ asset('frontend/assets/projects/puntopago/screenshot/4.jpg') }}"
                                    loading="lazy"
                                    alt=""
                            /></picture>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-splitshow">
                <div class="cb-splitshow-content">
                    <div class="cb-splitshow-container -lg">
                        <div class="cb-splitshow-items">
                            <div class="cb-splitshow-col -left">
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -lg">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/6.jpg') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/6%402x.jpg 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                    <div class="cb-splitshow-caption">
                                        In-app shopping: wide range of products;
                                        delivery to the door; promo codes and
                                        cashback
                                    </div>
                                </div>
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -sm">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/7.jpg') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/7%402x.jpg 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                </div>
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -sm">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/8.jpg') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/8%402x.jpg 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                    <div class="cb-splitshow-caption">
                                        Making online bills payments using bank
                                        cards (internet acquiring)
                                    </div>
                                </div>
                            </div>
                            <div class="cb-splitshow-col -right">
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -lg">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/9.jpg') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/9%402x.jpg 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                    <div class="cb-splitshow-caption">
                                        Design of a physical and virtual card
                                    </div>
                                </div>
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -sm">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/10.jpg') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/10%402x.jpg 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                </div>
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -sm">
                                        <div class="cb-splitshow-preview-media">
                                            <picture
                                                ><img
                                                    src="{{ asset('frontend/assets/projects/puntopago/splitshow/11.jpg') }}"
                                                    srcset="
                                                        frontend/assets/projects/puntopago/splitshow/11%402x.jpg 2x
                                                    "
                                                    loading="lazy"
                                                    alt=""
                                            /></picture>
                                        </div>
                                    </div>
                                    <div class="cb-splitshow-caption">
                                        Seeing the details of bills payments in
                                        the mobile app
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview">
                <div class="cb-overview-content -ct -rb">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                Control panel<br class="-gxs" />
                                for merchants
                            </h2>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-preview">
                <div class="cb-preview-container -sm">
                    <div class="cb-preview-main -lg">
                        <div class="cb-preview-media">
                            <picture
                                ><source
                                    srcset="
                                        frontend/assets/projects/puntopago/screenshot/5.jpg,
                                        frontend/assets/projects/puntopago/screenshot/5%401.5x.jpg 1.5x
                                    "
                                    media="(min-width:1600px)" />
                                <img
                                    src="{{ asset('frontend/assets/projects/puntopago/screenshot/5.jpg') }}"
                                    loading="lazy"
                                    alt=""
                            /></picture>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview">
                <div class="cb-overview-content -rb">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                Analysis and ASO<br class="-gxs" />
                                strategy
                            </h2>
                        </div>
                        <div class="cb-overview-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        Analysis and ASO<br class="-gxs" />
                                        strategy
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p>
                                            Our marketing team accomplished
                                            great things for Punto Pago. We
                                            analyzed the competitor ASO index,
                                            put together a killer strategy and
                                            plan for promoting the app,
                                            collected a semantic core based on
                                            competing products in Panama,
                                            composed texts and descriptions with
                                            subsequent A/B tests, placed
                                            comments with integrated keywords on
                                            Google Play and Apple Store,
                                            optimized the application page in
                                            stores, implemented Facebook SDK and
                                            Firebase analytics, completed split
                                            testing of Punto Pagoâ€™s
                                            advertising offers, launched
                                            advertising campaigns with optimized
                                            app installation, monitored delivery
                                            and key word filtration, and tested
                                            and implemented push notifications
                                            per promotion with increased
                                            cashback. Whew!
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
                                    src="{{ asset('frontend/assets/projects/puntopago/screenshot/6.mp4') }}"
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
            <section class="cb-overview">
                <div class="cb-overview-content -cp">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        Feedback<br class="-gxs" />
                                        from client
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <blockquote
                                    class="cb-overview-info"
                                    cite="https://goo.gl/maps/8GwhtiBsHrfTmiNA7"
                                >
                                    <div class="cb-overview-author">
                                        <div
                                            class="cb-overview-author-line"
                                        ></div>
                                        <div class="cb-overview-author-name">
                                            <b>Andrey Gorsky</b>, CEO
                                        </div>
                                    </div>
                                    <div class="cb-overview-text">
                                        <p>
                                            It was pleasure to work with
                                             , we developed App together
                                            that has 4.8 rating in store and
                                            more than 100 000 installs. My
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
                                            ><span class="cb-btn_cta-ripple"
                                                ><span></span></span
                                            ><span class="cb-btn_cta-title"
                                                ><span
                                                    data-text="See the interview"
                                                    >See the interview</span
                                                ></span
                                            ></a
                                        >
                                    </div>
                                </blockquote>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-nextcase">
                <div class="cb-nextcase-content">
                    <a
                        class="cb-nextcase-reel"
                        href="{{ route('projects') }}"
                        data-cursor="-media-lg"
                        data-cursor-video="/frontend/assets/projects/kzero/cover.mp4"
                        aria-label="Open the next project: Kelvin Zero"
                        ><div class="cb-nextcase-reel-items">
                            <div class="cb-nextcase-reel-item">
                                Next project
                            </div>
                            <div class="cb-nextcase-reel-item">
                                <em>Next project</em>
                            </div>
                        </div></a
                    >
                </div>
            </section>
        <!-- Blade partial candidate: outro CTA end -->
@endsection



