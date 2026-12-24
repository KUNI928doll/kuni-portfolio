  <?php $img = get_theme_file_uri('/assets/img'); ?>
  <footer class="l-footer">
    <div class="l-footer__logo">
      <img src="<?php echo $img; ?>/logo.png" alt="Tsumugu" width="536" height="448">
    </div>
    <?php
    // 2026-12-24 事業主の方向けのページ（/support/）への入口。
    // トップは制作会社様向けなので、ヘッダーのナビには入れずフッターに置く。
    // ナビに入れると、制作会社の方から見て「どちら向けの人か」が分かりにくくなる
    $support_page = get_page_by_path('support');
    ?>
    <?php if ($support_page && $support_page->post_status === 'publish') : ?>
      <nav class="l-footer__nav" aria-label="フッター">
        <a class="l-footer__navLink" href="<?php echo esc_url(get_permalink($support_page)); ?>"<?php echo is_page($support_page->ID) ? ' aria-current="page"' : ''; ?>>ホームページのお困りごと（事業主の方へ）</a>
      </nav>
    <?php endif; ?>
  </footer>
  <?php get_template_part('includes/totop'); ?>
  <?php wp_footer(); ?>
</body>
</html>
