<?php
require_once 'includes/header.php';
?>
<style>
.about-hero-bg {
  background: url('assets/WhatsApp-Image-2025-07-27-at-17.58.05_010dd06b.jpg') center center/cover no-repeat;
  min-height: 100vh;
  position: relative;
  display: flex;
  align-items: center;
  justify-content: flex-start;
}
.about-overlay {
  position: absolute;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(255,255,255,0.18);
  z-index: 1;
}
.about-content {
  position: relative;
  z-index: 2;
  display: flex;
  align-items: flex-start;
  justify-content: flex-start;
  width: 100vw;
  min-height: 100vh;
  padding: 0 0;
  margin: 0;
}
.about-text {
  background: rgba(255,255,255,0.8);
  border-radius: 8px;
  padding: 2.5rem 2.5rem 2.5rem 2.5rem;
  box-shadow: 0 4px 24px 0 rgba(31,38,135,0.08);
  display: flex;
  flex-direction: column;
  justify-content: center;
  width: 100%;
  max-width: 700px;
  margin-left: 4vw;
  margin-top: 7vh;
}
.about-text h1 {
  font-family: 'Montserrat', sans-serif;
  font-size: 3rem;
  font-weight: 800;
  color: #c13e8a;
  margin-bottom: 1.2rem;
  letter-spacing: 1px;
}
.about-text p {
  font-size: 1.18rem;
  color: #333;
  margin-bottom: 2.2rem;
  max-width: 600px;
}
.about-text .btn {
  background: #c13e8a;
  color: #fff;
  font-weight: 600;
  border-radius: 8px;
  padding: 0.7rem 2.2rem;
  font-size: 1.08rem;
  box-shadow: 0 2px 8px 0 rgba(31,38,135,0.07);
  border: none;
  transition: background 0.2s, color 0.2s;
  align-self: flex-start;
}
.about-text .btn:hover {
  background: #a02c6e;
  color: #fff;
}
@media (max-width: 991px) {
  .about-content {
    flex-direction: column;
    text-align: center;
    padding: 2rem 0;
    justify-content: center;
  }
  .about-text {
    margin: 0 auto;
    padding: 2rem 1rem;
  }
}
</style>
<div class="about-hero-bg">
  <div class="about-overlay"></div>
  <div class="about-content">
    <div class="about-text">
      <h1>FASHION.</h1>
      <p>Welcome to our fashion platform! This site was created by Tareq Sujat, a passionate web developer and designer. With a background in computer science and a love for building beautiful, user-friendly websites, Tareq designed this platform to make online shopping easy and enjoyable for everyone.<br><br>
      Skilled in PHP, MySQL, and modern web technologies, Tareq is dedicated to delivering high-quality digital experiences. Thank you for visiting and supporting this project!</p>
      <a href="mailto:tareq.sujat@g.bracu.ac.bd" class="btn">Read more</a>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>
