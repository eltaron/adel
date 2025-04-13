@extends('web.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files') }}/assets/css/news.css" />
@endpush
@section('content')
    <main>
        <!-- Hero Section -->

        <section id="ProjectsHero" class="d-flex align-items-center justify-content-center">
            <div class="container d-flex flex-column align-items-center justify-content-center gap-2">
                <h3 class="wow fadeInDown">آخر الأخبار</h3>
                <h2 class="wow fadeInDown" data-wow-delay="0.2s">
                    كل جديد بين يديك!
                </h2>
                <p class="wow fadeIn" data-wow-delay="0.5s">
                    تابع أحدث التطورات في همم الشرق العقارية، من إطلاق المشاريع الجديدة
                    إلى أبرز التحديثات في قطاع العقارات. كن دائمًا على اطلاع على كل ما
                    يهمك في عالم الاستثمار والسكن العصري!
                </p>
            </div>
        </section>
        @include('web.includes.message')
        <section id="allNews" class="d-flex flex-column align-items-center justify-content-center py-5">
            <div class="container d-flex flex-column justify-content-center align-items-start">
                <div class="projects__content">
                    <p class="sub-heading wow fadeInRight">احدث اخبار همم العقارية</p>
                </div>
                <div class="row align-items-center justify-contetn-between">
                    @forelse ($data as $item)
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
