@extends('web.layouts.app')
@push('style')
@endpush
@section('content')
    <main>
        <!-- Hero Section -->
        <section id="Hero"
            class="position-relative d-flex align-items-start align-items-md-center justify-content-center">
            <div class="hero__stock">
                <img src="{{ env('APP_URL') . asset('web_files') }}/images/HeroStock.png" alt="" />
            </div>
            <div class="container d-flex flex-column justify-content-between align-items-start">
                <div class="hero__content">
                    <h1 class="wow fadeInRight">
                        نبتكــــــــــــــر اليــــــوم
                        <span class="d-block">لنرتقـــــــــي بالغـــــــــد!</span>
                    </h1>
                    <p class="wow fadeInRight mb-3 " data-wow-duration="1s" data-wow-delay="0.2s">
                        في همم الشرق، نقدم حلولًا عقارية مبتكرة ومستدامة تلبي تطلعات السوق
                        وتعزز جودة الحياة، لنكون الخيار الأول في تطوير المشاريع العقارية
                        الذكية والمجتمعات المتكاملة. انضم إلينا في رحلة التغيير العمراني
                        نحو مستقبل أكثر إشراقًا، يتماشى مع رؤية 2030.
                    </p>
                    <div class="hero__content_buttons d-flex align-items-center justify-content-start wow fadeInUp"
                        data-wow-duration="0.6s" data-wow-delay="0.8s">
                        <button onclick="window.location.href='{{ url('/project') }}'" class="solid-btn">اكتشف
                            مشاريعنا</button>
                        <button onclick="window.location.href='{{ url('/contact') }}'" class="outline-btn">تواصل
                            معنا</button>
                    </div>
                </div>

                <div class="hero__social__icons">
                    <ul class="d-flex justify-content-center align-items-center gap-3">
                        <li class="wow bounceIn" data-wow-delay="0.7s">
                            <a href=""><i class="fa-brands fa-whatsapp"></i></a>
                        </li>
                        <li class="wow bounceIn" data-wow-delay="1s">
                            <a href=""><i class="fa-brands fa-instagram"></i></a>
                        </li>
                        <li class="wow bounceIn" data-wow-delay="1.3s">
                            <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <!-- About Section -->
        <section id="About" class="d-flex justify-content-center align-items-center">
            <div
                class="container d-flex flex-column-reverse flex-md-row justify-content-between align-items-center gap-1 gap-md-5 py-5">
                <div
                    class="col-12 col-md-3 col-lg-2 about__statistics d-flex flex-row-reverse flex-md-column justify-content-between align-items-center">
                    <div class="about__statistics__item wow fadeInDown" data-wow-delay="0.1s">
                        <p class="d-flex flex-column align-items-center justify-content-center">
                            321+<span>العقارات المباعة</span>
                        </p>
                    </div>
                    <div class="about__statistics__item wow fadeInDown" data-wow-delay="0.3s">
                        <p class="d-flex flex-column align-items-center justify-content-center">
                            15+<span>العمال و الموظفون</span>
                        </p>
                    </div>
                    <div class="about__statistics__item wow fadeInDown" data-wow-delay="0.5s">
                        <p class="d-flex flex-column align-items-center justify-content-center">
                            19+<span>الجوائز الفائزة</span>
                        </p>
                    </div>
                    <div class="about__statistics__item wow fadeInDown" data-wow-delay="0.7s">
                        <p class="d-flex flex-column align-items-center justify-content-center">
                            280+<span>العملاء الراضون</span>
                        </p>
                    </div>
                </div>

                <div
                    class="col-12 col-md-8 col-lg-9 d-flex flex-column align-items-start justify-content-evenly about__content">
                    <p class="sub-heading wow fadeInDown">عن همم الشرق العقارية</p>
                    <h2 class="about__heading wow fadeInUp" data-wow-delay="0.1s">نبني المستقبل، اليوم!</h2>
                    <p class="about__description wow fadeInUp" data-wow-delay="0.3s">
                        نرسم ملامح التطوير العمراني برؤية طموحة، حيث تأسست همم الشرق
                        العقارية لتقديم حلول مبتكرة تعزز النمو العقاري والاقتصادي في
                        المملكة العربية السعودية، انسجامًا مع رؤية 2030. نطمح للريادة في
                        تقديم خدمات عقارية متكاملة تتجاوز التوقعات، بجودة عالية وشغف لا
                        حدود له.
                    </p>
                    <ul class="about__list">
                        <li class="wow fadeInUp" data-wow-delay="0.8s">
                            <span><i class="fa-solid fa-eye"></i></span>
                            رؤيـــــــــــــــــــتنا

                            <p>
                                أن نصبح الخيار الأول في تطوير المشـــاريع العقارية المستدامة،
                                والمساهمة في بناء مدن ذكية ومجتمعات متكاملة تدعم رفاهية الفرد
                                وتنمية الاقتصاد الوطني.
                            </p>
                        </li>
                        <li class="wow fadeInUp" data-wow-delay="1s">
                            <span><i class="fa-solid fa-envelope-open"></i></span>
                            رسالتنــــــــــــــا
                            <p>
                                توفير حلــــول عقـارية مبتكرة ومستدامة تساهم في تحقيق أهداف
                                رؤية ،2030 من خلال تطوير مشــــــــــــــاريع عقارية تلبي
                                احتياجات الســـــــوق وتعزز جودة الحياة.
                            </p>
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Projects Section -->
        <section id="Projects" class="d-flex justify-content-center align-items-start py-5">
            <div class="container d-flex flex-column justify-content-center align-items-start">
                <div class="projects__content">
                    <p class="sub-heading wow fadeInDown" data-wow-delay="0s">مشاريعنـــــــــــــــــــــا</p>
                    <h2 class="projects__heading wow fadeInDown" data-wow-delay="0.2s">حيث تتحول الرؤى إلى واقع!</h2>
                    <p class="projects__description wow fadeIn" data-wow-delay="0.8s" data-wow-duration="2s">
                        في همم الشرق العقارية، لا نكتفي ببناء العقارات، بل نصنع تجارب حياة
                        متكاملة. نقدم مشاريع استثنائية بتصاميم عصرية وجودة عالية، مستوحاة
                        من احتياجات المستقبل وتطلعات عملائنا. نعمل بشغف على تطوير مساحات
                        سكنية وتجارية فريدة، تواكب التطور العمراني في المملكة وتساهم في
                        تحقيق رؤية 2030.
                    </p>
                </div>


                <div class="swiper-container wow fadeInUp" data-wow-delay="0.8s">
                    <div class="swiper-wrapper">
                        @forelse ($projects as $item)
                            <div class="swiper-slide">
                                <div class="project__card p-4"
                                    onclick="window.location.href=`{{ url('/project/show/' . $item->project->id) }}`">
                                    <img class="project__image" src="{{ $item->project->image[0]->img }}"
                                        alt="Project Image">
                                    <div
                                        class="project__card__content d-flex flex-column align-items-start justify-content-between">
                                        <p class="project__title">{{ $item->project->title }}</p>
                                        <div class="project__details text-end">
                                            <p class="project__price">
                                                <svg style="width: 30px" xmlns="http://www.w3.org/2000/svg" id="Layer_1"
                                                    data-name="Layer 1" viewBox="0 0 1124.14 1256.39">
                                                    <defs>
                                                        <style>
                                                            .cls-1 {
                                                                fill: #fff;
                                                            }
                                                        </style>
                                                    </defs>
                                                    <path class="cls-1"
                                                        d="M699.62,1113.02h0c-20.06,44.48-33.32,92.75-38.4,143.37l424.51-90.24c20.06-44.47,33.31-92.75,38.4-143.37l-424.51,90.24Z" />
                                                    <path class="cls-1"
                                                        d="M1085.73,895.8c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.33v-135.2l292.27-62.11c20.06-44.47,33.32-92.75,38.4-143.37l-330.68,70.27V66.13c-50.67,28.45-95.67,66.32-132.25,110.99v403.35l-132.25,28.11V0c-50.67,28.44-95.67,66.32-132.25,110.99v525.69l-295.91,62.88c-20.06,44.47-33.33,92.75-38.42,143.37l334.33-71.05v170.26l-358.3,76.14c-20.06,44.47-33.32,92.75-38.4,143.37l375.04-79.7c30.53-6.35,56.77-24.4,73.83-49.24l68.78-101.97v-.02c7.14-10.55,11.3-23.27,11.3-36.97v-149.98l132.25-28.11v270.4l424.53-90.28Z" />
                                                </svg> {{ $item->price }}
                                            </p>
                                            <div class="project__specs">
                                                <ul class="d-flex align-items-center gap-3">
                                                    <li>
                                                        <span>
                                                            <img src="{{ env('APP_URL') . asset('web_files') }}/images/square.svg"
                                                                alt="">
                                                        </span>{{ $item->area }}m<sup>2</sup>
                                                    </li>
                                                    <li>
                                                        <span>
                                                            <img src="{{ env('APP_URL') . asset('web_files') }}/images/bed.svg"
                                                                alt="">
                                                        </span>{{ $item->room }}
                                                    </li>

                                                    <li>
                                                        <span>
                                                            <img src="{{ env('APP_URL') . asset('web_files') }}/images/bathtub.svg"
                                                                alt="">
                                                        </span>{{ $item->bathroom }}
                                                    </li>

                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            لا يوجد مشاريع بعد
                        @endforelse
                    </div>
                    <div class="swiper-pagination"></div>
                </div>

            </div>
        </section>

        <!-- News Section -->
        <section id="News" class="d-flex flex-column align-items-center justify-content-center py-5">
            <div class="container d-flex flex-column justify-content-center align-items-start">
                <div class="projects__content">
                    <p class="sub-heading wow fadeInUp">أخر الأخبار</p>
                    <h2 class="projects__heading text-white wow fadeInUp" data-wow-delay="0.3s">نبقيك على اطلاع دائم!</h2>
                    <p class="projects__description news__description wow fadeIn" data-wow-delay="1s">
                        تابع أحدث المستجدات في همم الشرق العقارية، حيث نشارككم كل ما هو جديد في عالم التطوير العقاري. من
                        إطلاق مشاريع مميزة إلى إنجازات استثنائية، كن دائمًا على معرفة بآخر التطورات، الشراكات، والابتكارات
                        التي تعيد تعريف مستقبل العقارات في المملكة.
                    </p>
                </div>
                <div class="row align-items-center justify-contetn-between">

                    @forelse ($news as $item)
                        <div class="col-12 col-md-6 col-lg-4 project__card__wrapper wow fadeInUp" data-wow-delay="0.1s">
                            <div class="news__card">
                                <div class="news__card__top">
                                    <img class="news__image" src="{{ $item->img }}" alt="News Image" />
                                    <p class="news__title">{{ $item->title }}</p>
                                </div>

                                <div
                                    class="news__card__bottom d-flex flex-column align-items-start justify-content-between">
                                    <p class="news__description">
                                        {{ \Illuminate\Support\Str::limit($item->discription, 200) }}
                                    </p>
                                    <button class="news__more"
                                        onclick="window.location.href=`{{ url('/news/show/' . $item->id) }}`">
                                        اقرأ المزيد
                                        <span><i class="fa-solid fa-arrow-up"></i></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @empty
                        لايوجد اخبار بعد
                    @endforelse

                </div>

            </div>
            </div>
        </section>

        <!-- Banner -->
        <section id="Banner" class="d-flex justify-content-start align-items-center">
            <div class="container d-flex flex-column justify-content-start align-items-center align-items-sm-start">

                <div class="banner__content wow fadeInRight">
                    <p class="">
                        <span>نبني</span>
                        المستقبــــــــــــــــــــــــــــــل
                    </p>
                    <p> نرتقي
                        <span>بالحيــــــــــــــــــــــــــــــــــــــاة</span>
                    </p>
                </div>

                <button onclick="window.location.href='{{ url('/project') }}'"
                    class="solid-btn banner__button mt-4 wow bounceIn" data-wow-delay="0.3s">اكتشف مشاريعنا الآن <span><i
                            class="fa-solid fa-arrow-up"></i></span></button>

            </div>
        </section>

        <!-- WhyUs Section -->
        <section id="WhyUs" class="d-flex align-items-center justify-content-center">
            <div class="container d-flex align-items-start justify-content-between flex-column py-5">
                <p class="sub-heading wow fadeInDown">الاختيار الذي يصنع الفرق!</p>
                <h2 class="projects__heading wow fadeInDown" data-wow-delay="0.2s">لماذا همم الشرق العقارية
                    <span class="d-block">هي خيارك الأفضــــــــــــــــــــــــــل؟</span>
                </h2>

                <div class="d-flex align-items-center justify-content-between flex-column flex-md-row">
                    <div class="whyus__video__wrapper col-12 col-md-5">
                        <div class="whyus__video wow bounceIn" data-wow-delay="0.4s">
                            <iframe width="342" height="607" src="https://www.youtube.com/embed/ZOAxd53zj_c"
                                title="ستي سكيب الرياض 2024" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                    </div>

                    <div class="whyus__content col-12 col-md-6">
                        <ul>
                            <li class="wow fadeInDown" data-wow-delay="0.4s">
                                <p>الخبرة والمصداقية</p>
                                <p>إن الشركة تتمتع بسجل حافل في السوق العقاري، فهذا يعني أنها تقدم خدمات موثوقة وتعمل
                                    بشفافية تامة مع العملاء.</p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="0.6s">
                                <p>تنوع المشاريع العقارية</p>
                                <p>توفر الشركة مجموعة متنوعة من العقارات مثل الشقق، الفلل، الأراضي، والعقارات التجارية التي
                                    تلبي مختلف احتياجات العملاء.</p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="0.8s">
                                <p>الأسعار التنافسية</p>
                                <p>تقدم الشركة أسعارًا تنافسية ومزايا مالية مميزة تجعلها خيارًا اقتصاديًا ومناسبًا لجميع
                                    الميزانيات.</p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="1s">
                                <p>خدمات ما بعد البيع</p>
                                <p>توفر الشركة خدمات دعم ممتازة بعد إتمام عملية البيع، مثل الصيانة أو الاستشارات العقارية.
                                </p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="1.2s">
                                <p>التزام بمعايير الجودة</p>
                                <p>تحرص الشركة على تقديم مشاريع بجودة عالية، سواء من حيث البناء أو التصميم أو الموقع.</p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="1.4s">
                                <p>الموقع الاستراتيجي للمشاريع</p>
                                <p>غالبًا ما تختار الشركة مواقع مميزة لمشاريعها بالقرب من الخدمات والمرافق الحيوية.</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
@push('script')
@endpush
