<?php
$img = get_theme_file_uri('/assets/img');

/**
 * Contact Form 7 のフォームを「タイトル」で取得して表示する。
 * 管理画面で作った CF7 フォーム（タイトル：お問い合わせ）を自動で拾うので、
 * ショートコード ID をテーマに書かなくてよい。
 * CF7 未導入 or 未作成のときは、従来の「お問い合わせはこちら」ボタンを表示。
 */
$cf7_title = 'お問い合わせ';
$cf7_form_id = 0;
if (defined('WPCF7_VERSION')) {
  $cf7_posts = get_posts([
    'post_type'      => 'wpcf7_contact_form',
    'title'          => $cf7_title,
    'posts_per_page' => 1,
    'fields'         => 'ids',
    'no_found_rows'  => true,
  ]);
  if (!empty($cf7_posts)) {
    $cf7_form_id = (int) $cf7_posts[0];
  }
}
?>
<section class="p-topContact p-top__contact" id="contact">
  <div class="l-container">
    <div class="p-topContact__inner">
      <h2 class="p-topContact__heading js-reveal js-reveal--up">
        <span class="p-topContact__en">Contact</span>
        <span class="p-topContact__ja">お問い合わせ</span>
      </h2>
      <p class="p-topContact__lead js-reveal" data-reveal-delay="120"><strong class="p-topContact__leadStrong">まずはメッセージで、お気軽にご相談ください。</strong><br>「この作業も頼める？」のひとことだけでも大丈夫です。<br>お役に立てるところを具体的にお返事します。<br>内容を拝見し、<strong class="p-topContact__leadStrong">2営業日以内</strong>にご連絡いたします。</p>
      <p class="p-topContact__chatwork js-reveal" data-reveal-delay="160">フォーム以外でも、使い慣れたほうでご連絡いただけます。</p>
      <ul class="p-topContact__channels js-reveal" data-reveal-delay="180">
        <li class="p-topContact__channel">
          <span class="p-topContact__channelName">Chatwork</span>
          <span class="p-topContact__channelId">ID：5fet3udrzm6e</span>
        </li>
        <li class="p-topContact__channel">
          <a class="p-topContact__channelLink" href="https://line.me/R/ti/p/%40646uimvg" target="_blank" rel="noopener noreferrer">LINEで相談する</a>
          <span class="p-topContact__channelId">ID：@646uimvg</span>
        </li>
      </ul>

      <div class="p-topContact__form js-reveal" data-reveal-delay="200">
        <?php if ($cf7_form_id) : ?>
          <?php echo do_shortcode('[contact-form-7 id="' . $cf7_form_id . '" title="' . esc_attr($cf7_title) . '"]'); ?>
        <?php else : ?>
          <p class="p-topContact__note">お問い合わせは下記ボタンよりお願いいたします。</p>
          <div class="p-topContact__action">
            <a class="c-btn p-topContact__btn" href="mailto:ayaka@tsumugu-kunizaki.com">お問い合わせはこちら</a>
          </div>
        <?php endif; ?>
      </div>

      <ul class="p-topContact__sns js-reveal" data-reveal-delay="320">
        <li>
          <a class="p-topContact__snsLink" href="https://x.com/KUNI_webdesign" target="_blank" rel="noopener noreferrer" aria-label="X（旧 Twitter）">
            <span class="p-topContact__snsIcon p-topContact__snsIcon--x">
              <img src="<?php echo $img; ?>/icon-x.png" alt="" width="78" height="80" loading="lazy">
            </span>
          </a>
        </li>
        <li>
          <a class="p-topContact__snsLink" href="https://www.instagram.com/pon8doll/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <span class="p-topContact__snsIcon">
              <img src="<?php echo $img; ?>/icon-instagram.png" alt="" width="90" height="90" loading="lazy">
            </span>
          </a>
        </li>
      </ul>
    </div>
  </div>
  <figure class="p-topContact__plane js-draw" aria-hidden="true">
    <?php // clip-path で隠した状態から描くため lazy にしない（隠れていると読み込まれない） ?>
    <img class="p-topContact__planeThread" src="<?php echo $img; ?>/contact-plane.svg" alt="">
    <img class="p-topContact__planeBody" src="<?php echo $img; ?>/contact-heading-deco.svg" alt="">
  </figure>
</section>
