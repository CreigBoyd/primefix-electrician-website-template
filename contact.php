<?php
/**
 * PrimeFix Electrical Solutions — contact form handler
 * -------------------------------------------------------------------------
 * Pairs with contact.html. Set the address below, upload both files to a PHP
 * host, and requests arrive by email. No database, no dependencies.
 *
 * If your host blocks mail(), point the form at a form service instead —
 * see README.md for the one-line change.
 */

declare(strict_types=1);

$CONFIG = [
    'to'    => 'hello@primefixelectrical.com',      // where requests are sent
    'from'  => 'website@primefixelectrical.com',    // a mailbox on a domain you own
    'site'  => 'PrimeFix Electrical Solutions',
    'phone' => '(512) 555-0184',
];

$SERVICES = [
    'emergency'  => 'Emergency or dead circuit',
    'panel'      => 'Panel or service upgrade',
    'ev'         => 'EV charger install',
    'lighting'   => 'Lighting',
    'smart'      => 'Smart home',
    'commercial' => 'Commercial electrical',
    'plan'       => 'Power Care plan',
    'other'      => 'Something else',
];

$TIMINGS = [
    'next'      => 'Next available',
    'today'     => 'Today if possible',
    'scheduled' => 'A specific date: call me',
];

/* Only POST; anything else goes back to the form. */
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    header('Location: contact.html', true, 303);
    exit;
}

function cut(string $value, int $max): string
{
    return function_exists('mb_substr') ? mb_substr($value, 0, $max) : substr($value, 0, $max);
}

/** Single-line field: strips newlines so nothing can be injected into headers. */
function line(string $key, int $max = 200): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = str_replace(["\r", "\n", '%0d', '%0a'], ' ', trim($value));
    return cut($value, $max);
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$name        = line('name', 80);
$phoneRaw    = line('phone', 40);
$phoneDigits = preg_replace('/\D+/', '', $phoneRaw) ?? '';
$email       = line('email', 160);
$zip         = line('zip', 10);
$service     = line('service', 40);
$timing      = line('timing', 40);
$consent     = $_POST['consent'] ?? '';
$message     = $_POST['message'] ?? '';
$message     = is_string($message) ? cut(trim($message), 4000) : '';

/* Honeypot: humans never see it. Pretend everything worked. */
if (line('company', 100) !== '') {
    $sent = true;
    $errors = [];
    $serviceLabel = $SERVICES['other'];
    $timingLabel = $TIMINGS['next'];
    $name = $name !== '' ? $name : 'there';
} else {
    $errors = [];

    if (strlen($name) < 2) {
        $errors[] = 'Please enter your name.';
    }
    if (strlen($phoneDigits) < 10 || strlen($phoneDigits) > 15) {
        $errors[] = 'Please enter a phone number we can reach you on.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (!preg_match('/^\d{5}$/', $zip)) {
        $errors[] = 'Please enter a five-digit ZIP code.';
    }
    if (!isset($SERVICES[$service])) {
        $errors[] = 'Please choose the service you need.';
    }
    if (!isset($TIMINGS[$timing])) {
        $timing = 'next';
    }
    if ($consent !== 'yes') {
        $errors[] = 'Please agree to be contacted about your request.';
    }

    $serviceLabel = $SERVICES[$service] ?? 'General request';
    $timingLabel = $TIMINGS[$timing] ?? $TIMINGS['next'];
    $sent = false;

    if ($errors === []) {
        $body = "New website request\n"
            . "----------------------------------------\n"
            . "Name:     {$name}\n"
            . "Phone:    {$phoneRaw}\n"
            . "Email:    {$email}\n"
            . "ZIP:      {$zip}\n"
            . "Service:  {$serviceLabel}\n"
            . "Timing:   {$timingLabel}\n"
            . "----------------------------------------\n\n"
            . ($message !== '' ? $message : '(No message left.)')
            . "\n\nSent: " . date('Y-m-d H:i:s T') . "\n";

        $headers = [
            'From' => sprintf('%s <%s>', $CONFIG['site'], $CONFIG['from']),
            'Reply-To' => $email,
            'Content-Type' => 'text/plain; charset=UTF-8',
        ];

        $headerLines = [];
        foreach ($headers as $key => $value) {
            $headerLines[] = $key . ': ' . $value;
        }

        $subject = 'Website request: ' . $serviceLabel . ' (' . $zip . ')';
        $sent = @mail(
            $CONFIG['to'],
            $subject,
            wordwrap($body, 78),
            implode("\r\n", $headerLines)
        );
    }
}

