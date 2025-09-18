<section class="wsus__brand mt_45 pt_120 xs_pt_100">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="wsus__brand_slider_area wow fadeInUp" style="visibility: visible; animation-name: fadeInUp;">
                    <h6>Our Partners</h6>
                    <div class="marquee_animi">
                        <div style="width: 100000px; transform: translateX(0px); animation: 26.96s linear 0s infinite normal none running marqueeAnimation-77590680;"
                            class="js-marquee-wrapper">
                            <div class="js-marquee" style="margin-right: 120px; float: left;">
                                <ul class="d-flex flex-wrap">
                                    @foreach ($brands as $brand)
                                        <li>
                                            <a href="{{ $brand->url }}" target="_blank">
                                                <img src="{{ asset($brand->image) }}" alt="brand"
                                                    class="img-fluid w-100">
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
