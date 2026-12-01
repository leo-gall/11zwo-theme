<?php
/**
 * Kontakt-Abschnitt im Stil des Mach-mit-Formulars; trägt die Anker
 * #mitmachen und #formular, damit alle "Mach mit"-Links hier landen.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$email   = $attributes['email'] ?? '';
$telefon = $attributes['telefon'] ?? '';
?>
<section id="mitmachen" class="scroll-mt-28 bg-signal text-white">
	<div id="formular" class="mx-auto max-w-7xl scroll-mt-28 px-5 py-14 md:px-8 md:py-20">
		<div class="grid items-center gap-10 lg:grid-cols-[2fr_3fr] lg:gap-16">
			<div>
				<h2 class="font-display text-3xl font-black text-white md:text-5xl"><?php echo esc_html( $attributes['title'] ?? '' ); ?></h2>
				<p class="mt-4 max-w-md text-lg text-white/90"><?php echo esc_html( $attributes['text'] ?? '' ); ?></p>
			</div>
			<div class="grid gap-4 sm:grid-cols-2">
				<?php if ( $email ) : ?>
					<a href="<?php echo esc_url( 'mailto:' . $email . '?subject=' . rawurlencode( 'Mach mit' ) ); ?>" class="group flex flex-col gap-3 border-2 border-white/40 p-6 transition-colors hover:border-white hover:bg-white hover:text-signal">
						<?php echo elfzwo_icon( 'mail', 'h-7 w-7' ); // phpcs:ignore -- bereits escaped ?>
						<span class="text-sm font-semibold uppercase tracking-wide text-white/80 group-hover:text-signal/80">E-Mail schreiben</span>
						<span class="break-all text-lg font-bold"><?php echo esc_html( $email ); ?></span>
					</a>
				<?php endif; ?>
				<?php if ( $telefon ) : ?>
					<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $telefon ) ); ?>" class="group flex flex-col gap-3 border-2 border-white/40 p-6 transition-colors hover:border-white hover:bg-white hover:text-signal">
						<?php echo elfzwo_icon( 'phone', 'h-7 w-7' ); // phpcs:ignore -- bereits escaped ?>
						<span class="text-sm font-semibold uppercase tracking-wide text-white/80 group-hover:text-signal/80">Anrufen</span>
						<span class="text-lg font-bold"><?php echo esc_html( $telefon ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
