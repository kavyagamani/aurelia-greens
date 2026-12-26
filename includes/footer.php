<footer class="site-footer">
    <div class="container footer-main">
        <div class="footer-brand">
            <a class="brand brand--footer" href="index.php" aria-label="Aurelia Greens home">
                <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 40 40" fill="none"><path d="M20 34V17m0 7c-8 0-13-5-13-13 8 0 13 5 13 13Zm0-7c0-8 5-13 13-13 0 8-5 13-13 13Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span class="brand-name">AURELIA <i>GREENS</i><small>WHITEFIELD · BENGALURU</small></span>
            </a>
            <p>A residential design concept inspired by the quieter side of city living in Whitefield, Bengaluru.</p>
        </div>
        <div class="footer-links"><h2>Explore</h2><a href="<?= $sectionPrefix ?>#overview">The vision</a><a href="<?= $sectionPrefix ?>#residences">Residences</a><a href="<?= $sectionPrefix ?>#amenities">Amenities</a><a href="<?= $sectionPrefix ?>#gallery">Gallery</a></div>
        <div class="footer-links"><h2>Discover</h2><a href="<?= $sectionPrefix ?>#highlights">Highlights</a><a href="<?= $sectionPrefix ?>#location">Location</a><a href="<?= $sectionPrefix ?>#faq">FAQs</a><a href="<?= $sectionPrefix ?>#contact">Enquiry form</a></div>
        <div class="footer-note"><p class="eyebrow eyebrow--light">A note on this page</p><p>This is a demonstration website. Imagery and all property-related details, including sample pricing, are illustrative and unverified. No RERA details, live availability, booking or customer testimonials are claimed.</p></div>
    </div>
    <div class="container footer-bottom"><span>© <?= date('Y') ?> Aurelia Greens · Design concept</span><a href="<?= $sectionPrefix ?>#home">Back to top ↑</a><span>Illustrative concept · Bengaluru</span></div>
</footer>

<div class="mobile-actions" aria-label="Quick actions">
    <a class="mobile-action mobile-action--outline" href="<?= $sectionPrefix ?>#residences">Explore homes</a>
    <a class="mobile-action mobile-action--accent" href="<?= $sectionPrefix ?>#contact">Enquire <span aria-hidden="true">↗</span></a>
</div>

<a class="back-to-top" href="<?= $sectionPrefix ?>#home" aria-label="Back to top">↑</a>

<dialog class="lightbox" aria-label="Gallery image viewer">
    <button class="lightbox-close" type="button" aria-label="Close image viewer">×</button>
    <button class="lightbox-prev" type="button" aria-label="Previous image">‹</button>
    <img class="lightbox-image" src="" alt="">
    <button class="lightbox-next" type="button" aria-label="Next image">›</button>
    <p class="lightbox-caption" aria-live="polite"></p>
</dialog>

<script src="assets/js/main.js" defer></script>
</body>
</html>
