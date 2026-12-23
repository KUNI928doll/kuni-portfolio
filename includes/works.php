<?php
// 制作実績（管理画面の「制作実績」から新しい順に 3 件を表示）
$works_query = new WP_Query([
  'post_type'      => 'works',
  'posts_per_page' => 3,
  'no_found_rows'  => true,
  'meta_query'     => tsumugu_works_card_meta_query(), // 「テキストだけで載せる」実績は出さない
]);
$revealDelay = 0;
?>
<section class="p-topWorks p-top__works" id="works">
  <div class="l-container">
    <h2 class="p-topWorks__heading js-reveal js-reveal--up">
      <span class="p-topWorks__headingJa">制作実績</span>
      <span class="p-topWorks__headingEn">Works</span>
    </h2>
    <?php if ($works_query->have_posts()) : ?>
      <ul class="p-topWorks__list">
        <?php while ($works_query->have_posts()) : $works_query->the_post(); ?>
          <li class="p-topWorks__item js-reveal" data-reveal-delay="<?php echo $revealDelay; ?>">
            <?php $work_video = get_post_meta(get_the_ID(), 'works_video', true); ?>
            <?php $is_new = tsumugu_works_is_new(get_the_ID()); ?>
            <a class="p-topWorks__link<?php echo $work_video ? ' js-hoverVideoCard' : ''; ?>" href="<?php the_permalink(); ?>">
              <figure class="p-topWorks__img<?php echo $work_video ? ' p-topWorks__img--video' : ''; ?>" style="view-transition-name: work-<?php the_ID(); ?>;">
                <?php if (has_post_thumbnail()) : ?>
                  <?php /* 表示幅は PC で約 240px、SP でほぼ全幅。sizes を書かないと
           WordPress の既定（1024px）のまま一番大きい画像が選ばれる */ ?>
                  <?php /* 2026-12-24 メディア側に alt が入っていないため alt="" で出ていた */ ?>
                  <?php the_post_thumbnail('large', [
                    'sizes' => '(min-width: 768px) 18vw, 90vw',
                    'alt'   => esc_attr(get_the_title() . 'の画面'),
                  ]); ?>
                <?php endif; ?>
                <?php if ($work_video) : ?>
                  <video class="p-topWorks__video js-hoverVideo" src="<?php echo esc_url($work_video); ?>" muted loop playsinline preload="none" aria-hidden="true"></video>
                <?php endif; ?>
                <?php if ($is_new) : ?>
                  <span class="c-tag c-tag--new p-topWorks__new">NEW</span>
                <?php endif; ?>
              </figure>
              <?php $terms = tsumugu_works_tags(get_the_ID()); ?>
              <?php $client = get_post_meta(get_the_ID(), 'works_client', true); ?>
              <div class="p-topWorks__body">
                <?php if ($terms) : ?>
                  <ul class="p-topWorks__tags">
                    <?php foreach ($terms as $term) : ?>
                      <li class="c-tag c-tag--<?php echo esc_attr($term->slug); ?>"><?php echo esc_html($term->name); ?></li>
                    <?php endforeach; ?>
                  </ul>
                <?php endif; ?>
                <h3 class="p-topWorks__title"><?php the_title(); ?></h3>
                <?php if ($client) : ?>
                  <p class="p-topWorks__client"><?php echo esc_html($client); ?></p>
                <?php endif; ?>
                <p class="p-topWorks__date"><?php echo esc_html(get_the_date('Y年n月')); ?></p>
                <?php $point = get_post_meta(get_the_ID(), 'works_point', true); ?>
                <?php if ($point) : ?>
                  <p class="p-topWorks__point"><?php echo esc_html($point); ?></p>
                <?php endif; ?>
              </div>
            </a>
          </li>
          <?php $revealDelay += 120; ?>
        <?php endwhile; ?>
      </ul>
      <?php wp_reset_postdata(); ?>
    <?php endif; ?>
    <div class="p-topWorks__ongoing js-reveal">
      <p class="p-topWorks__ongoingLabel">ただいま制作中</p>
      <div class="p-topWorks__ongoingBody">
        <?php /* 制作中の案件が増えたら、ここの数も直す。
                 いまは カフェ・不動産会社・カメラマン の3件（2026-12-17 時点）。
                 実績一覧の「制作中」タグが付いた件数と合わせる */ ?>
        <p class="p-topWorks__ongoingTitle">カフェのHP ほか2件</p>
        <p class="p-topWorks__ongoingText">公開後に詳しく掲載します</p>
      </div>
    </div>
    <a class="c-btn p-topWorks__more js-reveal" href="<?php echo esc_url(get_post_type_archive_link('works')); ?>">もっと見る</a>
    <?php
    // 「これまでの制作実績」（一覧ページのテキストのカード）の件数
    $history_count = tsumugu_works_history_count();
    ?>
    <?php if ($history_count) : ?>
      <p class="p-topWorks__history js-reveal">
        <a href="<?php echo esc_url(get_post_type_archive_link('works') . '#history'); ?>">制作・サイト改修の実績 全<?php echo esc_html($history_count); ?>件の一覧はこちら</a>
      </p>
    <?php endif; ?>
  </div>
</section>
