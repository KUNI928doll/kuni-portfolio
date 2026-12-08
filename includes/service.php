<?php // includes/service.php — サービス内容セクション（所有ファイル） ?>
<?php $img = get_theme_file_uri('/assets/img'); ?>
<section class="p-topService p-top__service" id="service">
  <span class="p-topService__divider js-draw" aria-hidden="true"></span>
  <div class="l-container">
    <div class="p-topService__head">
      <h2 class="c-sectionTitle p-topService__title js-reveal js-reveal--stamp">
        <span class="c-sectionTitle__ja">サービス内容</span>
        <span class="c-sectionTitle__en">Service</span>
        <span class="c-sectionTitle__curl" aria-hidden="true"></span>
      </h2>
      <p class="p-topService__lead">制作会社様・企業様からの<br>コーディングのご依頼に対応しています。<br>ディレクション・デザイン・システム開発も、<br>パートナーと連携してまとめてお受けできます。</p>
    </div>
  </div>
  <div class="p-topService__venn">
    <span class="p-topService__circle p-topService__circle--left js-reveal js-reveal--scale" aria-hidden="true"></span>
    <span class="p-topService__circle p-topService__circle--right js-reveal js-reveal--scale" aria-hidden="true"></span>
    <figure class="p-topService__icon p-topService__icon--laptop">
      <img src="<?php echo $img; ?>/service-laptop.svg" alt="" loading="lazy">
    </figure>
    <div class="p-topService__col p-topService__col--left">
      <h3 class="p-topService__subheading js-draw">Web制作・コーディング</h3>
      <ul class="p-topService__list">
        <li class="p-topService__item js-reveal" data-reveal-delay="0">LP／Webサイトのコーディング<br><span class="p-topService__itemNote">（HTML / CSS / WordPress 対応）</span></li>
        <li class="p-topService__item js-reveal" data-reveal-delay="120">WordPressのオリジナルテーマ制作<br><span class="p-topService__itemNote">（カスタム投稿・お問い合わせフォームの実装など）</span></li>
        <li class="p-topService__item js-reveal" data-reveal-delay="240">レスポンシブ対応・JavaScript<br><span class="p-topService__itemNote">（スライダー、アコーディオン、UI調整など）</span></li>
        <li class="p-topService__item js-reveal" data-reveal-delay="360">既存サイトの修正・保守<br><span class="p-topService__itemNote">テキスト・画像差し替え、ページ追加、プラグイン更新など</span></li>
      </ul>
    </div>
    <figure class="p-topService__icon p-topService__icon--book">
      <img src="<?php echo $img; ?>/service-book.svg" alt="" loading="lazy">
    </figure>
    <figure class="p-topService__icon p-topService__icon--pen">
      <img src="<?php echo $img; ?>/service-pen.svg" alt="" loading="lazy">
    </figure>
    <div class="p-topService__col p-topService__col--right">
      <h3 class="p-topService__subheading p-topService__subheading--right js-draw">進行・ディレクションまで<span class="p-topService__subNote">（パートナー連携あり）</span></h3>
      <ul class="p-topService__list">
        <li class="p-topService__item js-reveal" data-reveal-delay="0">Slack／Chatworkでの進み具合のご報告・連絡対応</li>
        <li class="p-topService__item js-reveal" data-reveal-delay="120">着手前の確認事項の整理・スケジュール管理</li>
        <li class="p-topService__item js-reveal" data-reveal-delay="240">ディレクション<span class="p-topService__itemNote">（パートナーと連携）</span></li>
        <li class="p-topService__item js-reveal" data-reveal-delay="360">デザイン<span class="p-topService__itemNote">（パートナーと連携）</span></li>
        <li class="p-topService__item js-reveal" data-reveal-delay="480">システム開発<span class="p-topService__itemNote">（パートナーと連携）</span></li>
      </ul>
    </div>
    <span class="p-topService__cross" aria-hidden="true">
      <img src="<?php echo $img; ?>/service-cross.svg" alt="" loading="lazy">
    </span>
  </div>
  <div class="l-container">
    <?php get_template_part('includes/parts/cta', null, [
      'label' => ['この中にない作業も、', 'まずは相談する'],
      'note'  => '次の着手可能時期：いつでも対応可能',
    ]); ?>
  </div>
</section>