if ($sent) {
    http_response_code(200);
} elseif ($errors === []) {
    http_response_code(500);
} else {
    http_response_code(422);
}

header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $sent ? 'Request received' : 'Request not sent' ?> | <?= e($CONFIG['site']) ?></title>
  <meta name="robots" content="noindex">
  <meta name="description" content="Your request to PrimeFix Electrical Solutions.">
  <meta name="theme-color" content="#e7e8e3">
  <link rel="icon" href="assets/img/favicon.svg" type="image/svg+xml">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= $sent ? 'Request received' : 'Request not sent' ?> | <?= e($CONFIG['site']) ?>">
  <meta property="og:description" content="Your request to PrimeFix Electrical Solutions.">
  <meta property="og:image" content="assets/img/hero.jpg">
  <link rel="preload" href="assets/fonts/archivo-latin.woff2" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="assets/css/style.css">
  <script>document.documentElement.classList.add('js');</script>
</head>
<body>
  <a class="skip-link" href="#main">Skip to content</a>

  <div class="topline">
    <div class="wrap">
      <p>Power out or something sparking? <a href="tel:+15125550184">Call (512) 555-0184</a>, day or night.</p>
      <p class="topline__license">Texas electrical contractor license EC-118402</p>
    </div>
  </div>

  <header class="header">
    <div class="wrap">
      <a class="brand" href="index.html"><svg viewBox="0 0 34 34" aria-hidden="true" focusable="false"><rect width="34" height="34" rx="6" fill="#1D2023"/><rect x="11.5" y="5" width="11" height="24" rx="2" fill="#E7E8E3"/><rect x="13.5" y="8" width="7" height="10" rx="1.5" fill="#E2661D"/></svg><span class="brand__name">PrimeFix<small>Electrical Solutions, Austin</small></span></a>
      <nav class="nav" aria-label="Main">
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="services.html">Services</a></li>
          <li><a href="services.html#prices">Prices</a></li>
          <li><a href="about.html">About</a></li>
          <li><a href="contact.html">Contact</a></li>
        </ul>
      </nav>
      <a class="btn btn--live header__call" href="tel:+15125550184"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M6.6 3.5h3l1.5 3.9-2 1.4a12 12 0 0 0 6.1 6.1l1.4-2 3.9 1.5v3a2 2 0 0 1-2.1 2A16.6 16.6 0 0 1 4.6 5.6a2 2 0 0 1 2-2.1Z"/></svg> (512) 555-0184</a>
      <button class="menu-btn" type="button" aria-expanded="false" aria-controls="mobile-nav"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2.2" d="M4 7h16M4 12h16M4 17h16"/></svg> Menu</button>
    </div>
    <nav class="mobile-nav" id="mobile-nav" aria-label="Main">
      <ul class="wrap">
        <li><a href="index.html">Home</a></li>
        <li><a href="services.html">Services</a></li>
        <li><a href="services.html#prices">Prices</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="contact.html">Contact</a></li>
        <li><a href="tel:+15125550184">Call (512) 555-0184</a></li>
      </ul>
    </nav>
  </header>

  <main id="main">
    <section class="section">
      <div class="wrap prose">
        <?php if ($sent): ?>
          <p><span class="tape">Request received</span></p>
          <h1 class="mt-s">Thanks, <?= e($name) ?>.</h1>
          <p class="lead mt-s">Your request for <strong><?= e($serviceLabel) ?></strong> (<?= e($timingLabel) ?>) is with our dispatcher. We’ll call you on <strong><?= e($phoneRaw) ?></strong> within one business hour.</p>
          <p class="mt-s">If you smell burning, see smoke or have bare live wires, don’t wait for us: call <a href="tel:+15125550184">(512) 555-0184</a> now.</p>
          <ol class="steps steps--three mt-s">
            <li><h3>We confirm a time</h3><p>A call or text with a two-hour window and your electrician’s name.</p></li>
            <li><h3>You approve a price</h3><p>We test on site, then write down one price before any work starts.</p></li>
            <li><h3>We test and hand over</h3><p>Every circuit labeled, photos of the work, 12-year warranty on our labor.</p></li>
          </ol>
          <div class="actions mt-s"><a class="btn btn--live" href="index.html">Back to the home page</a><a class="btn" href="services.html">Services and prices</a></div>
        <?php else: ?>
          <p><span class="tape">Request not sent</span></p>
          <h1 class="mt-s">That didn’t go through</h1>
          <?php if ($errors !== []): ?>
            <div class="notice mt-s">
              <strong>Fix these and send it again:</strong>
              <ul>
                <?php foreach ($errors as $error): ?>
                  <li><?= e($error) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
            <p class="mt-s">Nothing was booked. Go back to the form, correct the items above and send it again.</p>
          <?php else: ?>
            <div class="notice mt-s">
              <strong>The form couldn’t reach our inbox.</strong>
              <p>This is a problem with the website’s email setup, not something you did. Nothing was booked.</p>
            </div>
            <p class="mt-s">Call <a href="tel:+15125550184">(512) 555-0184</a> and we’ll take the details over the phone. We answer 24 hours a day.</p>
          <?php endif; ?>
          <div class="actions mt-s"><a class="btn btn--live" href="contact.html#form">Back to the form</a><a class="btn" href="tel:+15125550184">Call (512) 555-0184</a></div>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="wrap">
      <div class="footer__grid">
        <div class="footer__about">
          <a class="brand" href="index.html"><svg viewBox="0 0 34 34" aria-hidden="true" focusable="false"><rect width="34" height="34" rx="6" fill="#1D2023"/><rect x="11.5" y="5" width="11" height="24" rx="2" fill="#E7E8E3"/><rect x="13.5" y="8" width="7" height="10" rx="1.5" fill="#E2661D"/></svg><span class="brand__name">PrimeFix<small>Electrical Solutions, Austin</small></span></a>
          <p>Licensed Austin electricians since 2011. We find the fault, fix the reason it happened, and label the panel before we leave.</p>
        </div>
        <div>
          <h2>Services</h2>
          <ul>
            <li><a href="services.html#emergency">Emergency repairs</a></li>
            <li><a href="services.html#panels">Panels and rewires</a></li>
            <li><a href="services.html#ev">EV chargers</a></li>
            <li><a href="services.html#lighting">Lighting</a></li>
            <li><a href="services.html#smart">Smart home</a></li>
            <li><a href="services.html#commercial">Commercial</a></li>
          </ul>
        </div>
        <div>
          <h2>Company</h2>
          <ul>
            <li><a href="about.html">About us</a></li>
            <li><a href="index.html#work">Recent work</a></li>
            <li><a href="index.html#plans">Power Care plans</a></li>
            <li><a href="services.html#estimate">Cost estimator</a></li>
            <li><a href="index.html#faq">Questions</a></li>
            <li><a href="contact.html">Contact</a></li>
          </ul>
        </div>
        <div>
          <h2>Get in touch</h2>
          <ul>
            <li><a href="tel:+15125550184">(512) 555-0184</a>, 24/7</li>
            <li><a href="mailto:hello@primefixelectrical.com">hello@primefixelectrical.com</a></li>
            <li>2408 E Cesar Chavez St<br>Austin, TX 78702</li>
          </ul>
        </div>
      </div>
      <div class="footer__base">
        <p>&copy; <?= date('Y') ?> PrimeFix Electrical Solutions. Texas electrical contractor license EC-118402.</p>
        <p>$2M insured. 12-year warranty on our labor.</p>
      </div>
    </div>
  </footer>

  <div class="callbar">
    <a class="btn btn--on-dark" href="tel:+15125550184"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M6.6 3.5h3l1.5 3.9-2 1.4a12 12 0 0 0 6.1 6.1l1.4-2 3.9 1.5v3a2 2 0 0 1-2.1 2A16.6 16.6 0 0 1 4.6 5.6a2 2 0 0 1 2-2.1Z"/></svg> Call now</a>
    <a class="btn btn--live" href="contact.html">Book a visit</a>
  </div>

  <script src="assets/js/main.js" defer></script>
</body>
</html>
