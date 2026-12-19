<button id="darkmode-toggle" class="psm-darkmode pads-r mars-o center-b tall-me bclear cnbl no-border inline-block-me " aria-pressed="false" type="button" aria-label="Toggle dark mode">
	<span class="icon-sun animated fade-in d-none" aria-hidden="true" title="Light Mode">
		<span class="inline-block-me o width-2 bw bshads bblusky cwhite">
			<svg class="icon icon-sun font-1">
				<use xlink:href="#icon-sun"></use>
			</svg>
		</span>
	</span>
	<span class="icon-moon animated fade-in d-none" aria-hidden="true" title="Dark Mode">
		<span class="inline-block-me o width-2 bw bshads bblusky cwhite">
			<svg class="icon icon-moon font-1">
				<use xlink:href="#icon-moon"></use>
			</svg>
		</span>
	</span>
	<span class="toggle-label sr-only">Dark Mode</span>
</button>
<button id="nav-search" class="psm-search icon-search pads-r mars-o center-b tall-me bclear cnbl no-border inline-block-me" onclick="myToggleSearch()" tabindex="0" type="button" aria-label="Toggle Search bar" aria-expanded="false" aria-controls="search-tog">
	<span class="inline-block-me o width-2 bw bshads bblue cwhite">
		<svg class="icon icon-search font-1" aria-hidden="true" style="font-size: 1.4rem;">
			<use xlink:href="#icon-search"></use>
		</svg>
	</span>
	<span class="screen-reader-text"> search toggle </span>
</button>
<script> (function() { const toggle = document.getElementById('darkmode-toggle'); if (!toggle) return; const sun = toggle.querySelector('.icon-sun'); const moon = toggle.querySelector('.icon-moon'); const label = toggle.querySelector('.toggle-label'); const stored = localStorage.getItem('philsoc-darkmode'); const isDark = stored === 'dark'; function setMode(dark) { document.body.classList.toggle('darkmode', dark); toggle.setAttribute('aria-pressed', dark ? 'true' : 'false'); if (sun) { sun.classList.toggle('inline-block-me', dark); sun.classList.toggle('d-none', !dark); sun.setAttribute('aria-hidden', dark ? 'false' : 'true'); } if (moon) { moon.classList.toggle('inline-block-me', !dark); moon.classList.toggle('d-none', dark); moon.setAttribute('aria-hidden', dark ? 'true' : 'false'); } if (label) label.textContent = dark ? 'Light Mode' : 'Dark Mode'; } setMode(isDark); toggle.addEventListener('click', function() { const dark = !document.body.classList.contains('darkmode'); setMode(dark); localStorage.setItem('philsoc-darkmode', dark ? 'dark' : 'light'); }); })(); </script>