<?php
/**
 * Global full-screen search overlay and editable popular topics.
 *
 * @package Archdiocese_of_Baltimore
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$topics = array();
if ( function_exists( 'get_field' ) ) {
	$saved = get_field( 'balt_search_topics', 'option' );
	if ( is_array( $saved ) ) {
		foreach ( $saved as $topic ) {
			$label = trim( (string) ( $topic['label'] ?? '' ) );
			if ( $label ) {
				$topics[] = array(
					'label' => $label,
					'link'  => is_array( $topic['link'] ?? null ) && ! empty( $topic['link']['url'] ) ? $topic['link'] : null,
				);
			}
		}
	}
}
if ( ! $topics ) {
	foreach ( array( 'My Faith', 'My Marriage', 'Careers', 'Young Adult Opportunities', 'Baptism', 'Vocations' ) as $label ) {
		$topics[] = array( 'label' => $label, 'link' => null );
	}
}
?>
<dialog id="balt-live-search-dialog" class="balt-search-dialog fixed inset-0 box-border m-0 size-full max-h-none max-w-none overflow-x-hidden overflow-y-auto overscroll-contain border-0 bg-transparent px-5 pt-0 pb-10 font-body text-[#153d71] max-[601px]:px-[14px]" aria-labelledby="balt-search-heading m-0 font-body text-[clamp(22px,2vw,26px)] font-bold leading-[1.17] tracking-[-.03em] text-[#123c72] text-balance" aria-describedby="balt-search-intro m-0 border-l border-[#e1e6ed] py-2.5 pl-9 text-xs leading-[1.65] text-[#68788d] max-[601px]:border-l-0 max-[601px]:p-0" data-endpoint="<?php echo esc_url( rest_url( 'balt/v1/live-search' ) ); ?>">
	<button type="button" class="balt-search-close fixed top-[14px] right-[19px] z-[2] inline-flex min-h-11 min-w-[90px] cursor-pointer items-center justify-end gap-2 border-0 bg-transparent p-2 text-[10px] font-bold tracking-[.14em] text-white uppercase hover:text-[#efcf8b]" data-balt-search-close aria-label="<?php esc_attr_e( 'Close search', 'baltimore' ); ?>">
		<span><?php esc_html_e( 'Close', 'baltimore' ); ?></span>
		<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 5l14 14M19 5L5 19"/></svg>
	</button>
	<div class="balt-search-card box-border mx-auto mt-[clamp(84px,10vh,108px)] w-[min(680px,100%)] rounded-[19px] bg-[#fafafa] px-8 pt-8 pb-[34px] shadow-[0_30px_70px_rgba(0,12,32,.25)] max-[601px]:mt-[76px] max-[601px]:rounded-2xl max-[601px]:px-[22px] max-[601px]:pt-[26px] max-[601px]:pb-7">
		<div class="balt-search-heading-row grid grid-cols-2 items-start gap-8 max-[601px]:grid-cols-1 max-[601px]:gap-3">
			<div>
				<p class="balt-search-eyebrow m-0 mb-2 text-[10px] font-bold leading-[1.5] tracking-[.18em] text-[#a0b1c7] uppercase"><?php esc_html_e( 'Archdiocese Knowledge Base', 'baltimore' ); ?></p>
				<h2 id="balt-search-heading m-0 font-body text-[clamp(22px,2vw,26px)] font-bold leading-[1.17] tracking-[-.03em] text-[#123c72] text-balance" class="balt-search-heading m-0 font-body text-[clamp(22px,2vw,26px)] font-bold leading-[1.17] tracking-[-.03em] text-[#123c72] text-balance"><?php esc_html_e( 'How Can We Help You Today?', 'baltimore' ); ?></h2>
			</div>
			<p id="balt-search-intro m-0 border-l border-[#e1e6ed] py-2.5 pl-9 text-xs leading-[1.65] text-[#68788d] max-[601px]:border-l-0 max-[601px]:p-0" class="balt-search-intro m-0 border-l border-[#e1e6ed] py-2.5 pl-9 text-xs leading-[1.65] text-[#68788d] max-[601px]:border-l-0 max-[601px]:p-0"><?php esc_html_e( 'If you are looking for a specific resource or the answer to a question, our knowledge base can connect you with the information you need.', 'baltimore' ); ?></p>
		</div>
		<form class="balt-search-form relative mt-[26px] max-[601px]:mt-[22px]" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-balt-search-form>
			<label class="sr-only" for="balt-live-search-input"><?php esc_html_e( 'Search the Archdiocese', 'baltimore' ); ?></label>
			<svg class="balt-search-icon pointer-events-none absolute top-[14px] left-5 z-[1] text-[#1f314a]" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
			<input id="balt-live-search-input" class="balt-search-input box-border m-0 block h-12 w-full rounded-full border border-transparent bg-[#f1f3f6] pr-[47px] pl-[52px] text-[13px] leading-[1.5] text-[#162c46] outline-none placeholder:text-[#a1aec1] placeholder:opacity-100 focus:border-[#9badc3] focus:shadow-[0_0_0_3px_rgba(27,82,148,.1)]" type="search" name="s" placeholder="<?php esc_attr_e( 'Search here...', 'baltimore' ); ?>" autocomplete="off" autocapitalize="off" spellcheck="false" maxlength="100" role="combobox" aria-autocomplete="list" aria-haspopup="listbox" aria-controls="balt-search-results max-h-[min(415px,48vh)] overflow-y-auto overscroll-contain [scrollbar-width:thin] max-[601px]:max-h-[48vh]" aria-expanded="false" data-balt-search-input>
			<button type="button" class="balt-search-clear absolute top-0.5 right-[9px] flex size-11 cursor-pointer items-center justify-center rounded-full border-0 bg-transparent text-[#9baabd] hover:text-[#14396e]" data-balt-search-clear aria-label="<?php esc_attr_e( 'Clear search', 'baltimore' ); ?>" hidden>
				<svg viewBox="0 0 24 24" width="14" height="14" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 5l14 14M19 5L5 19"/></svg>
			</button>
		</form>
		<div class="balt-search-popular mt-[19px]" data-balt-search-popular>
			<p class="m-0 mb-1.5 text-[11px] font-semibold leading-[1.6] text-[#586b84]"><?php esc_html_e( 'I want to learn more about...', 'baltimore' ); ?></p>
			<div class="balt-search-popular-links flex flex-wrap gap-x-[19px] gap-y-[5px]">
				<?php foreach ( array_slice( $topics, 0, 12 ) as $topic ) : ?>
					<?php if ( $topic['link'] ) : ?>
						<a class="min-h-[25px] cursor-pointer border-0 bg-transparent p-0 text-left text-[11px] font-normal leading-[1.65] text-[#586b84] underline underline-offset-2 hover:text-[#123c72]" href="<?php echo esc_url( $topic['link']['url'] ); ?>"<?php if ( '_blank' === ( $topic['link']['target'] ?? '' ) ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?php echo esc_html( $topic['label'] ); ?></a>
					<?php else : ?>
						<button class="min-h-[25px] cursor-pointer border-0 bg-transparent p-0 text-left text-[11px] font-normal leading-[1.65] text-[#586b84] underline underline-offset-2 hover:text-[#123c72]" type="button" data-balt-search-topic="<?php echo esc_attr( $topic['label'] ); ?>"><?php echo esc_html( $topic['label'] ); ?></button>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="balt-search-feedback mt-[11px]" data-balt-search-feedback hidden>
			<p class="balt-search-hint m-0 mb-2 text-[10px] leading-[1.6] text-[#a2aec0]" data-balt-search-hint hidden><?php esc_html_e( 'Press ↓ to navigate / Enter to select', 'baltimore' ); ?></p>
			<div id="balt-search-results max-h-[min(415px,48vh)] overflow-y-auto overscroll-contain [scrollbar-width:thin] max-[601px]:max-h-[48vh]" class="balt-search-results max-h-[min(415px,48vh)] overflow-y-auto overscroll-contain [scrollbar-width:thin] max-[601px]:max-h-[48vh]" role="listbox" aria-label="<?php esc_attr_e( 'Search suggestions', 'baltimore' ); ?>" data-balt-search-results></div>
			<p class="balt-search-message mx-1 mt-3 mb-0 text-xs leading-[1.6] text-[#62758e]" data-balt-search-message hidden></p>
		</div>
		<p class="sr-only" data-balt-search-announcement role="status" aria-live="polite" aria-atomic="true"></p>
	</div>
</dialog>
