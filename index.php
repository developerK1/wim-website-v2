<?php
$business = [
    'name' => 'Wim Tombstones',
    'slogan' => 'Celebrate the memory',
    'email' => 'admin@wimcorporation.co.za',
    'phone1' => '081 315 9025',
    'phone2' => '078 508 0874',
    'address' => '29 Mandela Drive, City Square, Shop 5, Lichtenburg, North West',
    'landmark' => 'Next to BUILT IT, on the corner of Romans Pizza',
    'hours' => 'Monday to Saturday. Public holidays by appointment.',
    'representatives' => [
        ['name' => 'Busi', 'phone' => '27813159025'],
        ['name' => 'Kekaone', 'phone' => '27761762729'],
        ['name' => 'William', 'phone' => '27785080874']
    ],
    'free_delivery' => ['Lichtenburg', 'Ventersdorp', 'Coligny', 'Sannieshof', 'Mafikeng', 'Zeerust']
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Wim Tombstones manufactures memorials and tombstones. Explore designs, request a custom tombstone and speak to our team in Lichtenburg and surrounding areas.">
    <meta name="theme-color" content="#f36b21">
    <title>Wim Tombstones | Celebrate the memory</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<header class="site-header">
    <a class="brand" href="#home" aria-label="Wim Tombstones home">
        <img src="assets/images/wim-logo.png" alt="Wim Tombstones logo">
        <span>WIM <small>TOMBSTONES</small></span>
    </a>
    <button class="menu-toggle" id="menuToggle" aria-label="Open navigation" aria-expanded="false"><span></span><span></span><span></span></button>
    <nav class="main-nav" id="mainNav">
        <a href="#home">Home</a>
        <a href="#collection">Our Collection</a>
        <a href="#funeral-service">Funeral Service</a>
        <a href="#process">Our Process</a>
        <a href="#contact">Contact</a>
        <a class="nav-cta" href="#collection">Find a Tombstone</a>
    </nav>
</header>

<main>
<section class="hero" id="home">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <p class="eyebrow">WIM TOMBSTONES · LICHTENBURG</p>
        <h1>Celebrate<br><em>the memory.</em></h1>
        <p>Thoughtfully manufactured tombstones and memorials to honour the people who will always be remembered.</p>
        <div class="hero-actions">
            <a class="button button-orange" href="#collection">Explore our collection</a>
            <a class="button button-outline" href="#custom">Request a custom design</a>
        </div>
        <div class="hero-note"><span class="orange-dot"></span> Manufacturing · Delivery · Installation</div>
    </div>
</section>

<section class="intro-strip">
    <div><strong>Made with care.</strong><span>Memorial designs manufactured with attention to detail.</span></div>
    <div><strong>Free installation.</strong><span>Installation is free on the arrangements described below.</span></div>
    <div><strong>Local service.</strong><span>Based in Lichtenburg, serving surrounding communities.</span></div>
</section>

<section class="section collection-section" id="collection">
    <div class="section-heading">
        <div>
            <p class="eyebrow">FIND THE RIGHT MEMORIAL</p>
            <h2>Explore our collection</h2>
            <p class="section-lead">Browse designs, compare prices and enquire directly with our team.</p>
        </div>
        <div class="results-count" id="resultsCount">Loading tombstones…</div>
    </div>

    <div class="catalogue-tools">
        <label class="search-box"><span>⌕</span><input id="searchInput" type="search" placeholder="Search by stone code, name or alias"></label>
        <div class="filter-row">
            <div class="filter-group" aria-label="Age group">
                <button class="filter-chip active" data-filter="ageGroup" data-value="all">All stones</button>
                <button class="filter-chip" data-filter="ageGroup" data-value="adult">Adult</button>
                <button class="filter-chip" data-filter="ageGroup" data-value="child">Child</button>
            </div>
            <div class="filter-group" aria-label="Grave type">
                <button class="filter-chip" data-filter="graveType" data-value="single">Single</button>
                <button class="filter-chip" data-filter="graveType" data-value="double">Double</button>
            </div>
            <select id="sortSelect" aria-label="Sort by price">
                <option value="random">Featured selection</option>
                <option value="low">Price: Low to High</option>
                <option value="high">Price: High to Low</option>
            </select>
        </div>
        <div class="budget-row">
            <span class="budget-label">Your budget</span>
            <label>From <input type="number" id="minPrice" min="0" placeholder="R min"></label>
            <label>To <input type="number" id="maxPrice" min="0" placeholder="R max"></label>
            <button class="text-button" id="clearFilters">Clear filters</button>
        </div>
    </div>

    <div class="product-grid" id="productGrid" aria-live="polite"></div>
    <div class="load-more-wrap"><button class="button button-dark" id="loadMore">Load more tombstones</button></div>
</section>

<section class="funeral-section" id="funeral-service">
    <div class="funeral-copy">
        <p class="eyebrow">WHEN TIME MATTERS</p>
        <h2>A tombstone for<br><em>the day of the funeral.</em></h2>
        <p>We manufacture and deliver funeral tombstones on the day of the funeral in our covered service areas. Make arrangements with us from Monday to Thursday so there is time to confirm the design, payment and manufacturing.</p>
        <a class="button button-orange" href="#custom" data-enquiry-type="funeral">Enquire about funeral-day service</a>
        <p class="fine-print">Subject to timely arrangements, design approval, full payment and manufacturing feasibility.</p>
    </div>
    <div class="funeral-steps">
        <div class="step"><b>01</b><div><strong>Design mock-up</strong><span>We prepare a proposed design.</span></div></div>
        <div class="step"><b>02</b><div><strong>Client approval</strong><span>You review and approve the design.</span></div></div>
        <div class="step"><b>03</b><div><strong>Manufacturing</strong><span>We manufacture the approved tombstone.</span></div></div>
        <div class="step"><b>04</b><div><strong>Funeral-day delivery</strong><span>We deliver to the funeral in our covered areas.</span></div></div>
    </div>
</section>

<section class="section installation-section" id="installation">
    <div class="section-heading centered">
        <p class="eyebrow">CLEAR OPTIONS. NO CONFUSION.</p>
        <h2>Free tombstone installation</h2>
        <p class="section-lead">Installation is free. The brickwork and materials depend on the option you choose.</p>
    </div>
    <div class="option-grid">
        <article class="option-card"><span class="option-number">01</span><h3>Your own brick box</h3><p>If you build your own brick box, we deliver and install the tombstone on it at no installation charge.</p></article>
        <article class="option-card"><span class="option-number">02</span><h3>Brick box built by Wim</h3><p>You can purchase the required bricks or materials from us. We can build the brick box and install the tombstone. Installation is free; materials and construction are quoted separately.</p></article>
        <article class="option-card"><span class="option-number">03</span><h3>Ground installation</h3><p>If there is no brick box, we can install the tombstone directly on the ground at no installation charge, where suitable.</p></article>
    </div>
</section>

<section class="delivery-section">
    <div class="delivery-inner">
        <div><p class="eyebrow">SERVING OUR COMMUNITIES</p><h2>Free delivery to selected areas.</h2><p>Free delivery is available in the following areas:</p></div>
        <div class="town-list">
            <?php foreach ($business['free_delivery'] as $town): ?>
                <span><?= htmlspecialchars($town, ENT_QUOTES, 'UTF-8') ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section custom-section" id="custom">
    <div class="custom-copy">
        <p class="eyebrow">SOMETHING PERSONAL</p>
        <h2>Have a design in mind?</h2>
        <p>Share a reference, describe the design you have in mind, or ask us to help you create a custom memorial.</p>
        <p class="fine-print">You can send reference photographs directly in the WhatsApp conversation after it opens.</p>
    </div>
    <form class="enquiry-card" id="customForm">
        <h3>Request a custom tombstone</h3>
        <label>Your name<input type="text" name="customer_name" required maxlength="100" placeholder="Enter your name"></label>
        <label>Your town or area<input type="text" name="location" required maxlength="120" placeholder="Where is the tombstone needed?"></label>
        <label>What do you need?
            <select name="enquiry_type">
                <option value="Custom tombstone">Custom tombstone</option>
                <option value="Funeral-day tombstone">Funeral-day tombstone</option>
                <option value="Catalogue enquiry">Catalogue enquiry</option>
                <option value="Installation enquiry">Installation enquiry</option>
            </select>
        </label>
        <label>Message (optional)<textarea name="message" rows="3" maxlength="1000" placeholder="Tell us a little about what you are looking for"></textarea></label>
        <label>Who would you like to speak to?
            <select name="representative" required>
                <?php foreach ($business['representatives'] as $rep): ?>
                    <option value="<?= htmlspecialchars($rep['name'], ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars($rep['name'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="button button-orange button-full" type="submit">Continue to WhatsApp</button>
        <p class="form-feedback" id="formFeedback" role="status"></p>
    </form>
</section>

<section class="contact-section" id="contact">
    <div class="contact-inner">
        <div><p class="eyebrow">COME AND SPEAK TO US</p><h2>Let's help you celebrate the memory.</h2><p><?= htmlspecialchars($business['address']) ?><br><?= htmlspecialchars($business['landmark']) ?></p></div>
        <div class="contact-details">
            <a href="tel:+27813159025">081 315 9025</a>
            <a href="tel:+27785080874">078 508 0874</a>
            <a href="mailto:admin@wimcorporation.co.za">admin@wimcorporation.co.za</a>
            <span><?= htmlspecialchars($business['hours']) ?></span>
        </div>
    </div>
</section>
</main>

<footer class="site-footer">
    <a class="footer-brand" href="#home">WIM TOMBSTONES</a>
    <span>Celebrate the memory.</span>
    <span>© <?= date('Y') ?> Wim Tombstones. All rights reserved.</span>
</footer>

<script>
window.WIM_CONFIG = <?= json_encode([
    'representatives' => $business['representatives'],
    'businessName' => $business['name'],
    'phone1' => $business['phone1'],
    'phone2' => $business['phone2']
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
</script>
<script src="assets/js/app.js" defer></script>
</body>
</html>
