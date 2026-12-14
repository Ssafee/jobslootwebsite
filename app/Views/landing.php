<?php
$guides = [
    'workers' => [
        ['Explore the map', 'Look for jobs near home. Open a listing to see the location, pay and work involved.'],
        ['Send an application', 'Apply for the role. If the pay is negotiable, you can propose a rate for the work.'],
        ['Follow up in one place', 'Check My Applications for updates and use the job chat to discuss the details.'],
    ],
    'employers' => [
        ['Describe the work', 'Post a job as yourself or through an approved company. Set the location and choose fixed or negotiable pay.'],
        ['Meet your applicants', 'Review applications and open applicant profiles to see who fits the job.'],
        ['Agree on the details', 'Choose whom to hire and use the job chat to arrange the work. Mark the job complete when it is finished.'],
    ],
];
?>
<?= $this->extend('site_layout') ?>
<?= $this->section('content') ?>
<main id="main">
    <section class="hero wrap" aria-labelledby="hero-title">
        <div class="intro">
            <h1 id="hero-title">Find work<br><em>close to home.</em></h1>
            <p>From teaching and tech to retail, hospitality and skilled trades, find a role that fits your experience. Hiring? Reach people looking for work in your area.</p>
            <div class="intro-actions"><a class="button" href="#get-jobsloot">Get JobsLoot</a><a href="#guide">See how it works</a></div>
        </div>
        <figure class="hero-photo">
            <img src="assets/colleagues.webp" width="900" height="675" alt="Colleagues gather around a table with laptops." fetchpriority="high">
            <figcaption><span class="caption-rule"></span>Team collaboration</figcaption>
        </figure>
    </section>
    <section class="discovery" aria-labelledby="discovery-title">
        <div class="wrap feature-split">
            <div>
                <p class="eyebrow">Nearby jobs</p>
                <h2 id="discovery-title">Know the details<br><em>before you apply.</em></h2>
                <p class="section-copy">A job close to home still needs to fit your day. Open a pin on the map to check the location, the work and how the employer wants to pay.</p>
            </div>
            <figure class="job-example">
                <figcaption>Example job listing</figcaption>
                <h3>Hotel front desk associate</h3>
                <dl><div><dt>Work</dt><dd>Welcome guests, manage bookings and answer enquiries</dd></div>
                    <div><dt>Location</dt><dd>Hotel reception</dd></div>
                    <div><dt>Pay</dt><dd>Negotiable · propose your rate</dd></div></dl>
            </figure>
        </div>
    </section>
    <section id="guide" class="guide" aria-labelledby="guide-title">
        <div class="wrap">
            <h2 id="guide-title">How JobsLoot works</h2>
            <fieldset class="roles">
                <legend class="screen-reader">Choose a walkthrough</legend>
                <input class="screen-reader" type="radio" id="workers" name="guide" checked>
                <label for="workers">I’m looking for work</label>
                <input class="screen-reader" type="radio" id="employers" name="guide">
                <label for="employers">I’m hiring</label>
                <?php foreach ($guides as $role => $steps): ?>
                    <ol class="steps <?= esc($role) ?>" aria-label="<?= esc(ucfirst($role)) ?> walkthrough">
                        <?php foreach ($steps as $index => [$title, $description]): ?>
                            <li>
                                <span class="step-number" aria-hidden="true"><?= $index + 1 ?></span>
                                <h3><?= esc($title) ?></h3>
                                <p><?= esc($description) ?></p>
                            </li>
                        <?php endforeach ?>
                    </ol>
                <?php endforeach ?>
            </fieldset>
        </div>
    </section>
    <section class="editorial craft" id="community" aria-labelledby="community-title"><div class="wrap editorial-grid"><div class="editorial-copy">
        <div>
            <p class="eyebrow">JobsLoot Community</p>
            <h2 id="community-title">Let your work<br><em>speak for you.</em></h2>
        </div>
        <p>Show your skills on your profile. Share posts and short videos from the job, and see what people across different fields are working on.</p>
    </div><img class="editorial-photo" loading="lazy" width="1200" height="800" src="assets/workshop.webp" alt="A metalworker shapes steel as sparks fly across the workshop."></div></section>

    <section class="fieldnotes wrap" aria-label="Job post and profile examples">
<article><img loading="lazy" src="assets/brief.webp" alt="A fountain pen on a handwritten page." width="1000" height="480"><div><h2 id="listing-tips">What to put in a job post</h2><p>Describe the responsibilities, schedule, location and skills the role calls for.</p><blockquote>“We’re hiring a maths tutor for two after-school sessions a week. You’ll plan lessons and help secondary school students prepare for exams.”</blockquote></div></article>
<article><img loading="lazy" src="assets/digital.webp" alt="Two people review work on a laptop." width="1000" height="480"><div><h2 id="profile-tips">Show someone what you can do</h2><p>Pick one job and describe your part in it. Ask permission before sharing a photo.</p><blockquote>“I redesigned the checkout page, tested it with customers and worked with our developer to ship the changes.”</blockquote></div></article>
</section>
<section class="shiftbrief" aria-label="Preparing for a job"><div class="wrap shiftgrid">
<div class="arrival"><h2 id="first-day">Before you head to the job</h2><p>Confirm the time, meeting point and who to ask for. A quick message in the job chat can settle all three.</p><blockquote>“I can start at 9 on Thursday. Should I meet you at the reception desk? Who should I ask for?”</blockquote></div>
<div class="paybrief"><h2 id="pay-options">What does the rate cover?</h2><dl><dt>Fixed pay</dt><dd>A retail role may list a fixed salary. Check whether the amount is hourly or monthly and which shifts it covers.</dd><dt>Negotiable pay</dt><dd>For a photography assignment, ask about the shoot length, editing and number of final images before quoting a fee.</dd></dl></div>
</div></section>
<section class="editorial team" aria-labelledby="shortlist"><div class="wrap editorial-grid"><div class="editorial-copy"><div><p class="eyebrow">For employers</p><h2 id="shortlist">Choosing between applicants?</h2></div>
<p>Choose a question that reflects the role. For customer support, ask “How did you resolve a difficult enquiry?” For an accounting role, ask how the applicant found and corrected a discrepancy.</p></div><img class="editorial-photo" loading="lazy" width="1200" height="800" src="assets/team.webp" alt="Two colleagues share a high five across a sunlit office table."></div></section>
    <section class="questions" aria-labelledby="faq-title">
        <div class="wrap feature-split">
            <h2 id="faq-title">Questions about JobsLoot</h2>
            <div class="faq">
                <details><summary>Who is JobsLoot for?</summary><p>Job seekers and employers across industries can use JobsLoot. Roles can range from software developers and accountants to chefs, sales associates, teachers and electricians.</p></details>
                <details><summary>Can I suggest my own pay?</summary><p>Check the pay type on the listing. For a negotiable job, include your proposed rate when you apply. For a fixed-pay job, review the amount the employer has offered.</p></details>
                <details><summary>Where can I see what happened to an application?</summary><p>Open My Applications. Waiting means the employer has yet to decide. Hired means you were selected. You can use the job chat to arrange the next steps.</p></details>
                <details><summary>Can I hire on behalf of my company?</summary><p>Choose the company in Hiring Accounts if you have permission to post for it. Its jobs and applicants are managed under that hiring account.</p></details>
                <details><summary>How can I delete my account?</summary><p>You can start in your profile settings or contact support if you cannot sign in. <a href="/data-deletion/">Read the data deletion instructions.</a></p></details>
            </div>
        </div>
    </section>
    <?= view('platforms') ?>
</main>
<?= $this->endSection() ?>
