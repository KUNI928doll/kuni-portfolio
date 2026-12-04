<?php
/**
 * これまでの制作実績（テキストのカード・種類で絞り込み）
 * 実績一覧ページ（archive-works.php）の l-container の中で読み込む。
 * 管理画面の制作実績で「【一覧】種類」を選んだものを、新しい順にすべて並べる
 */
$history_query = new WP_Query([
  'post_type'      => 'works',
  'posts_per_page' => -1,
  'no_found_rows'  => true,
  'meta_query'     => [
    ['key' => 'works_kind', 'value' => array_keys(tsumugu_works_kinds()), 'compare' => 'IN'],
  ],
]);
if (!$history_query->have_posts()) {
  return;
}

$kinds = tsumugu_works_kinds();
$kind_counts = array_fill_keys(array_keys($kinds), 0);
$last_modified = 0;
foreach ($history_query->posts as $history_post) {
  $kind_counts[get_post_meta($history_post->ID, 'works_kind', true)]++;
  $last_modified = max($last_modified, (int) get_post_modified_time('U', false, $history_post));
}
?>
<section class="p-worksHistory" id="history">
    <h2 class="p-worksHistory__heading js-reveal js-reveal--up">これまでの制作実績</h2>
    <p class="p-worksHistory__meta js-reveal">
      全<?php echo esc_html($history_query->post_count); ?>件
      <span class="p-worksHistory__updated">※<?php echo esc_html(wp_date('Y年n月', $last_modified)); ?>更新</span>
    </p>
    <p class="p-worksHistory__lead js-reveal">お客様の情報を守るため、社名は伏せて業種で記載しているものがあります。</p>

    <div class="p-worksHistory__filter js-reveal" role="group" aria-label="種類で絞り込む">
      <button class="p-worksHistory__filterBtn js-worksFilter" type="button" data-filter="all" aria-pressed="true">すべて</button>
      <?php foreach ($kinds as $slug => $label) : ?>
        <?php if ($kind_counts[$slug] > 0) : ?>
          <button class="p-worksHistory__filterBtn js-worksFilter" type="button" data-filter="<?php echo esc_attr($slug); ?>" aria-pressed="false"><?php echo esc_html($label); ?></button>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <ul class="p-worksHistory__list">
      <?php while ($history_query->have_posts()) : $history_query->the_post(); ?>
        <?php
        $kind = get_post_meta(get_the_ID(), 'works_kind', true);
        $specs = array_filter([
          'サイト形態' => get_post_meta(get_the_ID(), 'works_form', true),
          '担当ページ数' => get_post_meta(get_the_ID(), 'works_pages', true),
          '期間' => get_post_meta(get_the_ID(), 'works_span', true),
        ]);
        $lines = array_filter(array_map('trim', preg_split('/\R/u', (string) get_post_meta(get_the_ID(), 'works_list_text', true))));
        $is_ongoing = get_post_meta(get_the_ID(), 'works_ongoing', true) === '1';
        $has_detail = get_post_meta(get_the_ID(), 'works_text_only', true) !== '1';
        ?>
        <li class="p-worksHistory__item js-worksHistoryItem" data-kind="<?php echo esc_attr($kind); ?>">
          <div class="p-worksHistory__tags">
            <span class="c-tag p-worksHistory__kind p-worksHistory__kind--<?php echo esc_attr($kind); ?>"><?php echo esc_html($kinds[$kind]); ?></span>
            <?php if ($is_ongoing) : ?>
              <span class="c-tag p-worksHistory__ongoing">制作中</span>
            <?php endif; ?>
          </div>
          <h3 class="p-worksHistory__title"><?php the_title(); ?></h3>
          <?php if ($specs) : ?>
            <dl class="p-worksHistory__specs">
              <?php foreach ($specs as $spec_label => $spec_value) : ?>
                <div class="p-worksHistory__spec">
                  <dt><?php echo esc_html($spec_label); ?></dt>
                  <dd><?php echo esc_html($spec_value); ?></dd>
                </div>
              <?php endforeach; ?>
            </dl>
          <?php endif; ?>
          <?php if (count($lines) > 1) : ?>
            <ul class="p-worksHistory__points">
              <?php foreach ($lines as $line) : ?>
                <li><?php echo esc_html($line); ?></li>
              <?php endforeach; ?>
            </ul>
          <?php elseif ($lines) : ?>
            <p class="p-worksHistory__text"><?php echo esc_html(reset($lines)); ?></p>
          <?php endif; ?>
          <?php if ($has_detail) : ?>
            <a class="p-worksHistory__detail" href="<?php the_permalink(); ?>">詳しく見る</a>
          <?php endif; ?>
        </li>
      <?php endwhile; ?>
      <?php wp_reset_postdata(); ?>
    </ul>
</section>
