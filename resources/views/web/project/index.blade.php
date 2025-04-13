@extends('web.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files/assets') }}/css/projects.css" />
@endpush
@section('content')
    <main>
        <!-- Hero Section -->
        <section id="ProjectsHero" class="d-flex align-items-center justify-content-center">
            <div class="container d-flex flex-column align-items-center justify-content-center gap-2">
                <h3 class="wow fadeInDown">مشاريعنــــــــــا</h3>
                <h2 class="wow fadeInUp" data-wow-delay="">
                    استثمار اليــــــــــــــــــــــــــــــــوم
                    <span class="d-block">
                        مستقبــــــــــــــــــــــــــــــــل الغد!</span>
                </h2>
                <p class="wow fadeIn" data-wow-delay="0.4s">
                    في همم الشرق العقارية، نقدم لك فرصًا عقارية تجمع بين التصميم العصري،
                    الجودة العالية، والمواقع الاستراتيجية. اختر مشروعك المثالي اليوم!
                </p>
            </div>
        </section>
        @include('web.includes.message')
        <!-- Projects Section -->
        <section id="AllProjects" class="d-flex justify-content-center align-items-start py-5">
            <div class="container d-flex flex-column justify-content-center align-items-start">
                <div class="projects__content">
                    <h2 class="projects__heading wow fadeInDown">
                        همم الشرق العقارية ... <span> تنوع يليق بتطلعاتك!</span>
                    </h2>
                    <p class="projects__description wow fadeIn" data-wow-delay="0.2s">
                        في همم الشرق العقارية، نقدم مجموعة متنوعة من المشاريع العقارية
                        التي تلبي مختلف الاحتياجات والأذواق، سواء كنت تبحث عن شقة عصرية
                        تجمع بين الراحة والتصميم الذكي، أو فيلا فاخرة توفر لك الخصوصية
                        والرفاهية، أو أرض استثمارية تمنحك حرية التخطيط لمستقبلك.
                    </p>
                </div>

                <div class="col-12 p-2">
                    <div class="nav-wrapper d-flex align-items-center justify-content-start wow fadeIn"
                        data-wow-delay="0.2s">
                        <button class="nav-btn all-tab active">الكل</button>
                        @foreach ($cat as $i => $d)
                            <button class="nav-btn p_{{ $i }}-tab">{{ $d->name }}</button>
                        @endforeach
                    </div>
                </div>

                <section id="all" class="tab">
                    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3 wow fadeInUp" data-wow-delay="0.5s">
                        @forelse ($data as $item)
                            <div class="col w-100 my-2">
                                <div class="project__card w-100 p-4"
                                    onclick="window.location.href=`{{ url('/project/show/' . $item->project->id) }}`">
                                    <img class="project__image" src="{{ $item->project->image[0]->img }}"
                                        alt="Project Image" />
                                    <div
                                        class="project__card__content d-flex w-100 flex-column align-items-start justify-content-between">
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
                                                </svg>
                                                {{ $item->price }}
                                            </p>
                                            <div class="project__specs">
                                                <ul class="d-flex align-items-center gap-3">
                                                    <li>
                                                        <span>
                                                            <img src="{{ env('APP_URL') . asset('web_files') }}/images/square.svg"
                                                                alt="" /> </span>{{ $item->area }}m<sup>2</sup>
                                                    </li>
                                                    <li>
                                                        <span> <img
                                                                src="{{ env('APP_URL') . asset('web_files') }}/images/bed.svg"
                                                                alt="" /> </span>{{ $item->room }}
                                                    </li>

                                                    <li>
                                                        <span>
                                                            <img src="{{ env('APP_URL') . asset('web_files') }}/images/bathtub.svg"
                                                                alt="" /> </span>{{ $item->bathroom }}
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
                </section>
                @foreach ($cat as $i => $d)
                    <section id="p_{{ $i }}" class="tab">
                        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-3">
                            @forelse ($d->projects as $item)
                                <div class="col w-100 my-2">
                                    <div class="project__card p-4"
                                        onclick="window.location.href=`{{ url('/project/show/' . $item->id) }}`">
                                        <img class="project__image" src="{{ $item->image[0]->img }}" alt="Project Image" />
                                        <div
                                            class="project__card__content d-flex flex-column align-items-start justify-content-between">
                                            <p class="project__title">{{ $item->title }}</p>
                                            <div class="project__details text-end">
                                                <p class="project__price">
                                                    <svg style="width: 30px" xmlns="http://www.w3.org/2000/svg"
                                                        id="Layer_1" data-name="Layer 1" viewBox="0 0 1124.14 1256.39">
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
                                                    </svg>
                                                    {{ $item->detail->price }}
                                                </p>
                                                <div class="project__specs">
                                                    <ul class="d-flex align-items-center gap-3">
                                                        <li>
                                                            <span>
                                                                <img src="{{ env('APP_URL') . asset('web_files') }}/images/square.svg"
                                                                    alt="" />
                                                            </span>{{ $item->detail->area }}m<sup>2</sup>
                                                        </li>
                                                        <li>
                                                            <span> <img
                                                                    src="{{ env('APP_URL') . asset('web_files') }}/images/bed.svg"
                                                                    alt="" /> </span>{{ $item->detail->room }}
                                                        </li>

                                                        <li>
                                                            <span>
                                                                <img src="{{ env('APP_URL') . asset('web_files') }}/images/bathtub.svg"
                                                                    alt="" /> </span>{{ $item->detail->bathroom }}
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
                    </section>
                @endforeach


            </div>
        </section>

        <!-- Banner -->
        <section id="ProjectsBanner" class="d-flex justify-content-start align-items-center">
            <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div class="col-12 col-md-6 text-center text-md-end my-2">
                    <p>
                        جريدتنا الالكترونية
                        <span class="d-block">كن أول من يعلم بآخر المشاريع والأخبار في بريدك</span>
                    </p>
                </div>
                <div class="col-12 col-md-6 my-2">
                    <form action="{{ url('/mail') }}" method="post"
                        class="footer__subscription__form me-auto ms-auto ms-md-0">
                        @csrf
                        <input type="email" name="mail" id="" placeholder="بريدك الإلكتروني" />
                        <button type="submit">اشترك</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- WhyUs Section -->
        <section id="WhyUs" class="d-flex align-items-center justify-content-center">
            <div class="container d-flex align-items-start justify-content-between flex-column py-5">
                <p class="sub-heading wow fadeInDown">الاختيار الذي يصنع الفرق!</p>
                <h2 class="projects__heading wow fadeInDown" data-wow-delay="0.2s">
                    لماذا همم الشرق العقارية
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
                                <p>
                                    إن الشركة تتمتع بسجل حافل في السوق العقاري، فهذا يعني أنها
                                    تقدم خدمات موثوقة وتعمل بشفافية تامة مع العملاء.
                                </p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="0.6s">
                                <p>تنوع المشاريع العقارية</p>
                                <p>
                                    توفر الشركة مجموعة متنوعة من العقارات مثل الشقق، الفلل،
                                    الأراضي، والعقارات التجارية التي تلبي مختلف احتياجات
                                    العملاء.
                                </p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="0.8s">
                                <p>الأسعار التنافسية</p>
                                <p>
                                    تقدم الشركة أسعارًا تنافسية ومزايا مالية مميزة تجعلها خيارًا
                                    اقتصاديًا ومناسبًا لجميع الميزانيات.
                                </p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="1s">
                                <p>خدمات ما بعد البيع</p>
                                <p>
                                    توفر الشركة خدمات دعم ممتازة بعد إتمام عملية البيع، مثل
                                    الصيانة أو الاستشارات العقارية.
                                </p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="1.2s">
                                <p>التزام بمعايير الجودة</p>
                                <p>
                                    تحرص الشركة على تقديم مشاريع بجودة عالية، سواء من حيث البناء
                                    أو التصميم أو الموقع.
                                </p>
                            </li>
                            <li class="wow fadeInDown" data-wow-delay="1.4s">
                                <p>الموقع الاستراتيجي للمشاريع</p>
                                <p>
                                    غالبًا ما تختار الشركة مواقع مميزة لمشاريعها بالقرب من
                                    الخدمات والمرافق الحيوية.
                                </p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>
    </main>
@endsection
@push('script')
    <!-- Filter Script -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const buttons = document.querySelectorAll(".nav-btn");
            const tabs = document.querySelectorAll(".tab");

            buttons.forEach((button) => {
                button.addEventListener("click", function() {
                    buttons.forEach((btn) => btn.classList.remove("active"));
                    this.classList.add("active");
                    const targetSection = this.classList[1].replace("-tab", "");
                    tabs.forEach((tab) => tab.classList.remove("active"));
                    document.getElementById(targetSection).classList.add("active");
                });
            });
            document.getElementById("all").classList.add("active");
        });
    </script>
@endpush
