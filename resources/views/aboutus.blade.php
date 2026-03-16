@extends('master')
@section('title', 'About Us')

@section('content')

<section class="about-section">
    <div class="container">
        <div class="divider-area divider-about-area mt-5">
            <div class="container-fluid xs-pr-15 xs-pl-15 p-0">
                <div class="row">
                    <div class="col-md-12">
                        <div class="divider-about-content">
                            <div class="divider-content aos-init aos-animate" data-aos="fade-up"
                                data-aos-duration="1000">
                                <span>About The Founder</span>
                                <img class="logo-divider" src="{{ asset('userassets/images/cradialicon.png') }}" />

                                <p>Sanjnna Phutane is the founder of Cradial Jewellery, a brand born from her passion
                                    for creativity and quality craftsmanship.</p>
                            </div>
                            <div class="video-content aos-init aos-animate" data-aos="fade-up" data-aos-duration="1000">
                                <div class="thumb">
                                    <iframe width="100%" height="315"
                                        src="https://www.youtube.com/embed/Uh-GWnce7Pg?autoplay=1&mute=1"
                                        title="YouTube video player" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                                    </iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5">
            <div class="col-md-6">
                <div class="about-content">
                    <div class="about-content-heading">
                        <h2>Our Story</h2>
                    </div>
                    <div class="about-content-text">
                        <p>Born in 2001 and raised as an only child, Sanjnna’s journey into the world of jewelry began
                            at the age of 18, when she decided to pursue her dream and establish Cradial. She officially
                            registered her business at 19, right as she started her college studies at the Tata
                            Institute of Social Sciences, where she earned a degree in BA Animation.</p>
                        <p>Balancing the demands of college with the challenges of building a business, Sanjnna worked
                            tirelessly for three years, managing studies and entrepreneurship with unwavering
                            determination. After graduation, she committed herself full time to Cradial, investing her
                            energy and vision into expanding her brand.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="about-content">
                    <div class="about-content-img mob text-center">
                        <img class="logo-divider" src="{{ asset('userassets/images/about-founder.jpg') }}" />
                    </div>
                </div>
            </div>

            <!-- <div class="mt-5">
                <p>Today, Sanjnna remains deeply involved in all aspects of Cradial, from designing pieces to meeting
                    customers face-to-face. Alongside her mother, Varsha, she sets up exhibitions across Mumbai,
                    particularly at Inorbit Mall Malad and The Walk in Thane, where they proudly display Cradial’s
                    finest collections. At these events, Sanjnna and Varsha offer a personal touch by customizing charm
                    bracelets on the spot, making each piece unique for every customer.</p>
            </div> -->

        </div>

        <div class="fun-fact-section mt-5">
            <div class="fact-counter">
                <div class="auto-container">
                    <div class="row">
                        <p class="text-white">Today, Sanjnna remains deeply involved in all aspects of Cradial, from designing pieces to
                            meeting
                            customers face-to-face. Alongside her mother, Varsha, she sets up exhibitions across Mumbai,
                            particularly at Inorbit Mall Malad and The Walk in Thane, where they proudly display
                            Cradial’s
                            finest collections. At these events, Sanjnna and Varsha offer a personal touch by
                            customizing charm
                            bracelets on the spot, making each piece unique for every customer.</p>
                    </div>
                </div>
            </div>

            <div class="features">
                <div class="auto-container">
                    <div class="features-outer wow fadeInUp animated"
                        style="visibility: visible; animation-name: fadeInUp;">
                        <div class="row">
                            <p>Through Cradial, we continues to blend quality with creativity, designing jewelry that
                                resonates with individuality and style. Our journey, marked by resilience and passion,
                                is the foundation of Cradial's commitment to delivering high-quality, customized jewelry
                                to our clients.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>



@endsection