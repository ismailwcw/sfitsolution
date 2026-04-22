@extends('frontend.layouts.app')

@section('title', 'Blog |  ')
@section('show_intouch', true)
@section('show_outro', true)

@section('content')
<section class="cb-entrylist">
            <div class="cb-entrylist-container">
                <div class="cb-entrylist-header">
                    <h1>Blog</h1>
                </div>
                <div class="cb-entrylist-text">
                    <p>News and insights on all things design by  .</p>
                </div>
                <div class="cb-entrylist-filters"><a class="cb-entrylist-filter -active" data-filter-id="all"><span
                            class="cb-entrylist-filter-title"><span data-text="All Posts">All Posts</span></span></a><a
                        class="cb-entrylist-filter" data-filter-id="design-courses"><span
                            class="cb-entrylist-filter-title"><span data-text="Design Course">Design
                                Course</span></span></a><a class="cb-entrylist-filter"
                        data-filter-id="design-tips"><span class="cb-entrylist-filter-title"><span
                                data-text="Design Tips">Design Tips</span></span></a><a class="cb-entrylist-filter"
                        data-filter-id="dev-sources"><span class="cb-entrylist-filter-title"><span
                                data-text="Dev Source">Dev Source</span></span></a></div>
                <div class="cb-entrylist-items">
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog.how-make-ui-ux-website-development') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/54299d9789b57642a5b0bd39efb37175_03a4f580f1_w1080.webp') }}"
                                        loading="lazy" alt="How to Make UI/UX website // Frontend development">
                                </picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">How to Make UI/UX website // Frontend development</div>
                            <div class="cb-entry-date">10/23/2024</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/0dc60d465222db37738a6e2222207dce_0175db0d83_w1080.webp') }}"
                                        loading="lazy" alt="How to Cook an Emotional Site // Web Development"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">How to Cook an Emotional Site // Web Development</div>
                            <div class="cb-entry-date">10/21/2024</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/016aefcc0949accfcd0c31034dec17d6_d25cd7a401_w1080.webp') }}"
                                        loading="lazy" alt="  Mouse Follower"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">  Mouse Follower</div>
                            <div class="cb-entry-date">4/11/2022</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/fc47b4ffd30cda6aee8bedeba56b1592_753256d057_w1080.webp') }}"
                                        loading="lazy" alt="How to Make Epic Website // Frontend Development"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">How to Make Epic Website // Frontend Development</div>
                            <div class="cb-entry-date">3/1/2022</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/77461a747c7cc7b1455dfa51dc92e91e_051602dac7_w1080.webp') }}"
                                        loading="lazy" alt="Making Switch with SVG Distortion Effect"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">Making Switch with SVG Distortion Effect</div>
                            <div class="cb-entry-date">12/13/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/24695b7cf9743c5a6eccdc266d463738_6d8c3d7052_w1080.webp') }}"
                                        loading="lazy" alt="Liquid Navigation in After Effects"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Liquid Navigation in After Effects</div>
                            <div class="cb-entry-date">12/1/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-tips"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/7f4850f9811eb63332f1df6c48db0b65_ecc1f5bc6e_w1080.webp') }}"
                                        loading="lazy" alt="UI/UX Design Tips / Volume 9"></picture>
                            </div>
                            <div class="cb-entry-category">Design Tips</div>
                            <div class="cb-entry-title">UI/UX Design Tips / Volume 9</div>
                            <div class="cb-entry-date">11/16/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/01766875a3310148382f688ac5efc17b_312689010f_w1080.webp') }}"
                                        loading="lazy" alt="How to Prepare Your Design Portfolio on Behance"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">How to Prepare Your Design Portfolio on Behance</div>
                            <div class="cb-entry-date">9/1/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-tips"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/42afa4ddc89294a7d37c04c103748025_09aec32683_w1080.webp') }}"
                                        loading="lazy" alt="UI/UX Design Tips / Volume 7"></picture>
                            </div>
                            <div class="cb-entry-category">Design Tips</div>
                            <div class="cb-entry-title">UI/UX Design Tips / Volume 7</div>
                            <div class="cb-entry-date">7/15/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/6168abe4c24385ac03eb2cae4e1c9b0f_ba000eb302_w1080.webp') }}"
                                        loading="lazy" alt="Liquid Transition in After Effects"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Liquid Transition in After Effects</div>
                            <div class="cb-entry-date">7/2/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/201ccec89bef968c786826f1da878c0c_bfdee32f9b_w1080.webp') }}"
                                        loading="lazy" alt="Dynamic Marquee JS Effect"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">Dynamic Marquee JS Effect</div>
                            <div class="cb-entry-date">7/2/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/ce2c43d7ced28b395d15e3b0aa0a2f77_2bcf21571e_w1080.webp') }}"
                                        loading="lazy" alt="  Particles (JS Library)"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">  Particles (JS Library)</div>
                            <div class="cb-entry-date">6/7/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/5884979240c41338a3596a5b93f0166c_ec663d8321_w1080.webp') }}"
                                        loading="lazy" alt="  Frontend Boilerplate"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">  Frontend Boilerplate</div>
                            <div class="cb-entry-date">6/7/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/8625f955c5e52b0d1a0fdbf356989f64_95fda3c27f_w1080.webp') }}"
                                        loading="lazy" alt="Header Hover Inspirations with JS Examples"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">Header Hover Inspirations with JS Examples</div>
                            <div class="cb-entry-date">6/7/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/dbad58e6d370736fb98b497ea601f1aa_3e12a5cfdf_w1080.webp') }}"
                                        loading="lazy" alt="Make Transparent MP4 Styled with CSS"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">Make Transparent MP4 Styled with CSS</div>
                            <div class="cb-entry-date">6/7/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/3c2728ec6cc21563e37fb42223981c83_4c82b5f282_w1080.webp') }}"
                                        loading="lazy" alt="Sequence Scrolling JS Effect"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">Sequence Scrolling JS Effect</div>
                            <div class="cb-entry-date">6/7/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/8518f4371ee69345f452fe964e533fb6_bb6d42eb05_w1080.webp') }}"
                                        loading="lazy" alt="Cursor & Magnetic JS Component"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">Cursor & Magnetic JS Component</div>
                            <div class="cb-entry-date">6/7/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/c38bb4f7aeb2bd199af95937628c8889_927d08c925_w1080.webp') }}"
                                        loading="lazy" alt="Dynamic Background Effect Using WebGL"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">Dynamic Background Effect Using WebGL</div>
                            <div class="cb-entry-date">6/7/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/d5ae8bd0bc1b64ea514d72d84625d613_bf3839ab42_w1080.webp') }}"
                                        loading="lazy" alt="Jelly Scroll JS Animation"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">Jelly Scroll JS Animation</div>
                            <div class="cb-entry-date">6/7/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" dev-sources"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/63ebc5664567e94b56b56b328a333668_a3254f9f70_w1080.webp') }}"
                                        loading="lazy" alt="Liquid Tabbar iOS component"></picture>
                            </div>
                            <div class="cb-entry-category">Dev Source</div>
                            <div class="cb-entry-title">Liquid Tabbar iOS component</div>
                            <div class="cb-entry-date">6/7/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/c1fd781a32e8f2b2607314005a066ed5_780bc042a0_w1080.webp') }}"
                                        loading="lazy" alt="Liquid Tabbar Animation in After Effects"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Liquid Tabbar Animation in After Effects</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/a24e7a47f3d1749e856e1c70c1dadd33_a7a3042014_w1080.webp') }}"
                                        loading="lazy" alt="Fluid Card Animation in After Effects"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Fluid Card Animation in After Effects</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-tips"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/c939a1c5718171246b575b420003d062_750393d989_w1080.webp') }}"
                                        loading="lazy" alt="UI/UX Design Tips / Volume 8"></picture>
                            </div>
                            <div class="cb-entry-category">Design Tips</div>
                            <div class="cb-entry-title">UI/UX Design Tips / Volume 8</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-tips"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/9b58ca47a0ae09b59311e073d12eada4_fe21dbfc91_w1080.webp') }}"
                                        loading="lazy" alt="UI/UX Design Tips / Volume 6"></picture>
                            </div>
                            <div class="cb-entry-category">Design Tips</div>
                            <div class="cb-entry-title">UI/UX Design Tips / Volume 6</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-tips"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/685f53ac7a3fd6aec1394713f058eb5e_0354bba4f6_w1080.webp') }}"
                                        loading="lazy" alt="UI/UX Design Tips / Volume 5"></picture>
                            </div>
                            <div class="cb-entry-category">Design Tips</div>
                            <div class="cb-entry-title">UI/UX Design Tips / Volume 5</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-tips"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/c259c53adfa46e52057ad98dc131c2db_f7c066e022_w1080.webp') }}"
                                        loading="lazy" alt="UI/UX Design Tips / Volume 4"></picture>
                            </div>
                            <div class="cb-entry-category">Design Tips</div>
                            <div class="cb-entry-title">UI/UX Design Tips / Volume 4</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-tips"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/5580a19803dc593e8fcaab9e3d252f80_cea1fd98ae_w1080.webp') }}"
                                        loading="lazy" alt="UI/UX Design Tips / Volume 3"></picture>
                            </div>
                            <div class="cb-entry-category">Design Tips</div>
                            <div class="cb-entry-title">UI/UX Design Tips / Volume 3</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-tips"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/95d6f0cfeedecc785403e64526932cdb_e730ce5afe_w1080.webp') }}"
                                        loading="lazy" alt="UI/UX Design Tips / Volume 2"></picture>
                            </div>
                            <div class="cb-entry-category">Design Tips</div>
                            <div class="cb-entry-title">UI/UX Design Tips / Volume 2</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-tips"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/f273e211f1641720536429553dca8fdd_b6c9939116_w1080.webp') }}"
                                        loading="lazy" alt="UI/UX Design Tips / Volume 1"></picture>
                            </div>
                            <div class="cb-entry-category">Design Tips</div>
                            <div class="cb-entry-title">UI/UX Design Tips / Volume 1</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/3af505c0c65cb471dd781d6986de48b6_8c14690d43_w1080.webp') }}"
                                        loading="lazy" alt="Dynamic 3D Sphere in Cinema 4D"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Dynamic 3D Sphere in Cinema 4D</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/05ce477944c41c721c30dc2b21ff61ea_0aba3f8cba_w1080.webp') }}"
                                        loading="lazy" alt="How to Prepare Your Design Portfolio"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">How to Prepare Your Design Portfolio</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/a8516f28f015a636b825d54994347688_bc3b2ea855_w1080.webp') }}"
                                        loading="lazy" alt="Ordering Balloon Bouquets UI Design and Animation">
                                </picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Ordering Balloon Bouquets UI Design and Animation</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/21d8f0f3838b00644dc3542ff55724f7_d5e13f1ed0_w1080.webp') }}"
                                        loading="lazy" alt="Lottie Animation & After Effects Tutorial"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Lottie Animation & After Effects Tutorial</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/df6626fdbb8a3009294a32aab04231af_a95ae89bd7_w1080.webp') }}"
                                        loading="lazy" alt="Principle Tutorial & Onboarding Flow Animation"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Principle Tutorial & Onboarding Flow Animation</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/db01a185654231d22d38a67972c8eaf6_8cfd6fb428_w1080.webp') }}"
                                        loading="lazy" alt="Emotional Slider Animation in After Effects"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Emotional Slider Animation in After Effects</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/6d589b4f6e373312d76aad7d8da35975_3683069a09_w1080.webp') }}"
                                        loading="lazy" alt="Liquid Swipe Animation in After Effects"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Liquid Swipe Animation in After Effects</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/7c1a11440121c9d9dd140f131bb516ce_c36b74591a_w1080.webp') }}"
                                        loading="lazy" alt="3D Animation in After Effects & Cinema 4D"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">3D Animation in After Effects & Cinema 4D</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" design-courses"]"=""><a class="cb-entry"
                            href="{{ route('blog') }}">
                            <div class="cb-entry-thumbnail">
                                <picture><img
                                        src="{{ asset('frontend/assets/uploads/a60eca6e34eff06dd753780836e106cd_0ff8acf5f5_w1080.webp') }}"
                                        loading="lazy" alt="Liquid Animation in After Effects"></picture>
                            </div>
                            <div class="cb-entry-category">Design Course</div>
                            <div class="cb-entry-title">Liquid Animation in After Effects</div>
                            <div class="cb-entry-date">5/27/2021</div>
                        </a></div>
                </div>
                <div class="cb-entrylist-empty" hidden="">There's nothing here yet. Come back later!</div>
            </div>
        </section>
@endsection



