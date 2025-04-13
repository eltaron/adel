@extends('web.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files') }}/assets/css/about.css" />
    <!-- Swiper CSS-->
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files') }}/assets/Swiper/swiper-bundle.min.css" />
@endpush
@section('content')
    <main>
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
                    <h2 class="about__heading wow fadeInUp" data-wow-delay="0.1s">
                        نبني المستقبل، اليوم!
                    </h2>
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
        @include('web.includes.message')
        <!-- Banner -->
        <section id="Banner" class="d-flex justify-content-start align-items-center">
            <div class="container d-flex flex-column justify-content-start align-items-center align-items-sm-start">
                <div class="banner__content wow fadeInRight">
                    <p class="">
                        <span>نبني</span>
                        المستقبــــــــــــــــــــــــــــــل
                    </p>
                    <p>
                        نرتقي
                        <span>بالحيــــــــــــــــــــــــــــــــــــــاة</span>
                    </p>
                </div>

                <button onclick="window.location.href='projects.html'" class="solid-btn banner__button mt-4 wow bounceIn"
                    data-wow-delay="0.3s">
                    اكتشف مشاريعنا الآن
                    <span><i class="fa-solid fa-arrow-up"></i></span>
                </button>
            </div>
        </section>
    </main>
@endsection
@push('script')
@endpush
