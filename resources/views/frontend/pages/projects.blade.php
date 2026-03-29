@extends('frontend.layouts.app')

@section('title', 'Our projects |  ')
@section('show_intouch', true)
@section('show_outro', true)

@section('content')
<section class="cb-entrylist">
            <div class="cb-entrylist-container -lg">
                <div class="cb-entrylist-header">
                    <h1>Our projects</h1>
                </div>
                <div class="cb-entrylist-text">
                    <p>We help bring ideas to life and create digital products that work.</p>
                </div>
                <div class="cb-entrylist-filters"><a class="cb-entrylist-filter -active" data-filter-id="all"><span
                            class="cb-entrylist-filter-title"><span data-text="All Projects">All
                                Projects</span></span></a><a class="cb-entrylist-filter" data-filter-id="web"><span
                            class="cb-entrylist-filter-title"><span data-text="Websites">Websites</span></span></a><a
                        class="cb-entrylist-filter" data-filter-id="app"><span class="cb-entrylist-filter-title"><span
                                data-text="Applications">Applications</span></span></a><a class="cb-entrylist-filter"
                        data-filter-id="branding"><span class="cb-entrylist-filter-title"><span
                                data-text="Branding">Branding</span></span></a></div>
                <div class="cb-entrylist-items -cards">
                    <div class="cb-entrylist-item" data-categories="[" app","branding"]"=""><a class="cb-card"
                            href="{{ route('projects.puntopago') }}" data-cursor-text="Explore" aria-label="Punto Pago">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/puntopago/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/puntopago/cover%402x.jpg 2x') }}"
                                            alt="The First Super-App in Latin America"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Punto Pago</b> â€“ The First Super-App in Latin America
                            </div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="Kelvin Zero">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/kzero/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/kzero/cover%402x.jpg 2x') }}"
                                            style="object-position:top center"
                                            alt="A digital product for passwordless authentication"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Kelvin Zero</b> â€“ A digital product for passwordless
                                authentication</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" app"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="DaoWay">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/daoway/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/daoway/cover%402x.jpg 2x') }}"
                                            alt="Astrology planner app: plan, achieve, thrive"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>DaoWay</b> â€“ Astrology planner app: plan, achieve, thrive
                            </div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="FlipaClip">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/flipaclip/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/flipaclip/cover%402x.jpg 2x') }}"
                                            alt="The best tool for stop-motion animation"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>FlipaClip</b> â€“ The best tool for stop-motion animation
                            </div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web","app"]"=""><a class="cb-card"
                            href="{{ route('projects') }}" data-cursor-text="Explore" aria-label="Riyadh">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/riyadh/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/riyadh/cover%402x.jpg 2x') }}"
                                            alt="Official website of Riyadh, Saudi Arabia's capital"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Riyadh</b> â€“ Official website of Riyadh, Saudi Arabia's
                                capital</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web","branding"]"=""><a class="cb-card"
                            href="{{ route('projects') }}" data-cursor-text="Explore" aria-label="Zelt">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/zelt/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/zelt/cover%402x.jpg 2x') }}"
                                            alt="Run HR, IT & Finance in one place"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Zelt</b> â€“ Run HR, IT & Finance in one place</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="Potion">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/potion/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/potion/cover%402x.jpg 2x') }}"
                                            alt="Sales tool for increasing conversions"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Potion</b> â€“ Sales tool for increasing conversions</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="Magma">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/magma/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/magma/cover%402x.jpg 2x') }}"
                                            alt="The ultimate tool for building in the Web3 era"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Magma</b> â€“ The ultimate tool for building in the Web3 era
                            </div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" branding"]"=""><a class="cb-card"
                            href="{{ route('projects') }}" data-cursor-text="Explore" aria-label="Cisco">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/cisco/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/cisco/cover%402x.jpg 2x') }}"
                                            alt="Cloud based network management"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Cisco</b> â€“ Cloud based network management</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" app"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="Qvino">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/qvino/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/qvino/cover%402x.jpg 2x') }}"
                                            alt="Wine marketplace with interactive learning"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Qvino</b> â€“ Wine marketplace with interactive learning
                            </div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="Ferrumpipe">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/ferrumpipe/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/ferrumpipe/cover%402x.jpg 2x') }}"
                                            alt="Galvanized steel metal frame manufacturer"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Ferrumpipe</b> â€“ Galvanized steel metal frame manufacturer
                            </div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web","branding"]"=""><a class="cb-card"
                            href="{{ route('projects') }}" data-cursor-text="Explore" aria-label="Nurse CE Club">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/nurseclub/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/nurseclub/cover%402x.jpg 2x') }}"
                                            alt="Website revamp with 3D graphics"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Nurse CE Club</b> â€“ Website revamp with 3D graphics</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web","app"]"=""><a class="cb-card"
                            href="{{ route('projects') }}" data-cursor-text="Explore" aria-label="uLesson">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/ulesson/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/ulesson/cover%402x.jpg 2x') }}"
                                            alt="Online platform for distance learning"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>uLesson</b> â€“ Online platform for distance learning</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" app"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="Sleepiest">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/sleepiest/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/sleepiest/cover%402x.jpg 2x') }}"
                                            alt="Sleep app helps millions fall asleep every night"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Sleepiest</b> â€“ Sleep app helps millions fall asleep every
                                night</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" app"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="EuroAuto">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/euroauto/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/euroauto/cover%402x.jpg 2x') }}"
                                            alt="Largest auto parts supplier in Russia"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>EuroAuto</b> â€“ Largest auto parts supplier in Russia</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" app"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="Genesis Vision">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/genesis/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/genesis/cover%402x.jpg 2x') }}"
                                            alt="Private trust management and trading platform"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Genesis Vision</b> â€“ Private trust management and trading
                                platform</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="Wickret">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/wickret/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/wickret/cover%402x.jpg 2x') }}"
                                            alt="A new way to think about money"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Wickret</b> â€“ A new way to think about money</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" web","app"]"=""><a class="cb-card"
                            href="{{ route('projects') }}" data-cursor-text="Explore" aria-label="Rally Reader">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/rallyreader/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/rallyreader/cover%402x.jpg 2x') }}"
                                            alt="Private reading coach that hears you read"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Rally Reader</b> â€“ Private reading coach that hears you
                                read</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" branding"]"=""><a class="cb-card"
                            href="{{ route('projects') }}" data-cursor-text="Explore" aria-label="ConsumerVoice">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/consumervoice/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/consumervoice/cover%402x.jpg 2x') }}"
                                            alt="A service that helps find verified products"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>ConsumerVoice</b> â€“ A service that helps find verified
                                products</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" app"]"=""><a class="cb-card" href="{{ route('projects') }}"
                            data-cursor-text="Explore" aria-label="Mon MarchÃ©">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/monmarche/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/monmarche/cover%402x.jpg 2x') }}"
                                            alt="Home delivery of fresh fruit and vegetables"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>Mon MarchÃ©</b> â€“ Home delivery of fresh fruit and
                                vegetables</div>
                        </a></div>
                    <div class="cb-entrylist-item" data-categories="[" branding"]"=""><a class="cb-card"
                            href="{{ route('projects') }}" data-cursor-text="Explore" aria-label="DataLight">
                            <div class="cb-card-preview -sm">
                                <div class="cb-card-preview-media">
                                    <picture><img src="{{ asset('frontend/assets/projects/datalight/cover.jpg') }}"
                                            srcset="{{ asset('frontend/assets/projects/datalight/cover%402x.jpg 2x') }}"
                                            alt="Instrument for detailed cryptocurrency market analysis"></picture>
                                </div>
                            </div>
                            <div class="cb-card-caption"><b>DataLight</b> â€“ Instrument for detailed cryptocurrency
                                market analysis</div>
                        </a></div>
                </div>
            </div>
        </section>
@endsection



