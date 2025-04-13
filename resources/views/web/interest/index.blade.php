@extends('web.layouts.app')
@push('style')
    <link rel="stylesheet" href="{{ env('APP_URL') . asset('web_files') }}/assets/css/inquiry.css" />
@endpush
@section('content')
    <main>
        <!-- Hero Section -->
        <section id="inquery">
            <div class="container pb-5">
                <div class="row h-100 w-100 align-items-center">
                    <div class="col-md-6 py-4">
                        <h2>ابحث عن شقتك المثالية معنــــــــــا!</h2>
                        <p class="text-end">
                            في همم الشرق العقارية، نوفر لك خدمة البحث المخصص عن العقارات،
                            حيث يمكنك مشاركة تفاصيل متطلباتك وسنتولى مهمة العثور على الشقة
                            المناسبة لك. سواء كنت تبحث عن موقع مميز، مساحة معينة، ميزانية
                            محددة، أو مواصفات خاصة، نحن ملتزمون بتقديم أفضل الخيارات لك.
                        </p>
                    </div>
                    <div class="col-md-6 inqury">
                        <div class="bg">
                            <h3>لم تجد الشقة التي تبحث عنها على موقعنا؟</h3>
                            <p>لا تقلق، نحن هنا لمساعدتك!</p>
                            <form action="{{ url('/interest') }}" method="post">
                                @csrf
                                <div class="row">
                                    <div class="col-12">
                                        <input type="text" name="name" placeholder="الاسم " />
                                    </div>
                                    <div class="col-12">
                                        <input type="email" name="email" placeholder="البريد الالكتروني" />
                                    </div>
                                    <div class="col-12">
                                        <input type="text" name="phone" placeholder="رقم الجوال" />
                                    </div>
                                    <div class="col-12">
                                        <input type="text" name="area" placeholder="مساحة الشقة المراد شرائها" />
                                    </div>
                                    <div class="col-12">
                                        <input type="text" name="address" placeholder="عنوان الشقة المراد شرائها" />
                                    </div>
                                    <div class="col-12">
                                        <textarea name="notes" id="" cols="30" rows="10" placeholder="تفاصيل اخري"></textarea>
                                    </div>
                                    <div class="col-12 col-lg-8 d-flex p-0 align-items-center my-2">
                                        <input type="checkbox" class="checkbox mb-0" style="width: 10%" name="policy_accept"
                                            id="" required />
                                        <label for="">بالضغط هنا فإنك توافق على سياسات الخصوصية لدينا</label>
                                    </div>
                                    <div class="col-12 col-lg-4 text-start p-0  my-2">
                                        <button type="submit" class="solid-btn2 px-5 contact__button">
                                            ارسل
                                        </button>
                                    </div>
                            </form>
                        </div>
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
