@extends('web.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files') }}/assets/css/newsdetails.css" />
@endpush
@section('content')
    <main>
        <section id="newsdetails">
            <div class="container mt-5">
                <div class="row w-100 align-items-end">
                    @include('web.includes.message')
                    <div class="col-md-6">
                        <h5>{{ \Carbon\Carbon::parse($data->created_at)->locale('ar')->isoFormat('D MMMM YYYY') }}</h5>
                        <h3>
                            {{ $data->title }}
                        </h3>
                    </div>
                    <div class="col-md-6">
                        <img class="news__image w-100 rounded" src="{{ env('APP_URL') . $data->img }}" alt="News Image" />
                    </div>
                </div>
                <p id="content" class="my-5">{!! $data->discription !!}
                </p>
                <hr />
                <div id="share">
                    <h6>شارك هذا الخبر</h6>
                    <ul>
                        <li>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}"
                                target="_blank"><i class="fab fa-x-twitter"></i></a>
                        </li>
                        <li>
                            <a href="https://wa.me/?text={{ urlencode('Check out this amazing website: ' . url()->current()) }}"
                                target="_blank"><i class="fab fa-whatsapp"></i></a>
                        </li>
                        <li>
                            <a href="https://www.instagram.com/" target="_blank"><i class="fab fa-instagram"></i></a>
                        </li>
                        <li>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                target="_blank"><i class="fab fa-facebook"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </section>
        <section id="allNews" class="d-flex flex-column align-items-center justify-content-center py-5">
            <div class="container d-flex flex-column justify-content-center align-items-start">
                <div class="projects__content">
                    <p class="sub-heading">احدث اخبار همم العقارية</p>
                </div>
                <div class="row align-items-center justify-contetn-between">
                    @forelse ($news as $item)
                        <div class="col-12 col-md-6 col-lg-4 project__card__wrapper wow fadeInUp" data-wow-delay="0.1s">
                            <div class="news__card">
                                <div class="news__card__top">
                                    <img class="news__image" src="{{ env('APP_URL') . $item->img }}" alt="News Image" />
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
