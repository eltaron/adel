@extends('web.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files') }}/assets/css/project-details.css" />
    <style>
        video::-internal-media-controls-download-button {
            display: none;
        }

        video::-webkit-media-controls-enclosure {
            overflow: hidden;
        }
    </style>
@endpush
@section('content')
    <main>
        <!-- Hero Section -->
        <section id="ProjectDetailsHero" class="d-flex align-items-center justify-content-center">
            <img class="project__image" src="{{ env('APP_URL') . $data->image[0]->img }}" alt="" />
            <div class="container d-flex flex-column align-items-center justify-content-center gap-2">
                <h3 class="wow fadeInDown">مشروع</h3>
                <h2 class="wow fadeInUp">{{ $data->title }}</h2>
            </div>
        </section>
        <!-- Specs Section -->
        <section id="ProjectDetailsSpecs" class="d-flex align-items-center justify-content-center mt-3">
            <div class="container d-flex align-items-start justify-content-between flex-column flex-md-row py-3">
                <div class="col-12 col-md-6 py-2 ps-2">
                    <p class="text-center text-md-end wow fadeInRight">{!! $data->description !!}
                    </p>
                </div>
                <div
                    class="col-12 col-md-6 py-2 d-flex flex-column align-items-center align-items-md-end justify-content-between wow fadeInLeft">
                    <div class="project__info d-flex align-items-center justify-content-between w-100 mb-2">
                        <div class="project__info__item">
                            {{ $data->n_model }}
                            <span class="d-block"> عدد النماذج</span>
                        </div>
                        <div class="project__info__item">
                            {{ $data->n_unit }}
                            <span class="d-block"> عدد الوحدات</span>
                        </div>
                        <div class="project__info__item">
                            {{ $data->area }}
                            <span class="d-block"> مساحة البناء (م2)</span>
                        </div>
                    </div>
                    <div class="project__info__ctas d-flex flex-wrap align-items-center justify-content-center gap-2">
                        <a href="#interest" class="solid-btn text-center cta-item">
                            سجــــــــــــــــــــــل اهتمامـــــــــــــــــــــك
                            بالمشـــــــــــــــــــــــــروع
                        </a>
                        <a href="{{ $data->detail?->location }}" target="_blank"
                            class="outline-btn text-center cta-item">احصل على الاتجاهات</a>
                        <button class="outline-btn cta-item" data-bs-toggle="modal" data-bs-target="#videoModal">
                            فيديو المشروع
                        </button>

                    </div>
                </div>
            </div>
        </section>

        <!-- Gallery Section -->
        <div id="ProjectGallery" class="d-flex align-items-center justify-content-center">
            <div class="container d-flex flex-column align-items-center justify-content-between gap-3 my-3 wow fadeInUp">
                <h3 class="text-end ms-auto">معرض الصور</h3>
                <div class="gallery__grid">
                    <div class="gallery__grid__item">
                        <img src="{{ env('APP_URL') . $data->image[0]->img }}" alt="" srcset="" />
                    </div>
                    <div class="gallery__grid__item">
                        <img src="{{ env('APP_URL') . $data->image[1]->img ?? '' }}" alt="" srcset="" />
                    </div>
                    <div class="gallery__grid__item">
                        <img src="{{ env('APP_URL') . $data->image[2]->img ?? '' }}" alt="" srcset="" />
                    </div>
                </div>
                {{-- <button class="outline-btn px-5 mx-auto">
                    المزيــــــــــــــــــــــــد
                </button> --}}
            </div>
        </div>

        <!-- Inquiry Section -->
        <section id="Inquiry">
            <div class="container">
                <div class="main-container wow fadeIn" data-wow-delay="0.4s">
                    <div class="row">
                        <!-- Specifications Section -->
                        <div class="col-md-6">
                            <h3 class="text-end section-title">المواصفات</h3>

                            <div class="row flex-wrap">
                                <div class="spec-item">
                                    <span class="spec-icon"><img
                                            src="{{ env('APP_URL') . asset('web_files') }}/images/parking.svg" /></span>
                                    <span class="ms-2">موقف سيارات</span>
                                    <span>{{ $data->detail?->parking }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-icon"><img
                                            src="{{ env('APP_URL') . asset('web_files') }}/images/repo.svg" /></span>
                                    <span class="ms-2">مستودع</span>
                                    <span>{{ $data->detail?->warehouse }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-icon"><img
                                            src="{{ env('APP_URL') . asset('web_files') }}/images/elevator.svg" /></span>
                                    <span class="ms-2">مصعد</span>
                                    <span>{{ $data->detail?->elevator }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-icon"><img
                                            src="{{ env('APP_URL') . asset('web_files') }}/images/floorMaterial.svg" /></span>
                                    <span class="ms-2">الأرضيات</span>
                                    <span>{{ $data->detail?->floor_material }}</span>
                                </div>
                                <div class="spec-item">
                                    <span class="spec-icon"><img
                                            src="{{ env('APP_URL') . asset('web_files') }}/images/bathrooms.svg" /></span>
                                    <span class="ms-2">مراحيض</span>
                                    <span>{{ $data->detail?->bathroom }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-icon"><img
                                            src="{{ env('APP_URL') . asset('web_files') }}/images/windows.svg" /></span>
                                    <span class="ms-2">النوافذ</span>
                                    <span>{{ $data->detail?->window_material }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-icon"><img
                                            src="{{ env('APP_URL') . asset('web_files') }}/images/cool.svg" /></span>
                                    <span class="ms-2">نظام تبريد</span>
                                    <span>{{ $data->detail?->cooling_sys }}</span>
                                </div>

                                <div class="spec-item">
                                    <span class="spec-icon"><img
                                            src="{{ env('APP_URL') . asset('web_files') }}/images/warm.svg" /></span>
                                    <span class="ms-2">نظام تدفئة</span>
                                    <span>{{ $data->detail?->heating_sys }}</span>
                                </div>
                            </div>

                            <h3 class="text-end mt-3 section-title">الموقع</h3>
                            <div class="map-container">
                                <iframe src="{{ $data->detail?->location }}" width="500" height="270"
                                    style="border: 0" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>

                        <!-- Contact Form Section -->
                        <div id="interest" class="col-md-6">
                            <div class="form-container">
                                <h4 class="text-end mb-3">هل أنت مهتم بهذا المشروع ؟</h4>
                                <p class="text-end text-muted mb-4">
                                    اترك لنا رسالة استفسارات و سنتواصل معك في أسرع وقت.
                                </p>

                                <form action="{{ url('/project') }}" method="post">
                                    @csrf
                                    <input type="hidden" value="{{ $data->id }}" name="project_id">
                                    <input name="name" type="text" class="form-control" placeholder="الاسم" />
                                    <input name="email" type="email" class="form-control"
                                        placeholder="بريد إلكتروني" />
                                    <input name="phone" type="tel" dir="rtl" class="form-control"
                                        placeholder="رقم الهاتف" />
                                    <textarea name="massage" class="form-control" placeholder="الاستفسار"></textarea>

                                    <div
                                        class="d-flex flex-column flex-sm-row align-items-center-justify-content-between gap-3">
                                        <div
                                            class="form-check text-end mb-3 d-flex align-items-center justify-content-center gap-2">
                                            <input class="form-check-input" type="checkbox" id="terms" />
                                            <label class="form-check-label text-muted small" for="terms">
                                                أوافق على تلقي عروض ترويجية من المعلومات التسويقية
                                                لدينا
                                            </label>
                                        </div>

                                        <button type="submit" class="solid-btn submit-btn">
                                            إرســــال
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    @if (isset($data->vedio->vid))
        <!-- Video Modal -->
        <div class="modal fade" id="videoModal" tabindex="-1" aria-labelledby="videoModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow-lg" style="background-color: #000;">
                    <div class="modal-header border-0">
                        <h5 class="modal-title text-white" id="videoModalLabel">مشاهدة فيديو المشروع</h5>
                        <button type="button" class="btn-close btn-close-white m-0" data-bs-dismiss="modal"
                            aria-label="إغلاق"></button>
                    </div>
                    <div class="modal-body text-center p-0">
                        <video id="projectVideo" width="100%" controls controlsList="nodownload"
                            style="max-height:80vh;" oncontextmenu="return false;" ondragstart="return false;">
                            <source src="{{ env('APP_URL') . asset($data->vedio->vid) }}" type="video/mp4">
                            متصفحك لا يدعم تشغيل الفيديو.
                        </video>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
@push('script')
@endpush
