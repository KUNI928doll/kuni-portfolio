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

/**
 * 年末年始のお休みのお知らせ（2026-12-25 本人の指示で追加）
 *
 * 毎年 12月25日 〜 翌1月4日 のあいだだけ自動で出る。年を書いていないので、
 * 来年以降も何もしなくても出て、1月5日になれば勝手に消える。
 * 曜日もその年のものを計算するので、毎年の書き直しはいらない。
 *
 * すぐ上の「2営業日以内にご連絡いたします」が、休みのあいだは守れない。
 * だから約束のすぐ下に置いている。離れた場所へ動かすと、約束とお知らせがつながらない。
 *
 * 出し始めは当初 12月28日 にしていたが、休みに入る 12月29日 の前日では、
 * 12月25日〜27日に問い合わせた方に「2営業日以内」と見えたまま年末に入ってしまう。
 * そのため 12月25日 に前倒しした（2026-12-25 本人の指示）。
 *
 * 期間を変えるときは、下の4つの数字だけ直す。
 * このパーツはトップと /support/ の両方で読み込まれるので、直すのはここ1か所でよい。
 */
$holiday_notice_from = [12, 25]; // お知らせを出し始める日
$holiday_notice_to   = [1, 4];   // お知らせを出し終える日（この日までは出る）
$holiday_closed_from = [12, 29]; // 休みに入る日
$holiday_closed_to   = [1, 3];   // 休みの最終日

$now_m = (int) wp_date('n');
$now_d = (int) wp_date('j');
$show_holiday =
  ($now_m === $holiday_notice_from[0] && $now_d >= $holiday_notice_from[1]) ||
  ($now_m === $holiday_notice_to[0]   && $now_d <= $holiday_notice_to[1]);

$holiday_closed_label = '';
$holiday_open_label   = '';
if ($show_holiday) {
  // 12月に見ているなら「今年の年末 → 来年の年始」、1月に見ているなら「去年の年末 → 今年の年始」
  $y_end = ($now_m === 12) ? (int) wp_date('Y') : (int) wp_date('Y') - 1;
  $youbi = ['日', '月', '火', '水', '木', '金', '土'];
  $label = function ($month, $day, $year) use ($youbi) {
    $ts = mktime(0, 0, 0, $month, $day, $year);
    return sprintf('%d月%d日（%s）', (int) date('n', $ts), (int) date('j', $ts), $youbi[(int) date('w', $ts)]);
  };
  $holiday_closed_label = $label($holiday_closed_from[0], $holiday_closed_from[1], $y_end)
    . 'から' . $label($holiday_closed_to[0], $holiday_closed_to[1], $y_end + 1) . 'まで';
  // 休み明けは「最終日の翌日」。mktime が月またぎも計算してくれる
  $holiday_open_label = $label($holiday_closed_to[0], $holiday_closed_to[1] + 1, $y_end + 1);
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
      <?php if ($show_holiday) : ?>
        <div class="p-topContact__holiday js-reveal" data-reveal-delay="140">
          <p class="p-topContact__holidayTitle">年末年始のお休みについて</p>
          <p class="p-topContact__holidayText"><?php echo esc_html($holiday_closed_label); ?>は、お休みをいただきます。<br>この間にいただいたお問い合わせには、<?php echo esc_html($holiday_open_label); ?>から順にご返信いたします。</p>
        </div>
      <?php endif; ?>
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
        <?php // 2026-12-22 PNG（X は黒・Instagram は紫〜オレンジのグラデーション、78px と 90px）から
              // 単色のインライン SVG へ。色と大きさを 2 つでそろえ、本文色（currentColor）に合わせる。
              // 字形は Simple Icons（CC0）のもの ?>
        <li>
          <a class="p-topContact__snsLink" href="https://x.com/KUNI_webdesign" target="_blank" rel="noopener noreferrer" aria-label="X（旧 Twitter）">
            <span class="p-topContact__snsIcon p-topContact__snsIcon--x">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932L18.901 1.153zm-1.291 19.482h2.039L6.486 3.24H4.298L17.61 20.635z"/></svg>
            </span>
          </a>
        </li>
        <li>
          <a class="p-topContact__snsLink" href="https://www.instagram.com/pon8doll/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
            <span class="p-topContact__snsIcon">
              <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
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
