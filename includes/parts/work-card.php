<?php
/**
 * 制作実績カード（アーカイブのループ内で使用・引数不要）
 */
$terms = tsumugu_works_tags(get_the_ID());
$work_video = get_post_meta(get_the_ID(), 'works_video', true);
$is_new = tsumugu_works_is_new(get_the_ID());
?>
<li class="p-workCard js-reveal">
  <a class="p-workCard__link<?php echo $work_video ? ' js-hoverVideoCard' : ''; ?>" href="<?php the_permalink(); ?>">
    <figure class="p-workCard__img" style="view-transition-name: work-<?php the_ID(); ?>;">
      <?php if (has_post_thumbnail()) : ?>
        <?php /* 表示幅は PC で約 240px、SP でほぼ全幅。sizes を書かないと
           WordPress の既定（1024px）のまま一番大きい画像が選ばれる */ ?>
        <?php /* 2026-12-24 メディア側に alt が入っていないため alt="" で出ていた。
           すぐ下に実績名があるので読み上げが重なりすぎないよう「○○の画面」にとどめる */ ?>
        <?php the_post_thumbnail('large', [
          'sizes' => '(min-width: 768px) 18vw, 90vw',
          'alt'   => esc_attr(get_the_title() . 'の画面'),
        ]); ?>
      <?php endif; ?>
      <?php if ($work_video) : ?>
        <video class="p-workCard__video js-hoverVideo" src="<?php echo esc_url($work_video); ?>" muted loop playsinline preload="none" aria-hidden="true"></video>
      <?php endif; ?>
      <?php if ($is_new) : ?>
        <span class="c-tag c-tag--new p-workCard__new">NEW</span>
      <?php endif; ?>
    </figure>
    <div class="p-workCard__body">
      <?php if ($terms) : ?>
        <ul class="p-workCard__tags">
          <?php foreach ($terms as $term) : ?>
            <li class="c-tag c-tag--<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <h3 class="p-workCard__title"><?php the_title(); ?></h3>
      <p class="p-workCard__date"><?php echo esc_html(get_the_date('Y年n月')); ?></p>
    </div>
  </a>
</li>
