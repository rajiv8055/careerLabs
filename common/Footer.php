  <footer id="footer" class="footer dark-background">

      <div class="container footer-top">
          <div class="row gy-4">
              <div class="col-lg-4 col-md-6 footer-about">
                  <a href="index.html" class="logo d-flex align-items-center">
                      <span class="sitename">Company</span>
                  </a>
                  <div class="footer-contact pt-3">
                      <p>506, A wing, Tulsi Sonata Building, </p>
                      <p>Sai Nagar, Old Panvel - 410206</p>
                      <p class="mt-3"><strong>Phone:</strong> <span>+91 9833963786</span></p>
                      <p><strong>Email:</strong> <span>careerscopelabs@gmail.com</span></p>
                  </div>
                 
              </div>

              <div class="col-lg-2 col-md-3 footer-links">
                  <h4>Useful Links</h4>
                  <ul>
                      <li><a href="index.php">Home</a></li>
                      <li><a href="about.php">About us</a></li>
                      <li><a href="our-services.php">Services</a></li>
                      <li><a href="courses.php">Internship Courses</a></li>
                      <li><a href="contact.php">Contact</a></li>
                  </ul>
              </div>

              <div class="col-lg-3 col-md-4 footer-links">
                  <h4>Our Services</h4>
                  <ul>
                      <li><a href="service-details.php">Insilico Online Certificate and Internship Course</a></li>
                      <li><a href="service-details-aI-tools.php">AI Tools For Research</a></li>
                      <li><a href="service-details-bioformatics.php">Training in Basic and Advanced Bio-Informatics</a></li>
                      <li><a href="service-details-sample-analysis.php">Sample Analysis Services</a></li>
                      <li><a href="service-details-researchpaper-thesis.php">Assitance with Research Paper Writing and Thesis Writing</a></li>
                      <li><a href="service-details-AcademicCreditColabritive.php">Acadmic Collaborative Credit Courses</a></li>
                      <li><a href="service-details-bioStaticalAnalysisResearchWork.php">Bio-Statistical Analysis of Research Work</a></li>
                  </ul>
              </div>

              <div class="col-lg-3 col-md-3 footer-newsletter">
                  <!-- <h4>Our Newsletter</h4>
                  <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
                  <form action="forms/newsletter.php" method="post" class="php-email-form">
                      <div class="newsletter-form"><input type="email" name="email"><input type="submit"
                              value="Subscribe"></div>
                      <div class="loading">Loading</div>
                      <div class="error-message"></div>
                      <div class="sent-message">Your subscription request has been sent. Thank you!</div>
                  </form> -->

                  <h4 >Website Visitors Count</h4>
                  <div class="visitor-counter">
                      <span>0</span>
                      <span>0</span>
                      <span>0</span>
                      <span>0</span>
                      <span>0</span>
                      <span>0</span>
                      <span>0</span>
                      <span>0</span>
                  </div>
                  <h4 class="mt-4">Social Media Links</h4>
                  <div class="social-links d-flex mt-2">
                      <a href="#"><i class="bi bi-twitter-x"></i></a>
                      <a href="#"><i class="bi bi-facebook"></i></a>
                      <a href="#"><i class="bi bi-instagram"></i></a>
                      <a href="#"><i class="bi bi-linkedin"></i></a>
                  </div>
              </div>

          </div>
      </div>

      <div class="container copyright text-center">
          <p>© <span>Copyright</span> <strong class="px-1 sitename">Career Scope Labs</strong> <span>All Rights
                  Reserved</span></p>
          <div class="credits">
              Designed by <a href="#">CapStone</a>
          </div>
      </div>

  </footer>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
      function counter() {

          $.ajax({
              url: "visitor_counter_data.php",
              type: "POST",
              dataType: "json",
              success: function(response) {
                  if (response.counter !== undefined) {
                      let count = response.counter.toString().padStart(8, '0'); // Ensure 7 digits
                      let digits = count.split(""); // Split each digit

                      $(".visitor-counter span").each(function(index) {
                          $(this).text(digits[index]); // Update each <span> with the respective digit
                      });
                  } else {
                      alert("Error")
                      console.log("Error:", response.error);
                  }
              }
          });
      }

      counter();
  </script>