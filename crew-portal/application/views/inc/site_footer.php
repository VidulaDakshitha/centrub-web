<div id="footer">
  <div class="footer-middle-section">
    <div class="container">
      <div class="row">
        <div class="col-xl-2 col-lg-2 col-md-3">
          <div class="footer-links">
            <ul>
              <li><a href="<?= PREDOMAIN ?>"><span>Home </span></a></li>
              <li><a href="<?= PREDOMAIN ?>#about-us"><span>About Us</span></a></li>
              <li><a href="<?= PREDOMAIN ?>/Crew-Management"><span>Crew Management</span></a></li>
              <li><a href="<?= PREDOMAIN ?>/media/Signed Quality Policy.pdf" download><span>Quality Policy</span></a></li>
            </ul>
          </div>
        </div>

        <div class="col-xl-3 col-lg-2 col-md-3">
          <div class="footer-links">
            <ul>
              <li><a href="<?= PREDOMAIN ?>/Ceylon-Seafarer-Development-Program"><span>Ceylon Seafarer Development Program (CSDP)</span></a></li>
              <li><a href="<?= PREDOMAIN ?>/Centrum-Cadetship-Program"><span>Centrum Cadetship Program (CCP)</span></a></li>
              <li><a href="<?= PREDOMAIN ?>/media/Centrum Marine l Company Profile.pdf" download><span>Download Brochure</span></a></li>
            </ul>
          </div>
        </div>


        <div class="col-xl-2 col-lg-2 col-md-3">
          <div class="footer-links">
            <ul>
              <li><a href="<?=base_url('Jobs') ?>"><span>Vacancies</span></a>
              </li>
              <li><a href="<?= PREDOMAIN ?>/Ship-Broking"><span>Ship Broking</span></a>
              </li>
              <li>
                <a href="<?= PREDOMAIN ?>/Trading-Facilitation"><span>Trading Facilitation</span></a>
              </li>
              <li>
                <a href="<?= PREDOMAIN ?>/Contact-Us"><span>Contact Us</span></a>
              </li>
            </ul>
          </div>
        </div>

        <div class="col-xl-2 col-lg-2 col-md-3">
          <div class="footer-links">
            <ul>
              <li><a href="<?= base_url('Upload-Your-CV')?>"><span>Upload Your CV </span></a>
              </li>
              <li>
                <a href="<?=base_url('User/Register') ?>"><span> Create Your CV</span></a>
              </li>
              <li>
                <a href="<?= base_url('User/Sign-In')?>"><span>Log In</span></a>
              </li>
              <li>
                <a href="<?= base_url('User/Sign-In')?>"><span>My Account</span></a>
              </li>
            </ul>
          </div>
        </div>


        <div class="col-xl-3 col-lg-4 col-md-12">

          <h3 style="color:#fff; margin-bottom: 14px; line-height: 1.2; letter-spacing: -0.3px;"><i class="icon-feather-mail"></i> Sign Up For a Newsletter</h3>
          <p>Weekly breaking news, analysis and cutting edge advices on job searching.</p>
          <p id="req" class="alert alert-success" style="color: green"></p>
          <form action="" method="post" class="newsletter">

            <input type="email" name="form[email]" placeholder="Enter your email address" id="eml">

            <button type="button" class="news-btn" onclick="sendemail(this)"><i class="fas fa-arrow-right"></i></button>

          </form>

        </div>


      </div>
    </div>
  </div>
  <div class="footer-bottom-section">
    <div class="container">
      <div class="row">
        <div class="col-xl-12">
          &copy; 2021 <strong>Centrum Marine Consultancy</strong>. All Rights Reserved.
        </div>
      </div>
    </div>
  </div>
</div>
