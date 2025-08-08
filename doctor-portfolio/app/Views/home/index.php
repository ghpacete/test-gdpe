<?php
/** @var string $title */
/** @var string $metaDescription */

ob_start();
?>
<section class="hero">
  <h1>Comprehensive Primary Care</h1>
  <p>10 years of experience in General Medicine providing preventive care, acute visits, and chronic disease management.</p>
  <a class="button" href="/contact">Request an Appointment</a>
</section>

<section class="features">
  <div class="feature">
    <h3>Preventive Care</h3>
    <p>Annual checkups, vaccinations, and screening to keep you healthy.</p>
  </div>
  <div class="feature">
    <h3>Chronic Conditions</h3>
    <p>Hypertension, diabetes, asthma, and more—personalized management plans.</p>
  </div>
  <div class="feature">
    <h3>Telemedicine</h3>
    <p>Convenient virtual appointments for follow-ups and minor concerns.</p>
  </div>
</section>

<section class="cta">
  <h2>New patients welcome</h2>
  <p>Insurance and self-pay accepted. Same-week appointments available.</p>
  <a class="button" href="/contact">Get in Touch</a>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>