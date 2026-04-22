@extends('frontend.layouts.app')

@section('title', 'How to Make UI/UX website // Frontend development |   Blog')
@section('show_intouch', true)
@section('show_outro', true)

@section('content')
<article class="cb-article">
                <div class="cb-article-container">
                    <div class="cb-article-details">
                        <div class="cb-article-detail -category">
                            Design Course
                        </div>
                        <time
                            class="cb-article-detail -date"
                            datetime="2024-10-23"
                            >10/23/2024</time
                        >
                    </div>
                    <div class="cb-article-header">
                        <h1>
                            How to Make UI/UX website // Frontend development
                        </h1>
                    </div>
                    <div class="cb-article-brief">
                        <p>
                            This master class will look into the UX / UI design
                            of the next award-winning website. You will know
                            what we aimed at, how the design concept was
                            created, and the difficulties we had during
                            development.
                        </p>
                    </div>
                    <div class="cb-article-poster">
                        <video
                            src="{{ asset('frontend/assets/uploads/510e23b262fc30b29db75c2b4bdfd04e_1e36b98cb1.mp4') }}"
                            autoplay=""
                            playsinline=""
                            loop=""
                            muted=""
                        ></video>
                    </div>
                    <div class="cb-article-grid">
                        <div class="cb-article-grid-col -left">
                            <div class="cb-article-text">
                                <p>
                                    This master class will look into the UX / UI
                                    design of the next award-winning website.
                                    You will know what we aimed at, how the
                                    design concept was created, and the
                                    difficulties we had during development.
                                </p>
                                <p>
                                    The task seemed quite trivial - client's
                                    site had become outdated, so agencyâ€™s main
                                    mission was to redesign it. But, not just a
                                    redesign was needed here, but a complete
                                    rebranding, a new corporate identity, and a
                                    fresh look at the Potion product. Potion is
                                    a simple but effective sales tool for
                                    increasing conversions from cold leads and
                                    emails.
                                </p>
                                <p>
                                    As for the development itself, it is based
                                    on the lightweight Bona library (ex
                                    Evolve.js).
                                </p>
                                <p>
                                    We have been using an excellent and
                                    productive solution from GreenSock as an
                                    animation platform for several years. This
                                    library covers almost all cases with
                                    animations on our projects. It allows you to
                                    easily and quickly describe any animation in
                                    the form of a timeline, and use the
                                    ScrollTrigger plugin to bind it to the
                                    scroll. To organise smooth scrolling in the
                                    browser window, we use the SmoothScrollbar
                                    library, and a special plugin is used to
                                    connect it with ScrollTrigger.
                                </p>
                                <p>
                                    When creating the cursor effect, we used our
                                    previously announced Mouse Follower library.
                                </p>
                                <p>
                                    The most difficult task was to make falling
                                    stickers with text in the testimonials
                                    section, which should have physical
                                    properties and respond to the user's mouse
                                    cursor. The 2D physics engine Matter.js was
                                    chosen to solve this problem. The engine
                                    itself calculated only the physical
                                    parameters. And getting the coordinates and
                                    angles of these blocks was done using
                                    HTML/CSS.
                                </p>
                                <figure class="media">
                                    <div
                                        class="cb-embedded"
                                        data-src="https://www.youtube.com/embed/efmJEzT5G1A?autoplay=1"
                                    >
                                        <div
                                            class="cb-embedded-play"
                                            title="Play video"
                                        ></div>
                                        <img
                                            src="../../../img.youtube.com/vi/efmJEzT5G1A/maxresdefault.jpg"
                                            loading="lazy"
                                            alt="How to Make UI/UX website // Frontend development YouTube Video"
                                        />
                                    </div>
                                </figure>
                            </div>
                        </div>
                        <div class="cb-article-grid-col -right">
                            <aside class="cb-article-aside">
                                <div class="cb-article-title">Share</div>
                                <div class="cb-article-socials">
                                    <div class="cb-article-social">
                                        <button
                                            class="cb-btn cb-btn_round -sm -inverse"
                                            data-clipboard-copy="https:// .co/blog/how-make-ui-ux-website-development/"
                                            title="Copy link"
                                        >
                                            <span class="cb-btn_round-icon"
                                                ><svg
                                                    class="cb-svgsprite -link"
                                                >
                                                    <use
                                                        xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#link') }}"
                                                    ></use></svg></span
                                            ><span class="cb-btn_round-alt"
                                                ><span class="cb-btn_round-icon"
                                                    ><svg
                                                        class="cb-svgsprite -check"
                                                        style="
                                                            stroke-width: 3px;
                                                        "
                                                    >
                                                        <use
                                                            xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#check') }}"
                                                        ></use></svg></span
                                            ></span>
                                        </button>
                                    </div>
                                    <div class="cb-article-social">
                                        <a
                                            class="cb-btn cb-btn_round -sm -inverse"
                                            href="https://www.facebook.com/sharer/sharer.php?u=https:// .co/blog/how-make-ui-ux-website-development/"
                                            target="_blank"
                                            rel="nofollow noopener"
                                            title="Share post on Facebook"
                                            ><span class="cb-btn_round-icon"
                                                ><svg
                                                    class="cb-svgsprite -facebook"
                                                    style="
                                                        font-size: 1.22em;
                                                        top: 0;
                                                    "
                                                >
                                                    <use
                                                        xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#facebook') }}"
                                                    ></use></svg></span
                                        ></a>
                                    </div>
                                    <div class="cb-article-social">
                                        <a
                                            class="cb-btn cb-btn_round -sm -inverse"
                                            href="https://www.linkedin.com/sharing/share-offsite/?url=https:// .co/blog/how-make-ui-ux-website-development/"
                                            target="_blank"
                                            rel="nofollow noopener"
                                            title="Share post on LinkedIn"
                                            ><span class="cb-btn_round-icon"
                                                ><svg
                                                    class="cb-svgsprite -linkedin"
                                                >
                                                    <use
                                                        xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#linkedin') }}"
                                                    ></use></svg></span
                                        ></a>
                                    </div>
                                    <div class="cb-article-social">
                                        <a
                                            class="cb-btn cb-btn_round -sm -inverse"
                                            href="https://twitter.com/intent/tweet?url=https:// .co/blog/how-make-ui-ux-website-development/"
                                            target="_blank"
                                            rel="nofollow noopener"
                                            title="Share post on X (Twitter)"
                                            ><span class="cb-btn_round-icon"
                                                ><svg
                                                    class="cb-svgsprite -twitter"
                                                >
                                                    <use
                                                        xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#twitter') }}"
                                                    ></use></svg></span
                                        ></a>
                                    </div>
                                </div>
                                <div class="cb-article-title">
                                    Related Posts
                                </div>
                                <div class="cb-article-entries">
                                    <div class="cb-article-entry">
                                        <a class="cb-entry -xs" href="{{ route('blog') }}"
                                            ><div class="cb-entry-grid">
                                                <div class="cb-entry-grid-col">
                                                    <div
                                                        class="cb-entry-thumbnail"
                                                    >
                                                        <picture
                                                            ><img
                                                                src="{{ asset('frontend/assets/uploads/6168abe4c24385ac03eb2cae4e1c9b0f_ba000eb302_w1080.webp') }}"
                                                                loading="lazy"
                                                                alt="Liquid Transition in After Effects"
                                                        /></picture>
                                                    </div>
                                                </div>
                                                <div class="cb-entry-grid-col">
                                                    <div class="cb-entry-title">
                                                        Liquid Transition in
                                                        After Effects
                                                    </div>
                                                </div>
                                            </div></a
                                        >
                                    </div>
                                    <div class="cb-article-entry">
                                        <a class="cb-entry -xs" href="{{ route('blog') }}"
                                            ><div class="cb-entry-grid">
                                                <div class="cb-entry-grid-col">
                                                    <div
                                                        class="cb-entry-thumbnail"
                                                    >
                                                        <picture
                                                            ><img
                                                                src="{{ asset('frontend/assets/uploads/3af505c0c65cb471dd781d6986de48b6_8c14690d43_w1080.webp') }}"
                                                                loading="lazy"
                                                                alt="Dynamic 3D Sphere in Cinema 4D"
                                                        /></picture>
                                                    </div>
                                                </div>
                                                <div class="cb-entry-grid-col">
                                                    <div class="cb-entry-title">
                                                        Dynamic 3D Sphere in
                                                        Cinema 4D
                                                    </div>
                                                </div>
                                            </div></a
                                        >
                                    </div>
                                    <div class="cb-article-entry">
                                        <a class="cb-entry -xs" href="{{ route('blog') }}"
                                            ><div class="cb-entry-grid">
                                                <div class="cb-entry-grid-col">
                                                    <div
                                                        class="cb-entry-thumbnail"
                                                    >
                                                        <picture
                                                            ><img
                                                                src="{{ asset('frontend/assets/uploads/a8516f28f015a636b825d54994347688_bc3b2ea855_w1080.webp') }}"
                                                                loading="lazy"
                                                                alt="Ordering Balloon Bouquets UI Design and Animation"
                                                        /></picture>
                                                    </div>
                                                </div>
                                                <div class="cb-entry-grid-col">
                                                    <div class="cb-entry-title">
                                                        Ordering Balloon
                                                        Bouquets UI Design and
                                                        Animation
                                                    </div>
                                                </div>
                                            </div></a
                                        >
                                    </div>
                                </div>
                            </aside>
                        </div>
                    </div>
                </div>
            </article>
@endsection



