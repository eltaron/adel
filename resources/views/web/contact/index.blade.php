@extends('web.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files') }}/assets/css/contact.css" />
@endpush
@section('content')
    <main>
        <!-- Banner -->
        <section id="contactBanner">
            <div id="overlay" class="d-flex justify-content-start align-items-center">
                <div class="container d-flex flex-column justify-content-start align-items-center align-items-sm-start">
                    <div class="banner__content__contact text-center m-auto">
                        <p class="wow fadeInDown">
                            تواصل معنا <br />
                            نحن هنا لخدمتك!
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section id="contact">
            <div class="container text-center my-5">
                <div class="row contactDetail mb-5">
                    <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                        <i class="fas fa-map-marker-alt"></i>
                        <h3>الموقع</h3>
                        <p>
                            مدينة الخبر، المنطقة الشرقية، <br />
                            المملكة العربية السعودية.
                        </p>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-delay="0.3s">
                        <i class="fas fa-phone"></i>
                        <h3>الهاتف</h3>
                        <p>054666095</p>
                    </div>
                    <div class="col-md-4 wow fadeInUp" data-wow-delay="0.5s">
                        <i class="fas fa-envelope"></i>
                        <h3>البريد الالكتروني</h3>
                        <p>hem.shrq@gmail.com</p>
                    </div>
                </div>
                <div class="row contact">
                    <div class="col-12">
                        <h2 class="section__title wow fadeIn" data-wow-delay="0.5s">
                            فريقنا المختص جاهز لمساعدتك!
                        </h2>
                        <p class="wow fadeIn" data-wow-delay="0.8s">
                            نحن في همم الشرق العقارية على استعداد للإجابة على استفساراتك
                            وتقديم الدعم الذي تحتاجه. سواء كنت تبحث عن معلومات حول مشاريعنا،
                            فرص الاستثمار، أو أي استفسار آخر، لا تتردد في التواصل معنا.
                        </p>
                    </div>
                    <div class="col-12">
                        <form action="{{ url('/contact') }}" method="post" class="wow fadeIn" data-wow-delay="0.8s">
                            @csrf
                            <div class="row my-3">
                                <div class="col-12 col-md-6">
                                    <input type="text" name="fr" placeholder="الاسم الاول" />
                                </div>
                                <div class="col-12 col-md-6">
                                    <input type="text" name="ls" placeholder="الاسم الاخير" />
                                </div>
                                <div class="col-12 col-md-6">
                                    <input type="email" name="email" placeholder="البريد الالكتروني" />
                                </div>
                                <div class="col-12 col-md-6">
                                    <input type="text" name="phone" placeholder="رقم الجوال" />
                                </div>
                                <div class="col-12">
                                    <textarea name="massage" id="" cols="30" rows="10" placeholder="الرسالة" required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="solid-btn px-5">
                                        إرســال
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="map text-center my-5 wow fadeIn" data-wow-delay="0.5s">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d229114.54949266848!2d50.00024161715559!3d26.199448532267468!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e49e839e8ef58d9%3A0xef778812d8b6aad1!2sAl%20Khobar%20Saudi%20Arabia!5e0!3m2!1sen!2seg!4v1743084448085!5m2!1sen!2seg"
                        width="100%" height="450" style="border: 0" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>
    </main>
@endsection
@push('script')
@endpush
