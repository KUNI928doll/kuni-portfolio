<?php // includes/service.php — サービス内容セクション（所有ファイル） ?>
<?php $img = get_theme_file_uri('/assets/img'); ?>
<?php
// 「こんなことも、お任せいただけます」
// 営業の返信で「みんな同じような内容で、何ができる人なのか判断ができない」と言われたため、
// 人柄や姿勢ではなく「頼める作業の名前」で並べる。
// 相手が今その案件を持っていなくても、必要になったときに思い出せる粒度にする。
// 並べたのは、公開OKの実績か、実際に対応した記録で裏が取れるものだけ。最終確認 2026-12-15
$service_more = [
  [
    'title' => 'WordPress',
    'items' => [
      'オリジナルテーマの制作（カスタム投稿・タクソノミー・管理画面の調整）',
      '既存テーマで作られたサイトの改修・ページ追加',
      'お問い合わせ・予約フォームのPHP自前実装',
      'プラグインの更新、WordPress本体のバージョンアップ対応',
    ],
  ],
  [
    'title' => '公開・サーバーまわり',
    'items' => [
      'サーバーへの公開作業（バックアップ・アップロード・公開後の表示確認）',
      'サーバー移設、ドメイン・SSLの設定',
      '表示崩れ・不具合の原因調査',
    ],
  ],
  [
    'title' => '進行まわり',
    'items' => [
      '着手前の確認事項の洗い出し（デザインを読んで質問リストにする）',
      '納品日から逆算したスケジュールの作成',
      'クライアント様・ディレクター様とのやり取りの代行',
      '見積もり・ご提案資料の作成',
      '他のコーダーさんの納品物チェック',
    ],
  ],
];
?>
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
    <?php // ベン図（PC は絶対配置）には触れないよう、その外側に独立して置く ?>
    <div class="p-topService__more">
      <h3 class="p-topService__moreTitle js-reveal js-reveal--up">こんなことも、お任せいただけます</h3>
      <div class="p-topService__moreGrid">
        <?php foreach ($service_more as $i => $group) : ?>
          <div class="p-topService__moreGroup js-reveal" data-reveal-delay="<?php echo (int) $i * 120; ?>">
            <h4 class="p-topService__moreGroupTitle"><?php echo esc_html($group['title']); ?></h4>
            <ul class="p-topService__moreList">
              <?php foreach ($group['items'] as $item) : ?>
                <li class="p-topService__moreItem"><?php echo esc_html($item); ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
    <?php /* 金額は出さない方針（2026-12-17 本人）。頼む前に知りたい
             「いくらかかるか分からない」の不安だけ、先に外しておく */ ?>
    <div class="p-topService__estimate js-reveal">
      <p class="p-topService__estimateTitle">お見積もりは無料です</p>
      <p class="p-topService__estimateText">ページ数・デザインの有無・ご希望の納期をお知らせいただければ、2営業日以内に概算をお出しします。<br>「このページだけ」「この作業だけ」という小さなご依頼も承っています。</p>
    </div>
    <?php get_template_part('includes/parts/cta', null, [
      'label' => ['この中にない作業も、', 'まずは相談する'],
      'note'  => '小さな修正からサイト1本まで、今週から着手できます',
    ]); ?>
  </div>
</section>
