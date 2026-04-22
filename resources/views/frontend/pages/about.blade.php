@extends('frontend.layouts.app')

@section('title', 'Company |  ')
@section('show_intouch', true)
@section('show_outro', true)

@section('content')
<section class="cb-tophead">
                <div class="cb-tophead-container -lg">
                    <div class="cb-tophead-title -lg">
                        <h1>
                            Creativity<br class="-gxs" />
                            meets technology
                        </h1>
                    </div>
                </div>
            </section>
            <section class="cb-preview">
                <div class="cb-preview-container -sm">
                    <div class="cb-preview-main -lg">
                        <div class="cb-preview-media">
                            <picture
                                ><img
                                    src="{{ asset('frontend/assets/about/screenshot/1.jpg') }}"
                                    alt=""
                            /></picture>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview" id="goal">
                <div class="cb-overview-content -rp">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h2>Our goal</h2>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p>
                                            From the moment our company was
                                            founded, we have helped our clients
                                            find exceptional solutions for their
                                            businesses, creating memorable
                                            brands and digital products. Our
                                            expertise grows with each year, and
                                            our accumulated experience empowers
                                            us to develop products exactly as
                                            they should be.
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
                                            <img
                                                src="{{ asset('frontend/assets/about/splitshow/3.jpg') }}"
                                                 srcset="
                                                    frontend/assets/about/splitshow/3%402x.jpg 2x
                                                "
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="cb-splitshow-col -right">
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview">
                                        <div class="cb-splitshow-preview-media">
                                            <img
                                                src="{{ asset('frontend/assets/about/splitshow/2.jpg') }}"
                                                 srcset="
                                                    frontend/assets/about/splitshow/2%402x.jpg 2x
                                                "
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview" id="advantage">
                <div class="cb-overview-content -ct">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                Simply put, we dare<br class="-gxs" />
                                what others don't
                            </h2>
                        </div>
                        <div class="cb-overview-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        Simply put, we dare<br class="-gxs" />
                                        what others don't
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p>
                                            We make things, and we're awesome at
                                            it.   is a tight-knit team of
                                            experts who are ready to tackle the
                                            most intricate puzzles when it comes
                                            to websites and mobile apps
                                            development. We love what we do and
                                            we bet on the success of each and
                                            every project we undertake.
                                        </p>
                                        <p>
                                            Mainstream? No, thanks. Because it's
                                            not just work, it's passion. It's
                                            not just clients, it's people. Every
                                            project we take on is important to
                                            us, and every client is a big deal.
                                            We take care of your projects, your
                                            deadlines, and your nerves no matter
                                            what, and thatâ€™s a promise.
                                        </p>
                                    </div>
                                </div>
                                <div class="cb-overview-counters">
                                    <div class="cb-overview-counter">
                                        <div class="cb-overview-counter-value">
                                            40
                                        </div>
                                        <div
                                            class="cb-overview-counter-currency"
                                        >
                                            +
                                        </div>
                                        <div class="cb-overview-counter-title">
                                            members
                                        </div>
                                    </div>
                                    <div class="cb-overview-counter">
                                        <div class="cb-overview-counter-value">
                                            300
                                        </div>
                                        <div
                                            class="cb-overview-counter-currency"
                                        >
                                            +
                                        </div>
                                        <div class="cb-overview-counter-title">
                                            completed projects
                                        </div>
                                    </div>
                                    <div class="cb-overview-counter">
                                        <div class="cb-overview-counter-value">
                                            15
                                        </div>
                                        <div
                                            class="cb-overview-counter-currency"
                                        >
                                            ï¿½years
                                        </div>
                                        <div class="cb-overview-counter-title">
                                            of experience
                                        </div>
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
                                    ><img
                                        src="{{ asset('frontend/assets/about/screenshot/2.jpg') }}"
                                        alt=""
                                /></picture>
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
                <div class="cb-preview-container -sm">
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
            <section class="cb-splitshow">
                <div class="cb-splitshow-content -ct">
                    <div class="cb-splitshow-container -lg">
                        <div class="cb-splitshow-items">
                            <div class="cb-splitshow-col -left">
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -sm">
                                        <div class="cb-splitshow-preview-media">
                                            <img
                                                src="{{ asset('frontend/assets/about/splitshow/5.jpg') }}"
                                                 srcset="
                                                    frontend/assets/about/splitshow/5%402x.jpg 2x
                                                "
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="cb-splitshow-col -right">
                                <div class="cb-splitshow-item">
                                    <div class="cb-splitshow-preview -sm">
                                        <div class="cb-splitshow-preview-media">
                                            <img
                                                src="{{ asset('frontend/assets/about/splitshow/6.jpg') }}"
                                                 srcset="
                                                    frontend/assets/about/splitshow/6%402x.jpg 2x
                                                "
                                                loading="lazy"
                                                alt=""
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-summary -inverse" id="benefits">
                <div class="cb-summary-fill -primary"></div>
                <div class="cb-summary-content">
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
                                            weâ€™re on it: creating logos,
                                            development, interface design prior
                                            to development, technical support,
                                            and marketing.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="cb-overview" id="history">
                <div class="cb-overview-content">
                    <div class="cb-overview-container -lg">
                        <div class="cb-overview-header">
                            <h2>
                                Get to know us,<br />
                                see what's up
                            </h2>
                        </div>
                        <div class="cb-overview-divider">
                            <div class="cb-divider"></div>
                        </div>
                        <div class="cb-overview-grid">
                            <div class="cb-overview-grid-col -left">
                                <div class="cb-overview-caption">
                                    <h3>
                                        Get to know us,<br />
                                        see what's up
                                    </h3>
                                </div>
                            </div>
                            <div class="cb-overview-grid-col -right">
                                <div class="cb-overview-info">
                                    <div class="cb-overview-text">
                                        <p>
                                            Two brothers, Roman and Dmitri,
                                            founded the company in 2010.
                                            Initially, we were a small boutique
                                            studio developing designs for sites
                                            and mobile applications.
                                        </p>
                                        <p>
                                            Today,   has grown to a
                                            full-cycle agency with attested
                                            design expertise. We are the
                                            Awwwards Agency of the Year, are in
                                            the TOP 10 design agencies according
                                            to the most popular design
                                            communities in the world, receive
                                            international awards for our
                                            exceptional products, work with
                                            large companies all over the world,
                                            teach our own design courses, and
                                            gladly share our expertise with you.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
@endsection



