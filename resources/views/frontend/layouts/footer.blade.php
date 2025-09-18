  @php
      $footer = \App\Models\Footer::first();
      $socialLinks = \App\Models\SocialLink::where('status', 1)->get();
      $footerColumnOne = \App\Models\FooterColumnOne::where('status', 1)->get();
      $footerColumnTwo = \App\Models\FooterColumnTwo::where('status', 1)->get();
  @endphp
  {{-- بناء فوتر القالب --}}
  <footer class="footer_3" style="background: url({{ asset('frontend/assets/images/footer_3_bg.jpg') }});">
      <div class="footer_3_overlay pt_120 xs_pt_100">
          <div class="wsus__footer_bottom">
              <div class="container">
                  <div class="row">
                      <div class="col-lg-3 wow fadeInUp">
                          <div class="wsus__footer_3_logo_area">
                              <a class="logo" href="{{ url('/') }}">
                                  <img src="{{ asset(config('settings.site_footer_logo')) }}" alt="EduCore" class="img-fluid">
                              </a>
                              <p>{{ $footer?->description }}</p>
                              <h2>Follow Us On</h2>
                              <ul class="d-flex flex-wrap">
                                  @foreach ($socialLinks as $link)
                                      <li><a target="_blank" href="{{ $link->url }}"><img
                                                  style="height: 20px !important; width: 20px !important;"
                                                  src="{{ asset($link->icon) }}" alt=""></a></li>
                                  @endforeach
                              </ul>
                          </div>
                      </div>
                      <div class="col-lg-2 col-sm-6 col-md-3 wow fadeInUp">
                          <div class="wsus__footer_link">
                              <h2>Courses</h2>
                              <ul>
                                  @foreach ($footerColumnOne as $columnOne)
                                      <li><a target="_blank" href="{{ $columnOne->url }}">{{ $columnOne->title }}</a>
                                      </li>
                                  @endforeach
                              </ul>
                          </div>
                      </div>
                      <div class="col-lg-2 col-sm-6 col-md-3 wow fadeInUp">
                          <div class="wsus__footer_link">
                              <h2>Programs</h2>
                              <ul>
                                  @foreach ($footerColumnTwo as $columnTwo)
                                      <li><a target="_blank" href="{{ $columnTwo->url }}">{{ $columnTwo->title }}</a>
                                      </li>
                                  @endforeach
                              </ul>
                          </div>
                      </div>
                      <div class="col-lg-4 col-md-6 wow fadeInUp">
                          <div class="wsus__footer_3_subscribe">
                              <h3>Connect With Us</h3>
                              <ul>
                                  <li>
                                      <div class="icon">
                                          <img src="{{ asset('frontend/assets/images/mail.png') }}" alt="Call"
                                              class="img-fluid">
                                      </div>
                                      <div class="text">
                                          <h4>Email us:</h4>
                                          <a href="mailto:{{ $footer?->email }}">{{ $footer?->email }}</a>
                                      </div>
                                  </li>
                                  <li>
                                      <div class="icon">
                                          <img src="{{ asset('frontend/assets/images/call_icon_white.png') }}"
                                              alt="Call" class="img-fluid">
                                      </div>
                                      <div class="text">
                                          <h4>Call us:</h4>
                                          <a href="callto:{{ $footer?->phone }}">{{ $footer?->phone }}</a>
                                      </div>
                                  </li>
                                  <li>
                                      <div class="icon">
                                          <img src="{{ asset('frontend/assets/images/location_icon_white.png') }}"
                                              alt="Call" class="img-fluid">
                                      </div>
                                      <div class="text">
                                          <h4>Address:</h4>
                                          <p>{{ $footer?->address }}</p>
                                      </div>
                                  </li>
                              </ul>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <div class="wsus__footer_copyright_area mt_140 xs_mt_100">
              <div class="container">
                  <div class="row">
                      <div class="col-12">
                          <div class="wsus__footer_copyright_text text-center" style="display: block;">
                              <p>{{ $footer?->copyright }}</p>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </footer>
