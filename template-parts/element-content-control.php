<?php
/**
 * Template part for displaying content controls like font size, translate, and share buttons.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>
<div class="tar-top-content p-rel col-sm-12 col-md-4 col-lg-4 flex-item-right text-right">
	<?php
    get_template_part('template-parts/element', 'font-control');
    get_template_part('template-parts/element', 'translate');
    get_template_part('template-parts/element', 'share');
    ?>
</div>