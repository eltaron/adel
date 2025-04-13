    <!-- Footer Section -->
    <footer id="Footer">
        <div class="container">
            <div class="text-center text-lg-end text-white pt-5">
                <div class="text-center text-md-end mt-5">
                    <div class="row mt-3">
                        <div
                            class="col-md-3 col-lg-4 col-xl-3 d-flex flex-column align-items-center align-items-md-start justify-content-center mb-4 mb-md-0">
                            <img src="{{ env('APP_URL') . asset('web_files') }}/images/logoW.svg" class="img-fluid"
                                alt="Hemam Elsharq Logo" />
                            <div class="hero__social__icons d-flex p-0 footer__social mt-3">
                                <ul class="d-flex justify-content-center align-items-center gap-3">
                                    <li>
                                        <a href=""><i class="fa-brands fa-whatsapp"></i></a>
                                    </li>
                                    <li>
                                        <a href=""><i class="fa-brands fa-instagram"></i></a>
                                    </li>
                                    <li>
                                        <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="links col-md-2 col-lg-2 col-xl-2 mx-auto mb-4">
                            <h6>روابط مفيدة</h6>
                            <p>
                                <a href="{{ url('/') }}">الرئيسية</a>
                            </p>
                            <p>
                                <a href="{{ url('/project') }}">مشاريعنا</a>
                            </p>
                            <p>
                                <a href="{{ url('/news') }}">أخر الأخبار</a>
                            </p>
                            <p>
                                <a href="{{ url('/contact') }}">تواصل معنا</a>
                            </p>
                        </div>

                        <div class="links col-md-3 col-lg-2 col-xl-2 mx-auto mb-4">
                            <h6>الصفحات القانونية</h6>
                            <p>
                                <a href="#">سياسة الخصوصية</a>
                            </p>
                            <p>
                                <a href="#">الشروط و الاحكام</a>
                            </p>
                            <p>
                                <a href="#">المعلومات القانونية</a>
                            </p>
                        </div>

                        <div class="footer__subscription col-md-4 col-lg-3 col-xl-3 mx-auto mb-md-0 mb-4">
                            <h6>جريدتنا الإلكترونية</h6>
                            <p class="">
                                أحصل على آخر المواضيع والأخبار في بريدك
                            </p>
                            <form action="{{ url('/mail') }}" method="post" class="footer__subscription__form">
                                @csrf
                                <input type="email" name="mail" id="" placeholder="بريدك الإلكتروني">
                                <button type="submit">اشترك</button>
                            </form>
                        </div>


                    </div>
                </div>
            </div>
        </div>
        <div class="footerBottom text-center p-3">
            <span>همم الشرق العقارية</span>
            - جميع الحقوق محفوظة 2025
        </div>
    </footer>
