<?php
declare(strict_types=1);
require __DIR__ . '/library/helpers.php';
$config = webstar_config();
$pageTitle = 'Terms of Service | Webstar';
$pageDescription = 'Terms of service for Webstar Business Services websites, integrations, local SEO, content, and Webstar Hosting: pricing, ownership, revisions, and liability.';
$canonicalPath = 'terms/';
include __DIR__ . '/library/layout-start.php';
?>
<div class="landing-shell">
<section class="landing-content">
    <h1>Terms of Service</h1>
    <p class="legal-updated">Last updated: <?php echo date('F Y'); ?> · <?php echo webstar_h($config['legal_name']); ?>, Michigan. These terms summarize how we work; the signed Service Agreement for your project controls if anything differs.</p>

    <h2>1. Services and pricing</h2>
    <p>We offer custom-coded websites and related services — no Wix, WordPress, templates, or AI website builders:</p>
    <ul>
        <li><strong>Base Website:</strong> starts at $500 for 6 custom pages, plus $50 per additional custom page (exemptions can apply for standard blog or product pages that share a single designed layout). Includes a contact form, responsive design across screen sizes, and technical SEO.</li>
        <li><strong>Integrations ($250–$500):</strong> third-party connections such as e-commerce (Square, Shopify), booking flows, scheduling, business email, blogs, customer accounts, or backend operations, scoped by system complexity and custom functionality.</li>
        <li><strong>Local SEO ($250+):</strong> Google Business Profile, Yelp, local directories, and backlinks — available as a one-time setup or alongside Extended Hosting.</li>
        <li><strong>Content ($250+ per job):</strong> photography, videography, copywriting, graphic design, and custom coded interfaces (no AI), quoted per job based on travel, editing, and scope.</li>
        <li><strong>Webstar Hosting (optional):</strong> Base Hosting at $50/month (hosting, domain management, uptime monitoring, security practices, 90 minutes of monthly content edits, phone/text support, Google Search Console) or Extended Hosting at $100/month (180 minutes of monthly content edits, Google Analytics, Google Search Console, and Base features).</li>
    </ul>
    <p>Published prices are starting points or ranges; the exact fee for your project is fixed in writing in your Service Agreement before work starts. Typical timelines run 1 to 3 weeks depending on project size and scope, beginning once scope, agreement, required intake materials, and initial payment are in place.</p>

    <h2>2. Payment</h2>
    <ul>
        <li><strong>One-time services (Base Website, Integrations, Local SEO, Content):</strong> 50% deposit at signing and 50% upon build completion prior to deployment, or pay in full at signing. Larger custom scopes may use a written milestone schedule. We deploy after the balance clears.</li>
        <li><strong>Webstar Hosting (Base $50/mo or Extended $100/mo):</strong> billed month-to-month by Stripe autopay; cancel with 30 days’ written notice. Larger requests that exceed monthly content edit minutes may require a separate fee on a case-by-case basis.</li>
        <li>Invoices unpaid 15 days past due may accrue a late fee of 1.5% per month and work or hosting may pause. A payment method stays on file until a project is paid in full.</li>
        <li>Fees exclude third-party costs (domain registration, external hosting, third-party SaaS or booking subscriptions, payment processing fees, printing) unless your written agreement says they are included.</li>
    </ul>

    <h2>3. Ownership</h2>
    <p>Your domain is registered in your name and is always yours. You own all final website files, design deliverables, and raw content assets (including photography and videography) upon completion, full payment, and deployment. Google Business Profile, Yelp, local directory accounts, Google Analytics, and Search Console are transferred to your email so you retain full ownership. Webstar retains ownership of its pre-existing tools and code libraries and licenses them to you for use in your site. We may showcase completed work in our portfolio and Examples page unless you ask us not to before launch.</p>

    <h2>4. Revisions and change orders</h2>
    <p>Under an active Webstar Hosting plan, ongoing revisions can be made anytime within your monthly edit allowance (90 minutes/month on Base Hosting, 180 minutes/month on Extended Hosting; larger projects are quoted separately on a case-by-case basis). If you host outside Webstar, the website must be fully finalized and signed off on by you prior to deployment. Work outside the written scope — new pages, integrations, or a change of direction — is handled by a simple written change order (email is fine) with a price and timeline before we begin.</p>

    <h2>5. Post-launch warranty</h2>
    <p>For 30 days after launch we fix, at no charge, anything in scope that does not work as delivered (broken links, form errors, layout defects). The warranty does not cover changes you or third parties make, third-party hosting outages, external API or platform changes, or new feature requests.</p>

    <h2>6. Hosting and handoff</h2>
    <p>Hosting is required to keep any website live, and Webstar Hosting is completely optional. After build completion and sign-off, we can deploy to your own host (where you manage renewals, backups, SSL, and updates after handoff) or host the site under Base or Extended Webstar Hosting (where domain management covers SSL certificates and DNS/domain records). If you cancel Webstar Hosting, your website files are delivered for hosting in whatever way you prefer; Webstar does not deploy on the new host.</p>

    <h2>7. Your responsibilities</h2>
    <p>You provide accurate business information and content you have the right to use, timely feedback (target three business days), and access to accounts needed for the work. You are responsible for the legality of your content, for customer data collected by your site, and for completing Google or directory verification steps.</p>

    <h2>8. Accessibility and compliance</h2>
    <p>We build to WCAG 2.1 AA practices (see our <a href="<?php echo webstar_h(webstar_url('accessibility.php')); ?>">accessibility statement</a>). We do not provide legal advice and do not warrant that any site meets a specific legal standard; content you add after handoff is your responsibility.</p>

    <h2>9. No guaranteed results</h2>
    <p>Ranking on Google depends on your content, your niche, and your overall web presence over time — not overnight. We set up technical SEO, local listings, and tracking properly, but we do not guarantee #1 search rankings, map positions, review counts, traffic, leads, or revenue.</p>

    <h2>10. Confidentiality</h2>
    <p>Each party keeps the other’s non-public business information confidential and uses it only for the project. Credentials are shared through secure channels and never stored in public repositories.</p>

    <h2>11. Limitation of liability and indemnity</h2>
    <p>To the fullest extent permitted by law, Webstar’s total liability is limited to the fees you paid for the project or, for monthly hosting plans, the fees paid in the preceding six months. Neither party is liable for indirect or consequential damages. Each party indemnifies the other against third-party claims arising from its own content, breach, or negligence.</p>

    <h2>12. Termination</h2>
    <p>Either party may terminate for material breach not cured within 10 days of written notice. If you end a project for convenience after work begins, you pay for work performed and non-refundable third-party costs. Webstar Hosting notice and file-delivery terms in Sections 2 and 6 apply.</p>

    <h2>13. Force majeure, assignment, governing law</h2>
    <p>Neither party is liable for delays caused by events beyond reasonable control (outages, natural events, third-party platform changes). Neither party may assign the agreement without consent, except Webstar may use subcontractors (such as local photographers for out-of-area shoots) under the same confidentiality terms. These terms are governed by Michigan law; venue is the state or federal courts serving Oakland County, Michigan. Both parties agree to try good-faith negotiation before filing a claim.</p>

    <h2>14. Contact</h2>
    <p><?php echo webstar_h($config['legal_name']); ?> · <a href="mailto:<?php echo webstar_h($config['email']); ?>"><?php echo webstar_h($config['email']); ?></a> · <a href="<?php echo webstar_h(webstar_phone_href()); ?>"><?php echo webstar_h(webstar_phone_display()); ?></a> · <?php echo webstar_h($config['service_area']); ?>.</p>

    <p class="landing-content__footer-links"><a href="<?php echo webstar_h(webstar_url('')); ?>">Webstar home</a> · <a href="<?php echo webstar_h(webstar_url('privacy.php')); ?>">Privacy</a> · <a href="<?php echo webstar_h(webstar_url('accessibility.php')); ?>">Accessibility</a></p>
</section>
</div>
<?php include __DIR__ . '/library/layout-end.php'; ?>
