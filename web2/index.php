<?php
$errors = [];
$data = [
  'full_name' => '', 'usn' => '', 'email' => '', 'phone' => '',
  'dob' => '', 'gender' => 'Male', 'department' => '',
  'semester' => '', 'address' => ''
];
$workshops = $_POST['workshops'] ?? [];
if (!is_array($workshops)) $workshops = [];
$submitted = (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST');

if ($submitted) {
  foreach ($data as $key => $value) {
    $data[$key] = trim($_POST[$key] ?? '');
  }
  if ($data['full_name'] === '') $errors[] = 'Full name is required.';
  if ($data['usn'] === '') $errors[] = 'University Seat Number is required.';
  if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid college/personal email address.';
  if (!preg_match('/^[0-9]{10}$/', $data['phone'])) $errors[] = 'Mobile number must contain exactly 10 digits.';
  if ($data['dob'] === '') $errors[] = 'Date of birth is required.';
  if (!in_array($data['gender'], ['Male', 'Female', 'Other'], true)) $errors[] = 'Select a valid gender.';
  if ($data['department'] === '') $errors[] = 'Department / branch is required.';
  if ($data['semester'] === '') $errors[] = 'Current semester is required.';
  if (count($workshops) === 0) $errors[] = 'Select at least one workshop track.';
  if ($data['address'] === '') $errors[] = 'Residential / hostel address is required.';
}

function safe($value) {
  return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$departments = [
  'Computer Science & Engineering (CSE)',
  'Information Science & Engineering (ISE)',
  'Artificial Intelligence & Machine Learning (AI & ML)',
  'Mechanical Engineering',
  'Civil Engineering'
];
$semesters = ['1st Semester', '2nd Semester', '3rd Semester', '4th Semester', '5th Semester', '6th Semester', '7th Semester', '8th Semester'];
$tracks = [
  'Full-Stack Web Development',
  'Applied Machine Learning & OCR',
  'Cloud Deployment & DevOps',
  'Cybersecurity & Cryptography'
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Online Student Registration Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="page">
    <section class="form-card">
      <header class="heading">
        <p class="institution">SMVITM · DEPT. OF CSE</p>
        <h1>Online Student Registration Form</h1>
        <p>Fill in your academic and personal details below to register for the Technical Workshop.</p>
      </header>

      <?php if ($submitted && !$errors): ?>
        <section class="success">
          <h2>Registration Successful</h2>
          <p>The application details are shown below.</p>
          <dl class="result">
            <div><dt>Full Name</dt><dd><?= safe($data['full_name']) ?></dd></div>
            <div><dt>University Seat Number</dt><dd><?= safe($data['usn']) ?></dd></div>
            <div><dt>Email</dt><dd><?= safe($data['email']) ?></dd></div>
            <div><dt>Mobile Number</dt><dd><?= safe($data['phone']) ?></dd></div>
            <div><dt>Date of Birth</dt><dd><?= safe($data['dob']) ?></dd></div>
            <div><dt>Gender</dt><dd><?= safe($data['gender']) ?></dd></div>
            <div><dt>Department / Branch</dt><dd><?= safe($data['department']) ?></dd></div>
            <div><dt>Current Semester</dt><dd><?= safe($data['semester']) ?></dd></div>
            <div><dt>Workshop Track / Events</dt><dd><?= safe(implode(', ', $workshops)) ?></dd></div>
            <div><dt>Residential / Hostel Address</dt><dd><?= nl2br(safe($data['address'])) ?></dd></div>
          </dl>
          <a class="button secondary" href="index.php">Submit another response</a>
        </section>
      <?php else: ?>
        <?php if ($errors): ?>
          <div class="errors" role="alert">
            <strong>Please correct the following:</strong>
            <ul><?php foreach ($errors as $error): ?><li><?= safe($error) ?></li><?php endforeach; ?></ul>
          </div>
        <?php endif; ?>

        <form id="registrationForm" method="POST" action="index.php" novalidate>
          <div class="grid">
            <label>Full Name <span class="required">*</span>
              <input type="text" name="full_name" placeholder="Enter full name" value="<?= safe($data['full_name']) ?>" required>
            </label>
            <label>University Seat Number (USN) <span class="required">*</span>
              <input type="text" name="usn" placeholder="Enter USN" value="<?= safe($data['usn']) ?>" required>
            </label>
            <label>College / Personal Email <span class="required">*</span>
              <input type="email" name="email" placeholder="Enter email address" value="<?= safe($data['email']) ?>" required>
            </label>
            <label>Mobile Number <span class="required">*</span>
              <input type="tel" name="phone" placeholder="Enter 10-digit mobile number" maxlength="10" value="<?= safe($data['phone']) ?>" required>
            </label>
            <label>Date of Birth <span class="required">*</span>
              <input type="date" name="dob" value="<?= safe($data['dob']) ?>" required>
            </label>
            <fieldset class="gender">
              <legend>Gender <span class="required">*</span></legend>
              <div class="radio-row">
                <?php foreach (['Male', 'Female', 'Other'] as $option): ?>
                  <label class="radio"><input type="radio" name="gender" value="<?= safe($option) ?>" <?= $data['gender'] === $option ? 'checked' : '' ?>> <?= safe($option) ?></label>
                <?php endforeach; ?>
              </div>
            </fieldset>
            <label>Department / Branch <span class="required">*</span>
              <select name="department" required>
                <option value="">Select department</option>
                <?php foreach ($departments as $option): ?>
                  <option value="<?= safe($option) ?>" <?= $data['department'] === $option ? 'selected' : '' ?>><?= safe($option) ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <label>Current Semester <span class="required">*</span>
              <select name="semester" required>
                <option value="">Select semester</option>
                <?php foreach ($semesters as $option): ?>
                  <option value="<?= safe($option) ?>" <?= $data['semester'] === $option ? 'selected' : '' ?>><?= safe($option) ?></option>
                <?php endforeach; ?>
              </select>
            </label>
          </div>

          <fieldset class="workshops">
            <legend>Workshop Track / Events Interested <span class="required">*</span></legend>
            <div class="track-grid">
              <?php foreach ($tracks as $track): ?>
                <label class="check"><input type="checkbox" name="workshops[]" value="<?= safe($track) ?>" <?= in_array($track, $workshops, true) ? 'checked' : '' ?>> <?= safe($track) ?></label>
              <?php endforeach; ?>
            </div>
          </fieldset>

          <label class="full">Residential / Hostel Address <span class="required">*</span>
            <textarea name="address" rows="3" placeholder="College Hostel, SMVITM Campus, Bantakal, Udupi - 574115" required><?= safe($data['address']) ?></textarea>
          </label>
          <button class="button" type="submit">Submit Application</button>
        </form>
      <?php endif; ?>
    </section>
  </main>
  <script src="script.js"></script>
</body>
</html>
