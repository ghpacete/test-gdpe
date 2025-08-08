<?php
/** @var string $title */
/** @var string $metaDescription */

ob_start();
?>
<h1>Services</h1>
<ul class="service-list">
  <li>Annual wellness exams and preventive screening</li>
  <li>Management of chronic conditions (hypertension, diabetes, asthma)</li>
  <li>Acute care for minor illnesses and injuries</li>
  <li>Women’s and men’s health</li>
  <li>Vaccinations and travel medicine</li>
  <li>Telemedicine follow-ups</li>
</ul>
<p>
  To discuss your needs, please <a href="/contact">contact the clinic</a>.
</p>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';