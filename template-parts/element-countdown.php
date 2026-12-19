<?php

/**
 * Template part for displaying countdown timer.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>
<?php if (get_theme_mod('countdown_display', 'hide-me') !== 'hide-me') : ?>
	<section id="clock-section" style="margin-top: 2rem;" class="fhome tar-limits block-me" role="region" aria-label="Event countdown timer"> 
<?php
	$countdown_date = get_theme_mod('countdown_date');
	$countdown_time = get_theme_mod('countdown_time', '00:00:00');
	if ($countdown_date) {
		try {
			$date_obj = new DateTime($countdown_date . ' ' . $countdown_time, new DateTimeZone('UTC'));
			$iso_utc = $date_obj->format('Y-m-d\TH:i:s\Z'); // ISO 8601 UTC
		} catch (Exception $e) {
			$iso_utc = gmdate('Y-m-d\TH:i:s\Z');
		}
	} else {
		$iso_utc = gmdate('Y-m-d\TH:i:s\Z');
	}
?>

	<div class=" sr-only name"> PSM Countdown Event Timer </div>
		<div class="dflex bfgray cnew inline-radius-most ovfh" style="box-shadow:0.5rem 0.5rem 0 aliceblue">
			<div id="clock-left" class="col-12 flex-me align-items-center justify-content-end text-align-right col-md-5 psm51blue cwhite">
				<div class="justify-lg-content-end justify-content-center font-1_5">
					<?php echo esc_html(get_theme_mod('countdown_timer_text', 'Event')); ?><svg class="icon icon-clock font-2" style="vertical-align: middle ; margin-left: 1.5rem" aria-hidden="true">
						<use xlink:href="#icon-clock"></use>
					</svg>
				</div>
			</div>
			<div id="clock-right" class="col-xs-12 col-md-7 cnbl pads-r grid">
				<div id="clock" class="pads-5 center-me lozad animated fadeIn dflex" role="timer" aria-live="polite" aria-label="Event countdown timer">
					<div id='cc-days' class="c-c-circle bwhite" role="img" aria-labelledby="days-label">
						<div id="c-days" class="c-c-text cnbl" aria-describedby="days-desc"></div>
						<div class="c-c-wor" id="days-label">DAYS</div>
						<div class="sr-only" id="days-desc">Days remaining until event</div>
					</div>
					<div id='cc-hr' class="c-c-circle bwhite" role="img" aria-labelledby="hours-label">
						<div id="c-hours" class="c-c-text cnbl" aria-describedby="hours-desc"></div>
						<div class="c-c-wor" id="hours-label">HRS</div>
						<div class="sr-only" id="hours-desc">Hours remaining until event</div>
					</div>
					<div id='cc-min' class="c-c-circle bwhite" role="img" aria-labelledby="minutes-label">
						<div id="c-mins" class="c-c-text cnbl" aria-describedby="minutes-desc"></div>
						<div class="c-c-wor" id="minutes-label">MIN</div>
						<div class="sr-only" id="minutes-desc">Minutes remaining until event</div>
					</div>
					<div id='cc-sec' class="c-c-circle bwhite" role="img" aria-labelledby="seconds-label">
						<div id="c-secs" class="c-c-text cnbl" aria-describedby="seconds-desc"></div>
						<div class="c-c-wor" id="seconds-label">SEC</div>
						<div class="sr-only" id="seconds-desc">Seconds remaining until event</div>
					</div>
					<div id="clock-notice" class="pads-v-1 font-1_5 animated fadeIn" style="display: none; height: 80px"> <?php echo esc_html(get_theme_mod('countdown_timer_posttext', 'Event On Going/ Finished')); ?></div>
				</div>
				<div class="clear"></div>
			</div>
		</div>
	</section>
	<script>
		const cdays = document.getElementById("c-days");
		const chours = document.getElementById("c-hours");
		const cmins = document.getElementById("c-mins");
		const csecs = document.getElementById("c-secs");
		cdays.innerHTML = "00";
		chours.innerHTML = "00";
		cmins.innerHTML = "00";
		csecs.innerHTML = "00";
		const countDownDate = new Date("<?php echo esc_js($iso_utc); ?>").getTime();
		const x = setInterval(() => {
			const now = new Date().getTime();
			const distance = countDownDate - now;
			const days = Math.floor(distance / (1000 * 60 * 60 * 24));
			const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
			const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
			const seconds = Math.floor((distance % (1000 * 60)) / 1000);
			cdays.innerHTML = Math.max(0, days).toString().padStart(2, '0');
			chours.innerHTML = Math.max(0, hours).toString().padStart(2, '0');
			cmins.innerHTML = Math.max(0, minutes).toString().padStart(2, '0');
			csecs.innerHTML = Math.max(0, seconds).toString().padStart(2, '0');
			if (distance < 0) {
				clearInterval(x);
				document.getElementById("cc-days").style.display = "none";
				document.getElementById("cc-hr").style.display = "none";
				document.getElementById("cc-min").style.display = "none";
				document.getElementById("cc-sec").style.display = "none";
				document.getElementById("clock-notice").style.display = "block";
			}
		}, 1000);
	</script>
<?php endif; ?>