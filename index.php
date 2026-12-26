<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$pageTitle = 'Aurelia Greens – Whitefield, Bengaluru';
$csrfToken = $_SESSION['csrf_token'];
require __DIR__ . '/includes/header.php';
?>

<main id="main-content">
    <section class="hero" id="home" aria-labelledby="hero-title">
        <div class="hero__copy" data-reveal>
            <p class="eyebrow eyebrow--light"><span></span> A quieter kind of city living</p>
            <h1 id="hero-title">Discover a<br>Better Way<br><em>to Live.</em></h1>
            <p class="hero__intro">A considered residential concept in Whitefield, Bengaluru—where contemporary architecture meets a little more room to breathe.</p>
            <div class="hero__highlights" aria-label="Concept highlights">
                <span>2 &amp; 3 bedroom homes</span><span>Green-inspired design</span><span>Whitefield, Bengaluru</span>
            </div>
            <div class="hero__actions">
                <a class="button button--accent" href="#residences">Explore residences <span aria-hidden="true">↗</span></a>
                <a class="button button--ghost" href="#contact">Schedule a visit <span aria-hidden="true">→</span></a>
            </div>
            <p class="image-note">Illustrative concept · not an active property listing</p>
        </div>
        <div class="hero__visual" data-reveal>
            <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1800&q=88" alt="Illustrative contemporary residence with a landscaped approach">
            <div class="hero__image-label"><span>01</span><span>ARCHITECTURE, IMAGINED</span></div>
            <div class="hero__image-caption"><span class="caption-line"></span> A home that makes space for you.</div>
        </div>
        <a class="hero__scroll" href="#overview" aria-label="Scroll to the Aurelia Greens concept">SCROLL TO DISCOVER <span>↓</span></a>
    </section>

    <section class="highlights" id="highlights" aria-label="Aurelia Greens concept highlights">
        <div class="container highlights-grid">
            <div class="highlight-intro"><p class="eyebrow">The essentials</p><h2>Thoughtful<br>by nature.</h2></div>
            <article class="highlight-card" data-reveal><span class="highlight-icon" aria-hidden="true">⌂</span><h3>Considered homes</h3><p>Imagined 2 and 3 bedroom configurations for different rhythms of life.</p></article>
            <article class="highlight-card" data-reveal><span class="highlight-icon" aria-hidden="true">✳</span><h3>Room to unwind</h3><p>Green spaces and calm corners inspire a more balanced everyday.</p></article>
            <article class="highlight-card" data-reveal><span class="highlight-icon" aria-hidden="true">⌖</span><h3>Whitefield setting</h3><p>A Bengaluru neighbourhood shaped by work, community and possibility.</p></article>
            <article class="highlight-card" data-reveal><span class="highlight-icon" aria-hidden="true">◌</span><h3>Made for living</h3><p>Shared moments, simple rituals and spaces that feel like your own.</p></article>
        </div>
        <p class="container highlight-disclaimer">All property and lifestyle details are concept descriptions, not verified project specifications or amenities.</p>
    </section>

    <section class="section overview-section" id="overview">
        <div class="container overview-grid">
            <div class="overview-gallery" data-reveal>
                <img class="overview-image-main" src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1100&q=85" alt="Illustrative sunlit contemporary living room with natural materials" loading="lazy">
                <img class="overview-image-detail" src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=650&q=85" alt="Illustrative home interior with warm wood and soft natural light" loading="lazy">
                <span class="overview-image-note">A HOME, REIMAGINED</span>
            </div>
            <div class="overview-copy" data-reveal>
                <p class="eyebrow">Aurelia Greens · Whitefield</p>
                <h2 class="section-title">Come home<br>to <em>more you.</em></h2>
                <p class="body-copy">Aurelia Greens is a residential design concept shaped around the feeling of home. Thoughtful proportions, tactile materials and room for life to unfold at its own pace.</p>
                <p class="body-copy">In Whitefield, the vision draws from Bengaluru's energy while making space for quiet mornings, long conversations and the little moments in between.</p>
                <a class="text-link" href="#gallery">Explore the design mood <span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

    <section class="section residences-section" id="residences">
        <div class="container">
            <div class="section-heading" data-reveal>
                <div><p class="eyebrow">Room for your rhythm</p><h2 class="section-title">Find a place<br><em>that fits.</em></h2></div>
                <p class="body-copy">Explore illustrative home concepts. Areas, prices and availability are not provided because no verified project specifications are available.</p>
            </div>
            <div class="residence-tabs" role="tablist" aria-label="Choose a residence configuration">
                <button class="residence-tab" id="tab-2bhk" type="button" role="tab" aria-selected="true" aria-controls="panel-2bhk" tabindex="0">2 BHK</button>
                <button class="residence-tab" id="tab-3bhk" type="button" role="tab" aria-selected="false" aria-controls="panel-3bhk" tabindex="-1">3 BHK</button>
                <button class="residence-tab" id="tab-study" type="button" role="tab" aria-selected="false" aria-controls="panel-study" tabindex="-1">3 BHK + Study</button>
            </div>
            <div class="residence-panel" id="panel-2bhk" role="tabpanel" aria-labelledby="tab-2bhk" tabindex="0" data-reveal>
                <div class="residence-panel__copy"><span class="residence-index">01 / THE CONSIDERED ESSENTIAL</span><h3>2 BHK <em>Residence</em></h3><p>A welcoming layout concept for the ease of everyday living, with room for slow mornings and shared meals.</p><ul><li>Two-bedroom concept</li><li>Open living and dining inspiration</li><li>Illustrative plan, not to scale</li></ul><a class="button button--navy" href="#contact" data-preference="2 BHK Apartment">Enquire about this layout <span aria-hidden="true">→</span></a></div>
                <div class="residence-plan" role="img" aria-label="Illustrative, not-to-scale two bedroom residence layout"><div class="residence-room residence-room--living">LIVING / DINING</div><div class="residence-room residence-room--kitchen">KITCHEN</div><div class="residence-room residence-room--bed1">BEDROOM 01</div><div class="residence-room residence-room--bed2">BEDROOM 02</div><div class="residence-room residence-room--balcony">BALCONY</div><div class="residence-room residence-room--bath">BATH</div></div>
            </div>
            <div class="residence-panel" id="panel-3bhk" role="tabpanel" aria-labelledby="tab-3bhk" tabindex="0" data-reveal hidden>
                <div class="residence-panel__copy"><span class="residence-index">02 / ROOM TO GROW TOGETHER</span><h3>3 BHK <em>Residence</em></h3><p>A family-minded home concept that creates a little more breathing room for all the ways a day can go.</p><ul><li>Three-bedroom concept</li><li>Flexible shared living inspiration</li><li>Illustrative plan, not to scale</li></ul><a class="button button--navy" href="#contact" data-preference="3 BHK Apartment">Enquire about this layout <span aria-hidden="true">→</span></a></div>
                <div class="residence-plan residence-plan--three" role="img" aria-label="Illustrative, not-to-scale three bedroom residence layout"><div class="residence-room residence-room--living">LIVING / DINING</div><div class="residence-room residence-room--kitchen">KITCHEN</div><div class="residence-room residence-room--bed1">BEDROOM 01</div><div class="residence-room residence-room--bed2">BEDROOM 02</div><div class="residence-room residence-room--bed3">BEDROOM 03</div><div class="residence-room residence-room--balcony">BALCONY</div></div>
            </div>
            <div class="residence-panel" id="panel-study" role="tabpanel" aria-labelledby="tab-study" tabindex="0" data-reveal hidden>
                <div class="residence-panel__copy"><span class="residence-index">03 / A LITTLE EXTRA FLEXIBILITY</span><h3>3 BHK + <em>Study</em></h3><p>A flexible living concept with an additional room for creative projects, focused work or whatever comes next.</p><ul><li>Three-bedroom plus study concept</li><li>Adaptable room for changing needs</li><li>Illustrative plan, not to scale</li></ul><a class="button button--navy" href="#contact" data-preference="3 BHK + Study">Enquire about this layout <span aria-hidden="true">→</span></a></div>
                <div class="residence-plan residence-plan--study" role="img" aria-label="Illustrative, not-to-scale three bedroom plus study residence layout"><div class="residence-room residence-room--living">LIVING / DINING</div><div class="residence-room residence-room--kitchen">KITCHEN</div><div class="residence-room residence-room--bed1">BEDROOM 01</div><div class="residence-room residence-room--bed2">BEDROOM 02</div><div class="residence-room residence-room--bed3">BEDROOM 03</div><div class="residence-room residence-room--study">STUDY</div><div class="residence-room residence-room--balcony">BALCONY</div></div>
            </div>
            <p class="plan-disclaimer">Illustrative diagrams only · not to scale · not an approved plan</p>
        </div>
    </section>

    <section class="section amenities-section" id="amenities">
        <div class="container">
            <div class="section-heading section-heading--light" data-reveal>
                <div><p class="eyebrow eyebrow--accent">Spaces to spend time well</p><h2 class="section-title">A little more<br><em>to enjoy.</em></h2></div>
                <p>Wellbeing and togetherness, pictured as possibilities—not confirmed or promised facilities.</p>
            </div>
            <div class="amenity-grid">
                <article class="amenity-card amenity-card--pool" data-reveal><img src="https://images.unsplash.com/photo-1572331165267-854da2b10ccc?auto=format&fit=crop&w=900&q=85" alt="Illustrative swimming pool surrounded by greenery" loading="lazy"><div><span>01 / UNWIND</span><h3>A moment by the water</h3><p>Poolside calm, imagined.</p></div></article>
                <article class="amenity-card amenity-card--club" data-reveal><img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=900&q=85" alt="Illustrative relaxed indoor lounge" loading="lazy"><div><span>02 / COME TOGETHER</span><h3>The gathering place</h3><p>A clubhouse-inspired retreat.</p></div></article>
                <article class="amenity-card amenity-card--fitness" data-reveal><img src="https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=900&q=85" alt="Illustrative contemporary fitness studio" loading="lazy"><div><span>03 / FIND YOUR FLOW</span><h3>Movement, your way</h3><p>A fitness space concept.</p></div></article>
                <article class="amenity-card amenity-card--garden" data-reveal><img src="https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=900&q=85" alt="Illustrative green garden with leafy plants" loading="lazy"><div><span>04 / TAKE A BREATH</span><h3>Garden paths</h3><p>A greener everyday, imagined.</p></div></article>
                <article class="amenity-card amenity-card--play" data-reveal><img src="https://images.unsplash.com/photo-1471286174890-9c112ffca5b4?auto=format&fit=crop&w=900&q=85" alt="Illustrative outdoor play area in a green setting" loading="lazy"><div><span>05 / PLAY A LITTLE</span><h3>Room for play</h3><p>A playful outdoor concept.</p></div></article>
            </div>
            <p class="amenity-footnote">All amenity images and descriptions are illustrative stock content and do not confirm project facilities.</p>
        </div>
    </section>

    <section class="section gallery-section" id="gallery">
        <div class="container">
            <div class="section-heading" data-reveal>
                <div><p class="eyebrow">A collection of possibilities</p><h2 class="section-title">Designed for<br><em>the in-between.</em></h2></div>
                <p class="body-copy">A visual moodboard of architecture and interiors. These licensed illustrative images do not depict an actual Aurelia Greens property.</p>
            </div>
            <div class="gallery-grid">
                <button class="gallery-item gallery-item--large" type="button" data-gallery-image="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1800&q=90" data-gallery-alt="Illustrative contemporary living room with warm textures"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?auto=format&fit=crop&w=1200&q=85" alt="Illustrative contemporary living room with warm textures" loading="lazy"><span class="gallery-open" aria-hidden="true">↗</span><span class="gallery-label">Light, considered</span></button>
                <button class="gallery-item" type="button" data-gallery-image="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=1600&q=90" data-gallery-alt="Illustrative interior with natural materials"><img src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?auto=format&fit=crop&w=900&q=85" alt="Illustrative interior with natural materials" loading="lazy"><span class="gallery-open" aria-hidden="true">↗</span><span class="gallery-label">A softer palette</span></button>
                <button class="gallery-item" type="button" data-gallery-image="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1600&q=90" data-gallery-alt="Illustrative contemporary home exterior framed by landscaping"><img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=900&q=85" alt="Illustrative contemporary exterior framed by landscaping" loading="lazy"><span class="gallery-open" aria-hidden="true">↗</span><span class="gallery-label">A greener outlook</span></button>
                <button class="gallery-item" type="button" data-gallery-image="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=1600&q=90" data-gallery-alt="Illustrative serene interior with daylight and neutral furnishings"><img src="https://images.unsplash.com/photo-1600607687920-4e2a09cf159d?auto=format&fit=crop&w=900&q=85" alt="Illustrative serene interior with daylight" loading="lazy"><span class="gallery-open" aria-hidden="true">↗</span><span class="gallery-label">Space to settle in</span></button>
            </div>
            <p class="gallery-disclaimer">Illustrative stock photography from Unsplash. Images are not representations of this concept as a built property.</p>
        </div>
    </section>

    <section class="location-section" id="location">
        <div class="container location-layout">
            <div class="location-map" data-reveal role="img" aria-label="Decorative, non-navigational illustration inspired by Whitefield, Bengaluru">
                <div class="map-grid"></div><span class="map-road map-road--one"></span><span class="map-road map-road--two"></span><span class="map-road map-road--three"></span>
                <span class="map-park map-park--one"></span><span class="map-park map-park--two"></span><span class="map-marker"><i></i><strong>WHITEFIELD</strong><small>BENGALURU</small></span>
                <span class="map-label map-label--one">EAST BENGALURU</span><span class="map-label map-label--two">A NEIGHBOURHOOD IN MOTION</span>
                <p class="map-disclaimer">Decorative illustration · not to scale</p>
            </div>
            <div class="location-copy" data-reveal>
                <p class="eyebrow">The neighbourhood</p>
                <h2 class="section-title">A place to<br><em>find your pace.</em></h2>
                <p class="body-copy">Whitefield is part of Bengaluru's evolving east, with a mix of residential communities, employment districts, transit links and everyday destinations.</p>
                <div class="location-list">
                    <div><span class="location-pin">01</span><p><strong>Places to connect</strong><span>Metro and public transport links in the wider district</span></p></div>
                    <div><span class="location-pin">02</span><p><strong>Work &amp; innovation</strong><span>Technology and business districts across East Bengaluru</span></p></div>
                    <div><span class="location-pin">03</span><p><strong>Everyday discoveries</strong><span>Retail, dining, education and community destinations</span></p></div>
                </div>
                <p class="location-disclaimer">No exact project site, nearby destination, distance or commute time is claimed. Details are general neighbourhood context.</p>
            </div>
        </div>
    </section>

    <section class="lifestyle-section" aria-labelledby="lifestyle-title">
        <div class="container lifestyle-grid">
            <div class="lifestyle-copy" data-reveal><p class="eyebrow eyebrow--accent">Life, in your own words</p><h2 class="section-title section-title--light" id="lifestyle-title">The moments<br><em>that make home.</em></h2><p>Slow breakfasts. A favorite corner of sunlight. Friends who stay a little longer. Aurelia Greens is imagined around the everyday moments that make a place your own.</p></div>
            <div class="lifestyle-tiles" data-reveal><div><span>01</span><strong>Time to reconnect</strong></div><div><span>02</span><strong>Space to grow</strong></div><div><span>03</span><strong>Room to simply be</strong></div></div>
        </div>
    </section>

    <section class="section faq-section" id="faq">
        <div class="container faq-layout">
            <div data-reveal><p class="eyebrow">A few things to know</p><h2 class="section-title">Clear, from<br><em>the beginning.</em></h2></div>
            <div class="faq-list" data-reveal>
                <details class="faq-item"><summary>Is Aurelia Greens a live property listing?</summary><p>No. This is a design demonstration. Images, layouts, amenities and property descriptions are illustrative and have not been verified against a live development.</p></details>
                <details class="faq-item"><summary>Are apartment prices or sizes available?</summary><p>No verified prices or floor areas are provided. The residence configurations are concept illustrations only, not offers, approved plans or live availability.</p></details>
                <details class="faq-item"><summary>Are the amenities and location details confirmed?</summary><p>No. Amenity imagery is illustrative. Whitefield descriptions are general neighbourhood context; no specific site, destination proximity or travel time is claimed.</p></details>
                <details class="faq-item"><summary>What happens when I submit the form?</summary><p>Your fields are validated on this demo server. No enquiry is sent to a sales team or saved, and no appointment, booking, email or WhatsApp message is created.</p></details>
                <details class="faq-item"><summary>Where can I find the RERA details?</summary><p>No RERA registration details are presented or implied. Always verify project registration independently with the relevant authority before making a property decision.</p></details>
            </div>
        </div>
    </section>

    <section class="contact-section" id="contact">
        <div class="container contact-layout">
            <div class="contact-copy" data-reveal>
                <p class="eyebrow eyebrow--accent">Start with a conversation</p>
                <h2 class="section-title section-title--light">What does<br><em>home mean to you?</em></h2>
                <p>Share your details to try the enquiry experience. This demonstration validates your form but does not send or store your information.</p>
                <span class="contact-mark" aria-hidden="true">AG<span>WHITEFIELD · BENGALURU</span></span>
            </div>
            <form class="contact-form" action="process-form.php" method="post" aria-labelledby="contact-form-title" data-reveal>
                <div class="contact-form__heading"><div><p class="eyebrow">Aurelia Greens</p><h3 id="contact-form-title">Let's explore the idea.</h3></div><span aria-hidden="true">✳</span></div>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-field"><label for="contact-name">Full name</label><input id="contact-name" name="name" type="text" autocomplete="name" maxlength="100" placeholder="Your full name" required></div>
                <div class="form-row"><div class="form-field"><label for="contact-email">Email address</label><input id="contact-email" name="email" type="email" autocomplete="email" maxlength="254" placeholder="you@example.com" required></div>
                    <div class="form-field"><label for="contact-phone">Mobile number</label><input id="contact-phone" name="phone" type="tel" autocomplete="tel" maxlength="20" placeholder="+91 98765 43210" required></div></div>
                <div class="form-field"><label for="contact-preference">Residence preference</label><select id="contact-preference" name="preference" required><option value="" selected disabled>Choose a configuration</option><option value="2 BHK Apartment">2 BHK</option><option value="3 BHK Apartment">3 BHK</option><option value="3 BHK + Study">3 BHK + Study</option><option value="Not sure yet">I'd like to explore</option></select></div>
                <div class="form-field"><label for="contact-message">Your message <span>(optional)</span></label><textarea id="contact-message" name="message" maxlength="1000" rows="3" placeholder="Tell us what you're looking for..."></textarea></div>
                <button class="button button--accent button--full" type="submit">Submit enquiry <span aria-hidden="true">↗</span></button>
                <p class="form-disclaimer">Demonstration only. Your details are not transmitted or stored.</p>
            </form>
        </div>
    </section>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
