<?php
/**
 * Static FAQ content partial.
 * Loaded by page-templates/t-faq.php.
 *
 * @package psm
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$psm_faq_chevron = do_shortcode( '[ic icon="chevron-down" class="font-1_2"]' );
?>
<div class="psm-faq" itemscope itemtype="https://schema.org/FAQPage">

	<!-- Membership & Fees -->
	<section class="mb-4" aria-labelledby="faq-membership">
		<div class="dflex align-items-center justify-content-between fgap-2 mb-2">
			<h3 id="faq-membership" class="mars-o font-alt font-1_2 fw-700 chd">Membership &amp; Fees</h3>
			<span class="bords-pill pill-sm psm51blue cwhite fs-xs fw-700 upper track-wide">5</span>
		</div>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51blue cwhite fs-xs fw-700 width-2" aria-hidden="true">1</span>
					<span class="f-fill fw-600" itemprop="name">How do I become a member of PSM?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<div itemprop="text">
					<p class="mb-2">To become a Regular Member of PSM:</p>
					<ol class="mb-2">
						<li>Create an account on the <a href="https://registration.psm.org.ph/" class="fw-700 u-link">Philsocmicro Dashboard</a>.</li>
						<li>Sign up for an upcoming PSM event (at the <strong class="cdanger">Non-Member rate</strong>) to take your Oath of Membership.</li>
						<li>Pay the Membership Application Fee via the approved payment channels (Dragonpay, Bank Deposit, or GCash) and keep your proof of payment.</li>
						<li>Submit your Membership Application Form under <strong>View Profile</strong> &rarr; <strong>Become a Member</strong>.</li>
						<li>Attend the event to formally take your <strong>Oath of Membership</strong> and receive your Certificate of Membership.</li>
					</ol>
					<p class="mars-o fs-sm op-90">See the full guide on the <a href="/membership/" class="u-link">Membership page</a>.</p>
				</div>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51blue cwhite fs-xs fw-700 width-2" aria-hidden="true">2</span>
					<span class="f-fill fw-600" itemprop="name">How much is the membership application fee for PSM?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<div itemprop="text">
					<ul class="mb-2">
						<li><strong>Membership Application Fee:</strong> PhP 1,300 (PhP 800 membership fee + PhP 500 first annual due)</li>
						<li><strong>Annual Dues:</strong> PhP 500</li>
						<li><strong>Life Member Fee:</strong> PhP 5,000</li>
					</ul>
					<p class="mars-o fs-sm op-90">Payments may be settled via BPI bank deposit, GCash, or Dragonpay as listed in your dashboard's Payment Instructions page.</p>
				</div>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51blue cwhite fs-xs fw-700 width-2" aria-hidden="true">3</span>
					<span class="f-fill fw-600" itemprop="name">How do I pay my membership or event fees?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<div itemprop="text">
					<p class="mb-2">PSM accepts payments through the following preferred channels:</p>
					<ul class="mb-2">
						<li><strong>Mobile Applications:</strong> GCash or PayMaya transfers</li>
						<li><strong>Bank Transfer / Deposit:</strong> Direct bank deposit, ATM fund transfer, or online bank transfer via BPI</li>
					</ul>
					<p class="mb-2">Always keep a copy of your <strong>proof of payment</strong> (confirmation screenshot or clear deposit slip photo) to upload or submit through the <a href="https://registration.psm.org.ph/" class="u-link">Philsocmicro Dashboard</a>.</p>
					<p class="mars-o fs-sm op-90">For full instructions and official account details, please visit the <a href="/guides-notes-faqs/psm-preferred-payment-methods/" class="fw-700 u-link">PSM Preferred Payment Methods</a> page or check the <strong>Payments</strong> section in your dashboard.</p>
				</div>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51blue cwhite fs-xs fw-700 width-2" aria-hidden="true">4</span>
					<span class="f-fill fw-600" itemprop="name">How do I upgrade my membership status in the dashboard?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<div itemprop="text">
					<p class="mb-2">Log in to the <a href="https://registration.psm.org.ph/" class="fw-700 u-link">Philsocmicro Dashboard</a>, open <strong>View Profile</strong>, and check the <strong>Membership Application</strong> section to submit an application or update request.</p>
					<p class="mars-o fs-sm op-90">If your status does not reflect your oath-taking or payment, email <a href="mailto:support@psm.org.ph" class="u-link">support@psm.org.ph</a> with your name and proof of payment/certificate.</p>
				</div>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51blue cwhite fs-xs fw-700 width-2" aria-hidden="true">5</span>
					<span class="f-fill fw-600" itemprop="name">How do I become a Life Member?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<div itemprop="text">
					<p class="mb-2">Life Membership requires a <strong>minimum of 1 year as a Regular Member</strong> and is subject to evaluation by the Membership Committee. The Life Member fee is <strong>PhP 5,000</strong>. Submit your request through the <a href="https://registration.psm.org.ph/" class="fw-700 u-link">Philsocmicro Dashboard</a> or email <a href="mailto:support@psm.org.ph" class="u-link">support@psm.org.ph</a> for assistance.</p>
					<p class="mars-o fs-sm op-90">View the <a href="/membership/life-members/" class="u-link">List of Regular and Life Members of PSM</a>.</p>
				</div>
			</div>
		</details>
	</section>

	<!-- Events & Registration -->
	<section class="mb-4" aria-labelledby="faq-events">
		<div class="dflex align-items-center justify-content-between fgap-2 mb-2">
			<h3 id="faq-events" class="mars-o font-alt font-1_2 fw-700 chd">Events &amp; Registration</h3>
			<span class="bords-pill pill-sm psm51cyan cwhite fs-xs fw-700 upper track-wide">6</span>
		</div>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51cyan cwhite fs-xs fw-700 width-2" aria-hidden="true">6</span>
					<span class="f-fill fw-600" itemprop="name">What events does PSM host?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">PSM regularly hosts the <strong>Cluster 1 and Cluster 2 Symposia</strong>, <strong>Regional Chapter Conventions</strong>, and the <strong>National Annual Scientific Convention</strong>.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51cyan cwhite fs-xs fw-700 width-2" aria-hidden="true">7</span>
					<span class="f-fill fw-600" itemprop="name">What is the cost of the National Convention?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">Registration fees vary depending on the convention year and registration tier (early vs. regular). For the latest rates, please visit the <a href="/events/" class="fw-700 u-link">PSM Events page</a> and select the current convention&mdash;or click the one featured in the banner on the homepage. You may also view active event fees in the <a href="https://registration.psm.org.ph/" class="u-link">Philsocmicro Dashboard</a>.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51cyan cwhite fs-xs fw-700 width-2" aria-hidden="true">8</span>
					<span class="f-fill fw-600" itemprop="name">What is the cost of the Cluster Symposia?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">Cluster Symposia fees vary per event and year. For the latest rates and inclusions, please visit the <a href="/events/" class="fw-700 u-link">PSM Events page</a> and select the current Cluster Symposium&mdash;or click the one featured in the banner. Active rates are also listed in the <a href="https://registration.psm.org.ph/" class="u-link">Philsocmicro Dashboard</a>.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51cyan cwhite fs-xs fw-700 width-2" aria-hidden="true">9</span>
					<span class="f-fill fw-600" itemprop="name">If I am a student, do you offer student rates?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">Yes. PSM offers discounted <strong>Undergraduate Student</strong> registration rates for both the Cluster Symposia and the National Annual Convention. Exact rates and verification requirements vary per event year&mdash;please check the current event on the <a href="/events/" class="fw-700 u-link">PSM Events page</a> or the one featured in the banner.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51cyan cwhite fs-xs fw-700 width-2" aria-hidden="true">10</span>
					<span class="f-fill fw-600" itemprop="name">If I am a senior citizen, can I avail of the discount mandated by Philippine law?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">Yes. Qualified Senior Citizens are guaranteed the standard statutory <strong>20% senior citizen discount</strong> on applicable registration fees. Simply register for the event and contact <a href="mailto:support@psm.org.ph" class="fw-700 u-link">support@psm.org.ph</a> with a valid Senior Citizen ID so support can process the refund for the discounted amount.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51cyan cwhite fs-xs fw-700 width-2" aria-hidden="true">11</span>
					<span class="f-fill fw-600" itemprop="name">How do I request a refund if I need to cancel an event registration?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<div itemprop="text">
					<p class="mb-2">Send a written refund request to the PSM Treasurer at <a href="mailto:support@psm.org.ph" class="fw-700 u-link">support@psm.org.ph</a> before the event's cancellation cut-off (typically up to two weeks before the event), including:</p>
					<ul class="mb-2">
						<li>Full name and online registration ID number</li>
						<li>Member status and amount paid</li>
						<li>Reason for cancellation and proof of payment</li>
					</ul>
					<p class="mars-o fs-sm op-90">Approved refunds are commonly subject to a <strong>20% administrative fee</strong>. Online transaction fees (e.g., Dragonpay charges) are non-refundable. Read the full <a href="/guides-notes-faqs/refund-and-cancellation-policy/" class="fw-700 u-link">Refund and Cancellation Policy</a> for complete guidelines and deadlines.</p>
				</div>
			</div>
		</details>
	</section>

	<!-- Abstract Submissions -->
	<section class="mb-4" aria-labelledby="faq-abstracts">
		<div class="dflex align-items-center justify-content-between fgap-2 mb-2">
			<h3 id="faq-abstracts" class="mars-o font-alt font-1_2 fw-700 chd">Abstract Submissions</h3>
			<span class="bords-pill pill-sm psm51green cwhite fs-xs fw-700 upper track-wide">9</span>
		</div>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51green cwhite fs-xs fw-700 width-2" aria-hidden="true">12</span>
					<span class="f-fill fw-600" itemprop="name">How do I submit abstracts to PSM?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<div itemprop="text">
					<ol class="mars-o">
						<li>Prepare your abstract following the required event formatting guidelines (<strong>.doc</strong> or <strong>.docx</strong> format only).</li>
						<li>Log in to the <a href="https://registration.psm.org.ph/" class="fw-700 u-link">Philsocmicro Dashboard</a>.</li>
						<li>Open the <strong>Abstract</strong> section on the sidebar menu.</li>
						<li>Fill out the required fields for your category (e.g., Best Paper Competition, Technical Session, or Poster Presentation) and upload your file.</li>
					</ol>
				</div>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51green cwhite fs-xs fw-700 width-2" aria-hidden="true">13</span>
					<span class="f-fill fw-600" itemprop="name">When is the acceptance date for abstract submissions?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">Abstract submission deadlines and acceptance dates vary per event. Check the official Call for Abstracts announcement for the specific convention or symposium, or monitor your <a href="https://registration.psm.org.ph/" class="u-link">Philsocmicro Dashboard</a> for status updates.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51green cwhite fs-xs fw-700 width-2" aria-hidden="true">14</span>
					<span class="f-fill fw-600" itemprop="name">How can I communicate with the evaluators of my abstract?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">Please contact the PSM Secretariat / Support team at <a href="mailto:support@psm.org.ph" class="fw-700 u-link">support@psm.org.ph</a> for inquiries regarding your abstract evaluation, or follow any review instructions sent through your <a href="https://registration.psm.org.ph/" class="u-link">Philsocmicro Dashboard</a>.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51green cwhite fs-xs fw-700 width-2" aria-hidden="true">15</span>
					<span class="f-fill fw-600" itemprop="name">Which category should I choose &mdash; Non-Professional or Professional?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text"><strong>Non-Professional</strong> is for Senior High School and Undergraduate students (<em>BPC-NP</em> is open to undergraduate students). <strong>Professional</strong> is for graduate students and researchers.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51green cwhite fs-xs fw-700 width-2" aria-hidden="true">16</span>
					<span class="f-fill fw-600" itemprop="name">Do I have to be a PSM member to submit?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">Yes for the <strong>Best Paper Competition (BPC)</strong> and <strong>Best Poster Paper Competition</strong> (the presenting author or at least one co-author must hold regular/current PSM membership). It is not required for <strong>Non-Competing Posters</strong> or <strong>Technical Sessions</strong>, though convention registration is required to present.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51green cwhite fs-xs fw-700 width-2" aria-hidden="true">17</span>
					<span class="f-fill fw-600" itemprop="name">Can I submit a study that was already presented or published elsewhere?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">No. All four tracks require original, unpublished research that has not been presented at another regional, national, or international conference, event, or competition.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51green cwhite fs-xs fw-700 width-2" aria-hidden="true">18</span>
					<span class="f-fill fw-600" itemprop="name">Why do I need to submit two versions of my abstract?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">All tracks use blind review. You must submit one <strong>complete version</strong> (with all author names and affiliations) and one <strong>anonymized version</strong> (names and affiliations removed) in editable <code>.doc</code> or <code>.docx</code> format.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51green cwhite fs-xs fw-700 width-2" aria-hidden="true">19</span>
					<span class="f-fill fw-600" itemprop="name">What happens if a Competing Poster scores 70&ndash;74% during screening?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">A minimum score of <strong>75%</strong> is required to advance in the Best Poster Paper Competition. Abstracts scoring <strong>70&ndash;74%</strong> are offered a slot in the <strong>Non-Competing Poster Paper Presentation</strong> category.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51green cwhite fs-xs fw-700 width-2" aria-hidden="true">20</span>
					<span class="f-fill fw-600" itemprop="name">Where can I find the full guidelines?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">The full guidelines, formatting rules, templates, and poster specifications for all four tracks are available for download directly inside the submission forms on the day submissions open at <a href="https://www.psm.org.ph/" class="fw-700 u-link">psm.org.ph</a>.</p>
			</div>
		</details>
	</section>

	<!-- Contact & Governance -->
	<section class="mb-2" aria-labelledby="faq-contact">
		<div class="dflex align-items-center justify-content-between fgap-2 mb-2">
			<h3 id="faq-contact" class="mars-o font-alt font-1_2 fw-700 chd">Contact &amp; Governance</h3>
			<span class="bords-pill pill-sm psm51loblue cwhite fs-xs fw-700 upper track-wide">3</span>
		</div>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51loblue cwhite fs-xs fw-700 width-2" aria-hidden="true">21</span>
					<span class="f-fill fw-600" itemprop="name">How do I contact PSM (phone number, email, and office details)?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<ul class="mars-o" itemprop="text">
					<li><strong>General, Membership, Events &amp; Sponsorship:</strong> <a href="mailto:support@psm.org.ph" class="u-link">support@psm.org.ph</a></li>
					<li><strong>Government / Legal / Alternative Email:</strong> <a href="mailto:thephilsocmicro@gmail.com" class="u-link">thephilsocmicro@gmail.com</a></li>
					<li><strong>Telephone / Fax:</strong> (+63) 49 536 5794</li>
					<li><strong>Office / Secretariat Address:</strong> Juan V. Pancho, 1st Floor, SEARCA Hotel Residence Business Center, U.P. Los Ba&ntilde;os, College, 4031, Laguna, Philippines</li>
				</ul>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51loblue cwhite fs-xs fw-700 width-2" aria-hidden="true">22</span>
					<span class="f-fill fw-600" itemprop="name">Who are the previous officers of PSM?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">Placeholder answer: Add link to the archive page of past PSM officers here.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51loblue cwhite fs-xs fw-700 width-2" aria-hidden="true">23</span>
					<span class="f-fill fw-600" itemprop="name">Who are the current officers of PSM?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">You can view the current list of PSM Executive Board officers, division representatives, and regional chapter officers on the <a href="/psm-leadership/" class="fw-700 u-link">PSM Leadership</a> page.</p>
			</div>
		</details>
	</section>

	<!-- PSM Online Account -->
	<section class="mb-4" aria-labelledby="faq-online-account">
		<div class="dflex align-items-center justify-content-between fgap-2 mb-2">
			<h3 id="faq-online-account" class="mars-o font-alt font-1_2 fw-700 chd">PSM Online Account</h3>
			<span class="bords-pill pill-sm psm51blue cwhite fs-xs fw-700 upper track-wide">4</span>
		</div>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51blue cwhite fs-xs fw-700 width-2" aria-hidden="true">24</span>
					<span class="f-fill fw-600" itemprop="name">What is a PSM Online Account?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">A PSM Online Account serves as your digital ID for events held by the PSM national board. It was introduced starting with the 44th Annual Convention to streamline online registration for membership and event participation.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51blue cwhite fs-xs fw-700 width-2" aria-hidden="true">25</span>
					<span class="f-fill fw-600" itemprop="name">Does having a PSM Online Account mean I am an official PSM member?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">No. Having a PSM Online Account does <strong>not</strong> constitute official PSM membership. PSM maintains its official member database separately offline. To apply for membership, please visit the <a href="/membership/" class="fw-700 u-link">Membership</a> page.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51blue cwhite fs-xs fw-700 width-2" aria-hidden="true">26</span>
					<span class="f-fill fw-600" itemprop="name">What can I do with a PSM Online Account?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">You can register for events, submit abstracts, process payments, generate invitation letters, and access exclusive downloads. Services tied to the account are currently limited to PSM national conventions and cluster symposia.</p>
			</div>
		</details>

		<details class="balice bords-5 card-shads mb-2" itemscope itemprop="mainEntity" itemtype="https://schema.org/Question">
			<summary class="balice chd pads-b dflex no-wrap align-items-center justify-content-between fgap-2">
				<span class="dflex no-wrap align-items-center fgap-2 f-fill">
					<span class="circle center-f f-noshrink psm51blue cwhite fs-xs fw-700 width-2" aria-hidden="true">27</span>
					<span class="f-fill fw-600" itemprop="name">How do I create a PSM Online Account?</span>
				</span>
				<span class="f-noshrink"><?php echo $psm_faq_chevron; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</summary>
			<div class="pads-c lh-relaxed" itemscope itemprop="acceptedAnswer" itemtype="https://schema.org/Answer">
				<p class="mars-o" itemprop="text">All you need is a valid email address. You can sign up or log in anytime through the <a href="https://registration.psm.org.ph/" class="fw-700 u-link">registration portal</a>.</p>
			</div>
		</details>
	</section>

</div>
