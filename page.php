<?php

/**
 * Default page template (Privacy Policy, Terms, and other plain pages)
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#page
 * @package CyanTheme
 */

use Cyan\Theme\Helpers\Templates;

defined('ABSPATH') || exit;

get_header();
?>

<?php Templates::getPart('breadcrumb'); ?>

<main id="page" class="container pb-10 lg:pb-16">

	<?php while (have_posts()) : the_post(); ?>

		<div class="mx-auto flex w-full max-w-[900px] flex-col gap-5 lg:gap-6">

			<div class="flex flex-col gap-3">
				<h1 class="text-xl lg:text-2xl font-bold text-cynTextBlack">
					<?php the_title(); ?>
				</h1>
				<?php if (has_excerpt()) : ?>
					<p class="text-sm font-medium text-cynTextGray">
						<?php echo esc_html(get_the_excerpt()); ?>
					</p>
				<?php endif; ?>
			</div>

			<?php if (has_post_thumbnail()) : ?>
				<?php the_post_thumbnail('large', ['class' => 'w-full h-48 lg:h-72 rounded-2xl object-cover', 'alt' => esc_attr(get_the_title())]); ?>
			<?php endif; ?>

			<div class="flex flex-col gap-3 [&_a]:text-cynBlue [&_a]:underline [&_a]:underline-offset-2 [&_h2]:border-t [&_h2]:border-cynBorder [&_h2]:pt-5 [&_h2]:text-base [&_h2]:font-bold [&_h2]:text-cynTextBlack [&>h2:first-child]:border-t-0 [&>h2:first-child]:pt-0 [&_h3]:text-sm [&_h3]:font-medium [&_h3]:text-cynTextBlack [&_h4]:text-sm [&_h4]:font-medium [&_h4]:text-cynTextBlack [&_p]:text-sm [&_p]:font-medium [&_p]:text-cynTextGray [&_ul]:list-disc [&_ol]:list-decimal [&_ul]:ps-5 [&_ol]:ps-5 [&_li]:text-sm [&_li]:font-medium [&_li]:text-cynTextGray [&_img]:w-full [&_img]:rounded-2xl [&_img]:object-cover [&_blockquote]:rounded-2xl [&_blockquote]:bg-cynBG [&_blockquote]:p-4 [&_blockquote]:text-sm [&_blockquote]:font-medium [&_table]:w-full [&_table]:text-sm [&_th]:text-start [&_th]:font-semibold [&_td]:py-1">
				<?php the_content(); ?>
			</div>

		</div>

	<?php endwhile; ?>

</main>

<?php get_footer(); ?>