@extends('frontend.layouts.app')

@section('title', ($pageSettings->contact_title ?? 'Contact Us') . ' | ')
@section('show_intouch', true)

@section('content')
<section class="cb-contact">
            <div class="cb-contact-container">
                <div class="cb-contact-header">
                    <h1>{{ $pageSettings->contact_title ?? 'Hey! Tell us all<br> the things' }}</h1>
                </div>
                <form class="cb-contact-form" action="#" method="post"
                    enctype="multipart/form-data">
                    <div class="cb-contact-group">
                        <div class="cb-contact-label">I'm interested in...</div>
                        <div class="cb-contact-cgrid">
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="checkbox" name="service[]"
                                        value="site-scratch"><span class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span data-text="Site from scratch">Site
                                                from scratch</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="checkbox" name="service[]" value="design"><span
                                        class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span data-text="UX/UI design">UX/UI
                                                design</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="checkbox" name="service[]"
                                        value="product-design"><span class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span data-text="Product design">Product
                                                design</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="checkbox" name="service[]"
                                        value="webflow-site"><span class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span data-text="Webflow site">Webflow
                                                site</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="checkbox" name="service[]" value="motion"><span
                                        class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span data-text="Motion design">Motion
                                                design</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="checkbox" name="service[]" value="branding"><span
                                        class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span
                                                data-text="Branding">Branding</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="checkbox" name="service[]"
                                        value="mobile-development"><span class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span data-text="Mobile development">Mobile
                                                development</span></span></span></label></div>
                        </div>
                    </div>
                    <div class="cb-contact-group">
                        <div class="cb-input cb-input_light">
                            <div class="cb-input_light-box"><input type="text" name="name" placeholder="Your name"
                                    aria-label="Your name" required="">
                                <div class="cb-input_light-line"></div>
                            </div>
                            <div class="cb-input_light-message"></div>
                        </div>
                    </div>
                    <div class="cb-contact-group">
                        <div class="cb-input cb-input_light">
                            <div class="cb-input_light-box"><input type="email" name="email" placeholder="Email"
                                    aria-label="Email" required="">
                                <div class="cb-input_light-line"></div>
                            </div>
                            <div class="cb-input_light-message"></div>
                        </div>
                    </div>
                    <div class="cb-contact-group">
                        <div class="cb-input cb-input_light">
                            <div class="cb-input_light-box"><textarea rows="1" name="mess"
                                    placeholder="Tell us about your project"
                                    aria-label="Tell us about your project"></textarea>
                                <div class="cb-input_light-line"></div>
                            </div>
                        </div>
                    </div>
                    <div class="cb-contact-group -it">
                        <div class="cb-contact-label">Project budget (USD)</div>
                        <div class="cb-contact-cgrid">
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="radio" name="budget" value="10-20k"><span
                                        class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span
                                                data-text="10-20k">10-20k</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="radio" name="budget" value="30-40k"><span
                                        class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span
                                                data-text="30-40k">30-40k</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="radio" name="budget" value="40-50k"><span
                                        class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span
                                                data-text="40-50k">40-50k</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="radio" name="budget" value="50-100k"><span
                                        class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span
                                                data-text="50-100k">50-100k</span></span></span></label></div>
                            <div class="cb-contact-cgrid-col"><label class="cb-input cb-input_checkbox"
                                    data-cursor="-opaque"><input type="radio" name="budget" value="more100k"><span
                                        class="cb-input_checkbox-box"><span
                                            class="cb-input_checkbox-border"></span><span
                                            class="cb-input_checkbox-ripple"><span></span></span><span
                                            class="cb-input_checkbox-title"><span data-text="> 100k">>
                                                100k</span></span></span></label></div>
                        </div>
                    </div>
                    <div class="cb-contact-group -it">
                        <div class="cb-input cb-input_file"><input type="file" tabindex="-1"
                                name="attachments[]" multiple=""><button class="cb-input_file-btn" type="button"><svg
                                    class="cb-svgsprite -attachment">
                                    <use xlink:href="{{ asset('frontend/assets/sprites/svgsprites.svg#attachment') }}"></use>
                                </svg><span>Add attachment</span></button>
                            <div class="cb-input_file-items"></div>
                            <div class="cb-input_file-message"></div>
                        </div>
                    </div>
                    <div class="cb-contact-submit"><button class="cb-btn cb-btn_cta -afull" type="submit"
                            disabled=""><span class="cb-btn_cta-border"></span><span
                                class="cb-btn_cta-ripple"><span></span></span><span class="cb-btn_cta-title"><span
                                    data-text="Send request">Send request</span></span></button></div>
                    <div class="cb-contact-terms">This site is protected by reCAPTCHA and the Google <a
                            href="https://policies.google.com/privacy" target="_blank">Privacy Policy</a> and <a
                            href="https://policies.google.com/terms" target="_blank">Terms of Service</a> apply.</div>
                </form>
            </div>
        </section>
        <div class="cb-modal cb-modal_box" id="modal-contact-success">
            <div class="cb-modal_box-backdrop" data-modal-close="" data-cursor-icon="times"></div>
            <div class="cb-modal_box-dialog" data-modal-dialog="">
                <div class="cb-modal_box-container -lg">
                    <div class="cb-modal_box-message">
                        <div class="cb-modal_box-message-header">Thank you! <img src="{{ asset('frontend/assets/emoji/lg/1F44D.png') }}"
                                srcset="{{ asset('frontend/assets/emoji/lg/1F44D%402x.png 2x') }}" alt="Thumbs up"></div>
                        <div class="cb-modal_box-message-text">
                            <p>Thanks for inquiry! We'll contact you shortly! <img src="{{ asset('frontend/assets/emoji/1F609.png') }}"
                                    srcset="{{ asset('frontend/assets/emoji/1F609%402x.png 2x') }}" alt="Winking face"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="cb-modal cb-modal_box" id="modal-contact-error">
            <div class="cb-modal_box-backdrop" data-modal-close="" data-cursor-icon="times"></div>
            <div class="cb-modal_box-dialog" data-modal-dialog="">
                <div class="cb-modal_box-container -lg">
                    <div class="cb-modal_box-message">
                        <div class="cb-modal_box-message-header">Oops.. <img src="{{ asset('frontend/assets/emoji/lg/1F631.png') }}"
                                srcset="{{ asset('frontend/assets/emoji/lg/1F631%402x.png 2x') }}" alt="Astonished face"></div>
                        <div class="cb-modal_box-message-text">
                            <p>Something went wrong. Please check form data and try again or send <a
                                    href="mailto:info@ .com">email</a> to us.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection



