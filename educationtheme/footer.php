    <footer class="monocle-footer">
        <div class="container">
            <div class="footer-container">
                <!-- Left brand column -->
                <div class="footer-brand">
                    <div>
                        <a href="https://newseducate.com/" class="title">
                            <h2>NEWSEDUCATE</h2>
                        </a>
                        <p class="tagline">Read more. Live better.</p>
                        <!-- <div class="footer-buttons">
                            <button class="btn-subscribe">SUBSCRIBE</button>
                            <button class="btn-share">SHARE</button>
                        </div> -->
                    </div>
                    <p class="copyright">© 2025 NEWSEDUCATE</p>
                </div>

                <!-- Right column groups -->
                <div class="footer-columns">
                    <div class="footer-col">
                        <h3>SCHOLARSHIPS</h3>
                        <ul>
                            <li><a href="<?php echo get_category_link( get_category_by_slug('scholarship-guide')->term_id ); ?>">
                                Scholarship Guide
                            </a></li>
                            <li><a href="<?php echo get_category_link( get_category_by_slug('scholarships-grants')->term_id ); ?>">
                                Scholarships & Grants
                            </a></li>
                            <li><a href="<?php echo get_category_link( get_category_by_slug('study-abroad')->term_id ); ?>">
                                Study Abroad
                            </a></li>
                            <li><a href="<?php echo get_category_link( get_category_by_slug('scholarships-international')->term_id ); ?>">
                                Scholarships International
                            </a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h3>EDUCATION</h3>
                        <ul>
                            <li><a href="<?php echo get_category_link( get_category_by_slug('schools')->term_id ); ?>">
                                Schools
                            </a></li>
                            <li><a href="<?php echo get_category_link( get_category_by_slug('students')->term_id ); ?>">
                                Students
                            </a></li>
                            <li><a href="<?php echo get_category_link( get_category_by_slug('teachers')->term_id ); ?>">
                                Teachers
                            </a></li>
                            <li><a href="<?php echo get_category_link( get_category_by_slug('university-rankings')->term_id ); ?>">
                                University Rankings
                            </a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h3>CONTACT US</h3>
                        <ul>
                        <li><a href="<?php echo get_permalink( get_page_by_path('get-in-touch') ); ?>">
                            Get in touch
                        </a></li>
                        </ul>
                    </div>

                    <div class="footer-col">
                        <h3>LEGAL & PRIVACY</h3>
                        <ul>
                        <li>
                            <a href="<?php echo get_permalink( get_page_by_path('privacy-policy') ); ?>">
                                Privacy policy
                            </a>
                        </li>

                        <li><a href="<?php echo get_permalink( get_page_by_path('terms-conditions') ); ?>">
                            Terms & conditions
                        </a></li>
                        <li><a href="<?php echo get_permalink( get_page_by_path('cookie-policy') ); ?>">
                            Cookie policy
                        </a></li>
                        </ul>
                    </div>
                </div>

                <div class="footer-res">
                    <div class="footer-section">
                            <button class="footer-title">
                            SCHOLARSHIPS <i class="fa-solid fa-chevron-down arrow"></i>
                            </button>
                        </div>
                        <div class="footer-section">
                            <button class="footer-title">
                            EDUCATION <i class="fa-solid fa-chevron-down arrow"></i>
                            </button>
                        </div>
                        <div class="footer-section">
                            <button class="footer-title">
                            CONTACT US <i class="fa-solid fa-chevron-down arrow"></i>
                            </button>
                        </div>
                        <div class="footer-section">
                            <button class="footer-title">
                            LEGAL & PRIVACY <i class="fa-solid fa-chevron-down arrow"></i>
                            </button>
                        </div>
                    </div>
                <div>
                    <p class="copyright-bottom">© 2025 NEWSEDUCATE</p>
                </div>
            </div>
        </div>
    </footer>

  <?php wp_footer(); ?>
</body>
</html>