<?php
/** @var string $title */
/** @var string $metaDescription */

ob_start();
?>
<h1>About Dr. Jane Doe, MD</h1>
<p>Dr. Jane Doe is a board-certified physician in General Medicine with a decade of experience serving diverse patient populations.</p>

<h2>Training & Credentials</h2>
<ul>
  <li>MD, State University School of Medicine</li>
  <li>Residency in Internal/General Medicine</li>
  <li>Board Certified, ABIM equivalent</li>
</ul>

<h2>Care Philosophy</h2>
<p>Patient-centered, evidence-based, and preventive. Dr. Doe believes in collaborative decision-making and clear communication.</p>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>