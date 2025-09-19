@extends('layouts.app')

@section('content')






    <!-- Hero Section -->
    <section id="hero" class="hero section dark-background">
        <img src="{{ asset('assets/img/hero-bg.jpg') }}" alt="" data-aos="fade-in" class="" >
        <div class="container" data-aos="fade-up" data-aos-delay="100">
            <h2>Ahmad Zalloum</h2>
            <p>I'm
                <span class="typed" data-typed-items="Developer, Freelancer, Technical Support">Developer</span>
            </p>
        </div>


    </section><!-- /Hero Section -->







    {{-- ===== About ===== --}}
    <section id="about" class="section-padding ">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2 class="fw-bold mb-3">About</h2>
                <p class="text-secondary mb-0">
                    Diploma in Network & Information Security (KUTC) and B.Sc. Computer Science (BAU). Technical Support background and
                    Full-stack trainee @ AppTrainers (Laravel & PHP). I enjoy building clean, scalable web apps and solving tricky issues.
                </p>
            </div>

            <div class="row gy-4 mt-2 align-items-center" data-aos="fade-up" data-aos-delay="100">
                <div class="col-lg-5">

                    <img src="{{ asset('assets/img/my-profile-img.jpg') }}" class="img-fluid rounded-4 shadow-sm" alt="About">
                </div>

                <div class="col-lg-7">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <div class="info-tile">
                                <span class="label">Website</span>
                                <a href="https://www.ahmadzalloum.com" target="_blank" class="value">ahmadzalloum.com</a>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-tile">
                                <span class="label">Email</span>
                                <a href="mailto:aahmad.zalloum@gmail.com" class="value">aahmad.zalloum@gmail.com</a>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-tile">
                                <span class="label">Phone</span>
                                <a href="tel:+962796427505" class="value">+962 7 9642 7505</a>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-tile">
                                <span class="label">Location</span>
                                <span class="value">Amman, Jordan</span>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="info-tile">
                                <span class="label">Freelance</span>
                                <span class="value">Available</span>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="info-tile">
                                <span class="label">Degree</span>
                                <span class="value">Bachelor's</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="#contact" class="btn btn-primary me-2">Let’s Work Together</a>
                        <a href="#services" class="btn btn-outline-secondary">What I Do</a>
                        <a href="{{ asset('assets/CV22.pdf') }}"  class="btn btn-outline-secondary"> Download Full CV</a>


                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Skills Section -->
    <section id="skills" class="section-padding bg-body-tertiary">
        <div class="section-title" data-aos="fade-up">
            <h2 class="fw-bold mb-3">Skills</h2>
            <p class="text-secondary">A compact set of the tools I use most.</p>
        </div>



        <div class="row g-3" data-aos="fade-up" data-aos-delay="100">
            @php
                $skills = [
                    ['name'=>'PHP (Laravel)','lvl'=>80],
                    ['name'=>'HTML','lvl'=>90],
                    ['name'=>'CSS','lvl'=>90],
                    ['name'=>'SQL','lvl'=>85],
                    ['name'=>'Git / GitHub','lvl'=>85],
                    ['name'=>'C++ / Java (OOP)','lvl'=>75],
                    ['name'=>'Networking','lvl'=>75],
                    ['name'=>'Troubleshooting','lvl'=>90],
                ];
            @endphp

            @foreach($skills as $s)
                <div class="col-12 col-md-3">
                    <div class="progress-tile">
                        <div class="d-flex justify-content-between mb-1">
                            <span>{{ $s['name'] }}</span>
                            <span>{{ $s['lvl'] }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar" role="progressbar" style="width: {{ $s['lvl'] }}%"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

{{--        <div class="container" data-aos="fade-up" data-aos-delay="100">--}}
{{--            <div class="row skills-content skills-animation">--}}
{{--                <div class="col-lg-6">--}}
{{--                    <div class="row">--}}
{{--                        <div class="col-lg-6">--}}
{{--                            <ul>--}}
{{--                                <li><strong>CSS</strong></li>--}}
{{--                                <li><strong>HTML</strong></li>--}}
{{--                                <li><strong>PHP Laravel</strong></li>--}}
{{--                            </ul>--}}
{{--                        </div>--}}
{{--                        <div class="col-lg-6">--}}
{{--                            <ul>--}}
{{--                                <li><strong>Git</strong></li>--}}
{{--                                <li><strong>github</strong></li>--}}
{{--                                <li><strong>SQL</strong></li>--}}
{{--                            </ul>--}}
{{--                        </div>--}}
{{--                        <div class="col-lg-6">--}}
{{--                            <ul>--}}
{{--                                <li><strong>C++</strong></li>--}}
{{--                                <li><strong>JAVA</strong></li>--}}
{{--                                <li><strong>OOP</strong></li>--}}
{{--                            </ul>--}}
{{--                        </div>--}}
{{--                        <div class="col-lg-6">--}}
{{--                            <ul>--}}
{{--                                <li><strong>Networking</strong></li>--}}
{{--                                <li><strong>Computer Hardware</strong></li>--}}
{{--                                <li><strong>Technical troubleshooting</strong></li>--}}
{{--                            </ul>--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
    </section><!-- /Skills Section -->

    <!-- Resume Section -->
    <section id="resume" class="resume section">
        <div class="container section-title" data-aos="fade-up">
            <h2>Resume</h2>
        </div>

        <div class="container">
            <div class="row">

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <h3 class="resume-title">Sumary</h3>
                    <div class="resume-item pb-0">
                        <h4></h4>
                        <p><em>Passionate and detail-oriented Web Developer and Technical Support Specialist experienced in PHP and Laravel for developing dynamic web applications. Previously worked as a Technical Support Specialist in the Information Management Department, providing solutions for system issues, troubleshooting hardware/software problems, and ensuring smooth IT operations</em></p>
                    </div>

                    <h3 class="resume-title">Education</h3>
                    <div class="resume-item">
                        <h4>Bachelor's , Computer Science</h4>
                        <h5>2022 - 2024</h5>
                        <p><em>Al-Balqa Applied University (BAU)</em></p>
                        <p>...............................................</p>
                    </div>

                    <div class="resume-item">
                        <h4>Diplom, Network And Information Security</h4>
                        <h5>2019 - 2021</h5>
                        <p><em>Khawarizmi University Technical College (KUTC)</em></p>
                        <p>.................................................</p>
                    </div>
                </div>

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
                    <h3 class="resume-title">Experience</h3>
                    <div class="resume-item">
                        <h4>AppTrainers- Internship / Full-stack Web Developer</h4>
                        <h5>12/2024 - 06/2025</h5>
                        <p><em>Jordan ,Amman, Hybrid </em></p>
                        <ul>
                            <li>Participated in a hands-on training program focused on web development, with an emphasis on PHP and Laravel framework.</li>
                            <li>Learned to build dynamic and scalable web applications, implementing backend logic and database interactions.</li>
                            <li>Gained a solid understanding of Agile methodologies (Scrum and Kanban), actively participating in sprints and daily standups.</li>
                            <li>Utilized Jira to track project progress, manage tasks, and collaborate effectively with team members.</li>
                        </ul>
                    </div>

                    <div class="resume-item">
                        <h4>Abu Tafesh Roasters - Technical Support</h4>
                        <h5>07/2023 – 03/2025</h5>
                        <p><em>Jordan</em></p>
                        <ul>




                            <li> Resolved IT Issues Efficiently – Diagnosed and resolved hardware, software, and network problems across all branches and the factory, reducing downtime and improving workflow efficiency.</li>

                            <li>  Enhanced System Performance – Installed and configured Router and Network Switch, set up LAN/WAN networks, and implemented Port Forwarding to ensure stable connectivity between sites.</li>

                            <li> User Support & Training – Provided technical assistance and basic training to employees, improving their ability to use internal systems and reducing recurring support requests.</li>

                            <li> Managed IT Assets – Maintained and supported CCTV system (IP), Point of Sale (POS), Electronic weighing scale, and Access control door systems, ensuring proper functionality and timely upgrades.</li>

                            <li> Implemented Security Measures – Assisted in data backup and recovery processes and occasionally worked with Windows Server to enhance data security and business continuity.</li>

                            <li>  Collaborated with Teams – Coordinated with Internet Service Providers (ISPs) and suppliers to resolve issues, procure new equipment.</li>

                            <li> Improved Documentation & Reporting – Recorded incidents, tracked solutions, and prepared technical reports to support management decisions and future troubleshooting.</li>

                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section><!-- /Resume Section -->

    <!-- Services Section -->
{{--    <section id="services" class="services section">--}}
{{--        <div class="container section-title" data-aos="fade-up">--}}
{{--            <h2>Services</h2>--}}
{{--        </div>--}}

{{--        <div class="container">--}}
{{--            <div class="row gy-4">--}}
{{--                <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">--}}
{{--                    <div class="icon flex-shrink-0"><i class="bi bi-card-checklist"></i></div>--}}
{{--                    <div><h4 class="title">Front End Page Development</h4></div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">--}}
{{--                    <div class="icon flex-shrink-0"><i class="bi bi-card-checklist"></i></div>--}}
{{--                    <div><h4 class="title">Technical troubleshooting</h4></div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">--}}
{{--                    <div class="icon flex-shrink-0"><i class="bi bi-card-checklist"></i></div>--}}
{{--                    <div><h4 class="title">backend Development</h4></div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">--}}
{{--                    <div class="icon flex-shrink-0"><i class="bi bi-card-checklist"></i></div>--}}
{{--                    <div><h4 class="title">Computer Hardware</h4></div>--}}
{{--                </div>--}}

{{--                <div class="col-lg-4 col-md-6 service-item d-flex" data-aos="fade-up" data-aos-delay="100">--}}
{{--                    <div class="icon flex-shrink-0"><i class="bi bi-card-checklist"></i></div>--}}
{{--                    <div><h4 class="title">Install and maintain CCTV systems</h4></div>--}}
{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </section><!-- /Services Section -->--}}


    {{-- ===== Services ===== --}}
    <section id="services" class="section-padding bg-body-tertiary">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2 class="fw-bold mb-3">Services</h2>
                <p class="text-secondary">From front-end polish to back-end logic and IT support.</p>
            </div>

            <div class="row g-4" data-aos="fade-up" data-aos-delay="100">
                @php
                    $services = [
                        ['icon'=>'bi-code-slash','title'=>'Front-end Development'],
                        ['icon'=>'bi-hdd-network','title'=>'Back-end (Laravel)'],
                        ['icon'=>'bi-bug','title'=>'Tech Troubleshooting'],
                        ['icon'=>'bi-cpu','title'=>'Computer Hardware'],
                        ['icon'=>'bi-camera-video','title'=>'CCTV Install & Maintain'],
                        ['icon'=>'bi-diagram-3','title'=>'Database Design'],
                    ];
                @endphp

                @foreach($services as $srv)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="service-card h-100">
                            <div class="icon"><i class="bi {{ $srv['icon'] }}"></i></div>
                            <h5 class="mb-0">{{ $srv['title'] }}</h5>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>



    <!-- Contact Section -->
        <section id="contact" class="section-padding ">
            <div class="container">
        <div class="container section-title" data-aos="fade-up">
            <h2>Contact Us</h2>
            <p>Feel free to reach out — we'll get back to you soon.</p>
        </div>

        <div class="container" data-aos="fade-up" data-aos-delay="100">
            {{-- Success / Error flash --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('contact.submit') }}" class="row g-3">
                @csrf

                <div class="col-md-12">
                    <label for="c_name" class="form-label">Name</label>
                    <input type="text" id="c_name" name="name" value="{{ old('name') }}"
                           class="form-control @error('name') is-invalid @enderror" required maxlength="255">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="c_email" class="form-label">Email</label>
                    <input type="email" id="c_email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" required maxlength="255">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="c_phone" class="form-label">Phone (with country code, optional)</label>
                    <input type="tel" id="c_phone" name="phone" value="{{ old('phone') }}"
                           class="form-control @error('phone') is-invalid @enderror"
                           inputmode="tel"
                           placeholder="+9627XXXXXXXX"
                           pattern="^\+[1-9]\d{7,14}$"
                           title="Use international format like +9627XXXXXXXX">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <small class="text-muted">Numbers only with country code, e.g. +9627XXXXXXXX (optional).</small>
                </div>

                <div class="col-12">
                    <label for="c_message" class="form-label">Message</label>
                    <textarea id="c_message" name="message" rows="5"
                              class="form-control @error('message') is-invalid @enderror"
                              required maxlength="2000">{{ old('message') }}</textarea>
                    @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <button class="btn btn-primary px-4">Send</button>
                </div>
            </form>
        </div>
            </div>
    </section>
    <!-- /Contact Section -->


@endsection













@push('styles')
    <style>
        /* Sections */
        .section-padding { padding: 80px 0; }
        .section-title { text-align: center; max-width: 800px; margin: 0 auto 30px; }

        {{--/* Hero */--}}
        {{--#hero { min-height: 85vh; display: flex; align-items: center; }--}}
        {{--#hero .hero-bg{--}}
        {{--    position:absolute; inset:0;--}}
        {{--    background:url('{{ asset('assets/img/hero-bg.jpg') }}') center/cover no-repeat;--}}
        {{--    transform: scale(1.05);--}}
        {{--}--}}
        {{--#hero .overlay{--}}
        {{--    position:absolute; inset:0;--}}
        {{--    background:linear-gradient(120deg, rgba(13,110,253,.8), rgba(13,110,253,.35) 50%, rgba(0,0,0,.35));--}}
        {{--    backdrop-filter: blur(1px);--}}
        {{--}--}}
        {{--.hero-avatar{ width: 320px; max-width: 90%; object-fit: cover; }--}}

        /* Stat cards */
        .stat-card{
            background: rgba(255,255,255,.9);
            border: 1px solid rgba(0,0,0,.05);
            border-radius: 1rem;
            padding: 18px 16px;
            text-align: center;
            box-shadow: 0 .25rem 1rem rgba(0,0,0,.06);
        }

        /* Tiles / cards */
        .info-tile{ background:#fff; border:1px solid rgba(0,0,0,.06); border-radius: .8rem; padding:14px 16px; }
        .info-tile .label{ display:block; font-size:.8rem; color:#6c757d; }
        .info-tile .value{ font-weight:600; }

        .progress-tile{ background:#fff; border:1px solid rgba(0,0,0,.06); border-radius:.8rem; padding:14px; }

        .service-card{
            background: #fff; border:1px solid rgba(0,0,0,.06); border-radius:1rem; padding:22px;
            display:flex; align-items:center; gap:12px; box-shadow: 0 .25rem 1rem rgba(0,0,0,.05);
        }
        .service-card .icon{
            width:44px; height:44px; border-radius:12px; display:grid; place-items:center;
            background: rgba(13,110,253,.1);
        }
        .service-card .icon i{ font-size:1.25rem; }

        .portfolio-card{ background:#fff; border:1px solid rgba(0,0,0,.06); border-radius:1rem; overflow:hidden; text-decoration:none; color:inherit; transition: transform .15s ease; }
        .portfolio-card:hover{ transform: translateY(-3px); }

        /* Small helpers */
        .bg-body-tertiary{ background:#f6f8fb !important; }
    </style>
@endpush

@push('scripts')
    <script>
        // simple count-up for highlight numbers
        document.querySelectorAll('[data-countup]').forEach(el => {
            const target = +el.getAttribute('data-countup');
            const step = Math.max(1, Math.floor(target / 60));
            let n = 0;
            const tick = () => {
                n = Math.min(target, n + step);
                el.textContent = n + (el.textContent.includes('%') ? '%' : '+');
                if (n < target) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
        });
    </script>
