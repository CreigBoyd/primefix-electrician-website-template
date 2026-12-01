# PrimeFix Electrical Solutions: website template

<p align="center">
  <a href="https://thehandydev.com/free-templates/primefix/demo/"><img src="docs/screenshot.webp" alt="The PrimeFix template: the headline &quot;We find the fault. Then we label the panel.&quot; beside a breaker panel of services." width="100%"></a>
</p>

<p align="center">
  <a href="https://thehandydev.com/free-templates/primefix/demo/"><b>▶ Live demo</b></a> &nbsp;·&nbsp;
  <a href="https://thehandydev.com/free-templates/#primefix"><b>Download the zip</b></a> &nbsp;·&nbsp;
  <a href="https://thehandydev.com/premium-templates/"><b>⭐ Premium templates</b></a>
</p>

**Free** for your own business or for client work, no attribution required.

> [!TIP]
> **Want more?** The [premium templates at thehandydev.com](https://thehandydev.com/premium-templates/) go further: **Electric Grid** is a high-voltage React and Vite site for electricians, with live electric arcs behind every page, six project case studies and five colour presets. **Molten** lets a welding shop's customers price their own job and get a mobile-rig arrival time from their location, with a WebGL liquid-metal hero and five colour themes. Try every demo live before you buy.

---

A five-page website for an electrical contractor, built from the inside of a
breaker panel. The home page opens on a panel you can use: each breaker is a
service, and flipping one shows what that job includes and what it costs.

Plain HTML, CSS and JavaScript, plus an optional PHP contact form. No build
step, no frameworks, nothing to install, and nothing loaded from other websites.

**The look:** painted-steel grey with the colors of electrical cable jackets
(12-gauge yellow, 10-gauge orange, copper, black). Tags look like label-maker
tape. One typeface, Archivo, set wide for headlines and normal for reading.

---

## What's included

```
primefix-electrical/
├── index.html        Home: breaker panel, how a visit works, handover test sheet,
│                     recent work, reviews, Power Care plans, ZIP checker, FAQ
├── services.html     Six services, price table, cost estimator, how we charge
├── about.html        Story, three rules, timeline, crew, credentials
├── contact.html      Request form, emergency box, office hours (today is marked)
├── contact.php       Form handler: validation, honeypot, email, result page
├── 404.html          "No power at this address"
└── assets/
    ├── css/style.css     The whole design, one file, with a contents list
    ├── js/main.js        Menu, breaker panel, photo viewer, ZIP check,
    │                     estimator, form checks
    ├── fonts/            Archivo (variable: weight and width) + license
    └── img/              8 photos and the favicon
```

## See it on your computer

Open `index.html` in a browser. Everything works except the form, which needs
PHP. To try the form too:

```
php -S localhost:8000
# then open http://localhost:8000
```

---

## Make it yours

### 1. Business details

Search and replace across all files:

| Find | Replace with |
| --- | --- |
| `PrimeFix` | your company name |
| `Electrical Solutions, Austin` | your tagline under the name |
| `(512) 555-0184` and `+15125550184` | your phone number, both formats |
| `hello@primefixelectrical.com` | your email |
| `2408 E Cesar Chavez St` / `Austin, TX 78702` | your address |
| `EC-118402` | your license number |
| `Austin` | your city |

Then update the business block for Google at the top of `index.html`
(`application/ld+json`): name, phone, address, website and rating.

### 2. The breaker panel

Each breaker on the home page is a `<button class="breaker">` in `index.html`,
and the card it shows is the `<div class="circuit">` with the matching id.

- **Change a service:** edit the tape label inside the button and the text in
  its `circuit` card. Keep `data-circuit="ev"` and `id="circuit-ev"` matching.
- **Change the number on a handle:** `data-amp="50"`. Real ratings (15, 20, 30,
  50, 100) look right.
- **Add or remove a breaker:** copy or delete one `<li>` and its `circuit` card.
  Breakers alternate left and right like a real panel. The two empty slots at
  the end are `<li class="blank">`; remove them if you fill all eight.
- The first breaker starts switched; to start on another, move
  `aria-pressed="true"` and the `is-active` class to that pair.

Keyboard users can tab to any breaker and use the arrow keys to move around
the panel. Without JavaScript, the first circuit's card is shown, and every
service is still listed in full on the services page.

### 3. Colors

All colors are at the top of `assets/css/style.css`:

```css
--steel: #e7e8e3;   /* the page */
--cable: #1d2023;   /* text */
--tape:  #f2c230;   /* label tape */
--live:  #e2661d;   /* main buttons and the switched breaker */
--copper: #9a4f22;  /* links */
--ground: #2d7444;  /* "yes" and "pass" */
```

Every text color has been checked against its background for WCAG AA contrast.
If you change one, check it again (for example with WebAIM's contrast checker).
Dark text goes on the orange and yellow; light text doesn't pass there.

### 4. Type

One variable font file does everything. Three widths are set as variables:
`--wide` (125%) for headlines, `--normal` for reading and `--narrow` (72%) for
the label tape. To use another family, swap the file in `assets/fonts/` and the
`@font-face` rule. A family without a width axis will lose the wide headlines.

### 5. Photos

| File | Shape | Used on |
| --- | --- | --- |
| `panel.jpg` | 4:3 | Home test sheet and gallery, services (panels) |
| `ev-charger.jpg` | 4:3 | Home gallery, services (EV) |
| `lighting.jpg` | 4:3 | Home gallery, services (lighting) |
| `commercial.jpg` | 4:3 | Home gallery, services (commercial) |
| `van.jpg` | 3:2 | Services (emergency), about story |
| `tech-ray.jpg`, `tech-nadia.jpg`, `hero.jpg` | 3:4 | About crew |

Keep the same file names and roughly the same shapes, and update each `alt`
text to describe your photo. Export at about 1200 px wide, JPEG quality 75.

### 6. Check before you publish

- **The photos are AI-generated placeholders.** Replace them with your own.
- **The reviews, stats, team, timeline and prices are made up.** Use your real
  ones, or remove the section. Don't publish invented reviews.
- **License and insurance claims** must be accurate for your business.
- **Service area:** the ZIP list is in `main.js` (`COVERED`), and the
  neighborhoods are in `index.html`.
- **Prices:** the table is in `services.html`, and the estimator ranges are in
  `main.js` (`JOBS`).

---

## The contact form (PHP, optional)

`contact.html` posts to `contact.php`. The handler:

- accepts POST only, with a hidden honeypot field for bots;
- checks name, phone, email, ZIP, service, timing and consent;
- strips line breaks from anything that goes into email headers;
- escapes every value it prints back;
- emails the request with `Reply-To` set to the customer;
- shows a styled confirmation or error page, with no JavaScript needed.

Set it up at the top of `contact.php`:

```php
$CONFIG = [
    'to'    => 'you@yourdomain.com',
    'from'  => 'website@yourdomain.com',   // a mailbox on your own domain
    'site'  => 'Your Company Name',
    'phone' => '(555) 555-0100',
];
```

It needs PHP 8.0+ and a host where `mail()` works, which most shared hosts
have. Until email is set up, a correctly filled form shows a "please call us"
page, so no request is lost quietly. If your host blocks `mail()`, replace the
`@mail(...)` call with your host's SMTP mailer.

**No PHP?** Point the form at a form service instead:
`<form action="https://formspree.io/f/YOUR_ID" method="POST">`.

Links can fill in the form for the visitor: `contact.html?service=ev` picks the
job, and the estimator's "Book a visit for this job" button carries its choices
into the message box.

---

## Accessibility and performance

- Skip link, landmarks, labeled fields, visible focus outlines throughout.
- The breakers are real buttons with `aria-pressed`; the card updates in an
  `aria-live` region. The menu, photo viewer and FAQ all work by keyboard.
- Form errors appear next to each field and are linked to it for screen readers.
- The only motion is a breaker handle moving when you flip it and the FAQ arrow
  turning. Both switch off for visitors who ask for reduced motion.
- Works without JavaScript: content is all in the HTML.
- One font file (90 KB), one CSS file, one small JS file. Photos below the top
  of the page load lazily.

## Browser support

Current Chrome, Edge, Firefox and Safari (Safari 15.4+). Uses CSS grid,
custom properties, `clamp()` and `<dialog>`. Without `<dialog>`, a photo opens
on its own page.

## Putting it online

Upload the folder to any host. Only `contact.php` needs PHP. Set your host's
404 page to `404.html`. Its links are relative, so if your host serves it for
missing pages in subfolders, change them to start with `/`.

Before going live:

1. Replace the business details, photos, reviews, stats and prices.
2. Put your real web address in the business block in `index.html`, and add a sitemap.
3. Send yourself a test request from the live site and check it arrives.

## License

Use this template for personal or commercial client work. Attribution is not
required. The included photographs are AI-generated placeholders with no model
or property release: replace them with images you have the rights to before
using the site for a real business. Archivo is free under the SIL Open Font
License (in `assets/fonts/`).


---

## More from TheHandyDev

**Free templates**

- [Workbench](https://github.com/CreigBoyd/workbench-website-template): a free website template for carpenters, handymen, landscapers, painters, roofers and other trades ([live demo](https://thehandydev.com/free-template/demo/))
- [Copperline](https://github.com/CreigBoyd/copperline-plumber-website-template): a free website template for plumbers and drain companies ([live demo](https://thehandydev.com/free-templates/copperline/demo/))

**Premium templates** ([see them all with live demos](https://thehandydev.com/premium-templates/))

| Template | For | What makes it different |
| --- | --- | --- |
| [Electric Grid](https://thehandydev.com/premium-templates/#electric-grid) | Electricians & energy | React + Vite site with live electric arcs behind every page, six project case studies, circuit contact form, 5 colour presets ([showcase](https://github.com/CreigBoyd/electric-grid-electrician-website-template)) |
| [Molten](https://thehandydev.com/premium-templates/#molten) | Welding & fabrication | Instant price estimator with job tickets, rig ETA from the visitor's location, audience switcher, Weld Lab tools, 5 colour themes |
| [Fire Forged](https://thehandydev.com/premium-templates/#fire-forged) | Agencies & studios | Dark scroll-driven portfolio with a burning-brick hero and a contact form that burns away |
| [Kitchen Table Fix](https://thehandydev.com/premium-templates/#kitchen-table-fix) | Renovation & joinery | A one-page site that opens like a film title |
| [Cyan Transmission](https://thehandydev.com/premium-templates/#cyan-transmission) | Any studio | A one-screen mission-control contact page |

**Want it set up for you?** I install templates on your host, connect your email and swap in your content. [Tell me about your business at thehandydev.com](https://thehandydev.com/#contact).
