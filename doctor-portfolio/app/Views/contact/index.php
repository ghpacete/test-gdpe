<?php
/** @var string $title */
/** @var string $metaDescription */
/** @var array $errors */
/** @var array $old */
/** @var string|null $success */

ob_start();
?>
<h1>Contact</h1>
<p>Use the form below to request an appointment or ask a question.</p>

<?php if (!empty($success)): ?>
  <div class="alert success"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<form method="post" action="/contact" class="contact-form">
  <div class="form-group<?= isset($errors['name']) ? ' has-error' : '' ?>">
    <label for="name">Full Name</label>
    <input id="name" name="name" type="text" value="<?= htmlspecialchars($old['name'] ?? '') ?>" required />
    <?php if (isset($errors['name'])): ?><div class="error"><?= htmlspecialchars($errors['name']) ?></div><?php endif; ?>
  </div>

  <div class="form-group<?= isset($errors['email']) ? ' has-error' : '' ?>">
    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" required />
    <?php if (isset($errors['email'])): ?><div class="error"><?= htmlspecialchars($errors['email']) ?></div><?php endif; ?>
  </div>

  <div class="form-group<?= isset($errors['message']) ? ' has-error' : '' ?>">
    <label for="message">Message</label>
    <textarea id="message" name="message" rows="6" required><?= htmlspecialchars($old['message'] ?? '') ?></textarea>
    <?php if (isset($errors['message'])): ?><div class="error"><?= htmlspecialchars($errors['message']) ?></div><?php endif; ?>
  </div>

  <button type="submit" class="button">Send</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layouts/main.php';
?>