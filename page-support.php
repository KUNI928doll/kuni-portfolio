<?php
/**
 * ホームページのお困りごと（/support/）— 事業主の方向けのページ
 *
 * トップは制作会社様向けに作ってあるため、事業主の方が来ても
 * 「コーディング」「ディレクター」という言葉が並んで自分向けだと思えない。
 * エンド向けの営業文（form-pilot「営業文一覧12月15日（エンド）」）の着地先として、
 * 1 ページだけ分けて用意した（2026-12-24 本人と相談のうえ決定）。
 *
 * 入口は 1 つに絞る：「いま あるサイトの困っていることを引き取る」。
 * なんでもできますと並べない（セルクエAI 2026-12-24 の判断）。
 *
 * ★書かれている文章は、本人が書いたエンド向け営業文と、本人確認済みの実績だけが元。
 *   思いつきで困りごとやできることを足さない。
 *
 * 載せている実績は、社名・URL とも公開OK を確認済みの 2 件だけ
 * （~/docs/achievements/_公開OK一覧.md）。
 *   こっしー こども英会話様 … 制作はしていない。引き取って保守・事務（2026-12-24 本人確認）
 *   YOKOHAMA Concierge 様  … 制作から保守運用まで
 * wekaukau.com は実名OKだが「保守・セキュリティを探している相手にだけ使う」条件付きのため、
 * 誰でも見られるこのページには載せない。
 */
?>
<?php get_header(); ?>
<main class="p-support">

  <div class="l-lowerFv">
    <div class="l-container">
      <p class="l-lowerFv__en js-reveal">Support</p>
      <h1 class="l-lowerFv__title js-reveal js-reveal--up">ホームページのお困りごと</h1>
    </div>
  </div>

  <div class="l-container">
    <nav class="c-breadcrumb p-support__breadcrumb" aria-label="パンくず">
      <ol class="c-breadcrumb__list">
        <li class="c-breadcrumb__item">
          <a class="c-breadcrumb__link" href="<?php echo esc_url(home_url('/')); ?>">ホーム</a>
        </li>
        <li class="c-breadcrumb__item">
          <span class="c-breadcrumb__current">ホームページのお困りごと</span>
        </li>
      </ol>
    </nav>
  </div>

  <!-- Intro -->
  <section class="p-support__intro">
    <div class="l-container">
      <p class="p-support__catch js-reveal js-reveal--up">ホームページのこと、<br>まとめて引き取ります。</p>
      <p class="p-support__lead js-reveal" data-reveal-delay="120">直したいところが、そのままになっている。<br>作ってくれた人と連絡が取れない。<br>そろそろ新しくしたいけれど、何から始めればいいか分からない。<br>ホームページのことで止まっているなら、そこから引き取ります。</p>
      <?php get_template_part('includes/parts/cta', null, [
        'label' => ['気になっているところを', '相談する'],
        'note'  => '「この文字だけ直したい」のひとことだけでも大丈夫です',
      ]); ?>
    </div>
  </section>

  <!-- Trouble -->
  <?php
  // 上の 4 つは、本人が書いたエンド向け営業文（2026-12-15）の言葉がそのまま元。
  // 下の 2 つは 2026-12-24 に追加。リニューアル・新規も受けたいのに、
  // いま持っている人だけに向けたページに見えていたため。
  // 事業主の方から実際に聞いた言葉が増えたら、ここに足す。推測で足さない
  $support_troubles = [
    'この文字だけ直したいのに、どこを触ればいいか分からない',
    '写真が古いまま。新しいものに変えたい',
    'スマホで見ると崩れているのが、ずっと気になっている',
    '作ってくれた方と、連絡が取れなくなってしまった',
    '古いまま何年も経っている。そろそろ作り直したい',
    'まだホームページがない。でも何から始めればいいか分からない',
  ];
  ?>
  <section class="p-support__trouble" id="trouble">
    <div class="l-container">
      <h2 class="c-sectionTitle js-reveal js-reveal--stamp">
        <span class="c-sectionTitle__ja">こんなお困りごと</span>
        <span class="c-sectionTitle__en">Trouble</span>
        <span class="c-sectionTitle__curl" aria-hidden="true"></span>
      </h2>
      <ul class="p-support__troubleList">
        <?php foreach ($support_troubles as $i => $voice) : ?>
          <li class="p-support__troubleItem js-reveal" data-reveal-delay="<?php echo (int) $i * 100; ?>">
            <p class="p-support__troubleVoice">「<?php echo esc_html($voice); ?>」</p>
          </li>
        <?php endforeach; ?>
      </ul>
      <p class="p-support__troubleNote js-reveal">ひとつでも当てはまったら、お役に立てるかもしれません。</p>
    </div>
  </section>

  <!-- Menu -->
  <?php
  // 本人が書いたエンド向け営業文の「お受けしていること」をそのまま使う
  $support_menu = [
    '営業時間や料金、メニューの変更、写真の差し替え',
    'お知らせの追加、スマホで見にくいところの直し',
    '問い合わせや予約のフォームづくり',
    'LINE公式アカウントづくり（仲間のチームと一緒にお受けします）',
    'ホームページの更新やバックアップなどの保守',
  ];
  ?>
  <section class="p-support__menu" id="menu">
    <div class="l-container">
      <h2 class="c-sectionTitle js-reveal js-reveal--stamp">
        <span class="c-sectionTitle__ja">お受けできること</span>
        <span class="c-sectionTitle__en">Menu</span>
        <span class="c-sectionTitle__curl" aria-hidden="true"></span>
      </h2>
      <ul class="p-support__menuList">
        <?php foreach ($support_menu as $i => $item) : ?>
          <li class="p-support__menuItem js-reveal" data-reveal-delay="<?php echo (int) $i * 80; ?>"><?php echo esc_html($item); ?></li>
        <?php endforeach; ?>
      </ul>
      <p class="p-support__menuAdd js-reveal">ホームページを新しく作る、いまのサイトを作り直す、というご相談もお受けしています。</p>
      <p class="p-support__menuNote js-reveal">むずかしい言葉は使いません。「ここをこうしたい」とだけ教えてください。</p>
    </div>
  </section>

  <!-- Case -->
  <?php
  // 社名・URL とも公開OK を確認済みの 2 件だけ（~/docs/achievements/_公開OK一覧.md）
  $support_cases = [
    [
      'name' => 'こっしー こども英会話さま',
      'who'  => '横浜市南区・こども英会話教室',
      'text' => 'ほかの方が作られたホームページを引き取って、お知らせの更新、毎月変わるページの差し替え、公式LINEの配信までお任せいただいています。配信の署名は「こっしー英会話教室 事務のKUNIです」。外注ではなく、教室の中の人として続けています。',
      'url'  => 'https://cossy-english.com/',
    ],
    [
      'name' => 'YOKOHAMA Concierge さま',
      'who'  => '横浜・観光や予約の代行サービス',
      'text' => 'ホームページを作り、公開したあとの更新・保守も続けています。英語・中国語・韓国語にも対応しました。',
      'url'  => 'https://yokohama-concierge.jp/',
    ],
  ];
  ?>
  <section class="p-support__case" id="case">
    <div class="l-container">
      <h2 class="c-sectionTitle js-reveal js-reveal--stamp">
        <span class="c-sectionTitle__ja">お任せの例</span>
        <span class="c-sectionTitle__en">Case</span>
        <span class="c-sectionTitle__curl" aria-hidden="true"></span>
      </h2>
      <ul class="p-support__caseList">
        <?php foreach ($support_cases as $i => $case) : ?>
          <li class="p-support__caseItem js-reveal" data-reveal-delay="<?php echo (int) $i * 120; ?>">
            <h3 class="p-support__caseName"><?php echo esc_html($case['name']); ?></h3>
            <p class="p-support__caseWho"><?php echo esc_html($case['who']); ?></p>
            <p class="p-support__caseText"><?php echo esc_html($case['text']); ?></p>
            <a class="p-support__caseLink" href="<?php echo esc_url($case['url']); ?>" target="_blank" rel="noopener noreferrer">サイトを見る</a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- Maintenance -->
  <?php
  // トップの「保守で、毎月していること」（includes/continuity.php）と同じ中身を、
  // 事業主の方に分かる言葉にしたもの。中身を増やさない
  $support_maintenance = [
    [
      'title' => 'WordPress本体・プラグインの更新',
      'text'  => '今の状態を確認 → バックアップ → 更新 → 動作確認 → 元に戻せる状態の用意 → ご報告まで。',
    ],
    [
      'title' => '危ないところが見つかったときのご連絡',
      'text'  => 'お知らせをそのまま転送しても判断できないので、お預かりしているサイトが当てはまるかを調べてからお伝えします。',
    ],
    [
      'title' => '不具合が出たときの原因調査と復旧',
      'text'  => '表示の崩れ、エラー、サーバーまわりまで、どこで起きているかを切り分けてから直します。',
    ],
  ];
  ?>
  <section class="p-support__maintenance" id="maintenance">
    <div class="l-container">
      <h2 class="c-sectionTitle js-reveal js-reveal--stamp">
        <span class="c-sectionTitle__ja">毎月していること</span>
        <span class="c-sectionTitle__en">Monthly</span>
        <span class="c-sectionTitle__curl" aria-hidden="true"></span>
      </h2>
      <p class="p-support__maintenanceLead js-reveal">お預かりしたあと、毎月していることです。表には出ない作業なので、何をしているかを先にお伝えします。</p>
      <ul class="p-support__maintenanceList">
        <?php foreach ($support_maintenance as $i => $item) : ?>
          <li class="p-support__maintenanceItem js-reveal" data-reveal-delay="<?php echo (int) $i * 120; ?>">
            <h3 class="p-support__maintenanceTitle"><?php echo esc_html($item['title']); ?></h3>
            <p class="p-support__maintenanceText"><?php echo esc_html($item['text']); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

  <!-- Price -->
  <?php
  // 金額そのものは出さない（トップと同じ方針・2026-12-17 本人）。
  // ただし事業主の方は「いくらか分からないと問い合わせできない」ため、
  // 決まるまでの順番だけ先に見せる（2026-12-24 本人の指示で追加）
  $support_price_steps = [
    [
      'step' => '1',
      'title' => '気になっているところを教えていただく',
      'text'  => 'メッセージでも、LINEでも大丈夫です。「ここが気になっている」だけで構いません。',
    ],
    [
      'step' => '2',
      'title' => '内容を確認して、お見積もりをお出しする',
      'text'  => '実際にサイトを見てから、かかる時間と金額をお伝えします。見てからでないと正確なことが言えないので、必ずこの順番でお出しします。',
    ],
    [
      'step' => '3',
      'title' => '見てから、進めるかどうか決めていただく',
      'text'  => 'お見積もりを見てからお断りいただいて大丈夫です。費用はかかりません。',
    ],
  ];
  ?>
  <section class="p-support__price" id="price">
    <div class="l-container">
      <h2 class="c-sectionTitle js-reveal js-reveal--stamp">
        <span class="c-sectionTitle__ja">いくらかかるか</span>
        <span class="c-sectionTitle__en">Price</span>
        <span class="c-sectionTitle__curl" aria-hidden="true"></span>
      </h2>
      <ol class="p-support__priceSteps">
        <?php foreach ($support_price_steps as $i => $item) : ?>
          <li class="p-support__priceStep js-reveal" data-reveal-delay="<?php echo (int) $i * 120; ?>">
            <p class="p-support__priceNum" aria-hidden="true"><?php echo esc_html($item['step']); ?></p>
            <h3 class="p-support__priceTitle"><?php echo esc_html($item['title']); ?></h3>
            <p class="p-support__priceText"><?php echo esc_html($item['text']); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
      <div class="p-support__monthly js-reveal">
        <p class="p-support__monthlyTitle">毎月の枠を決めておく形もあります</p>
        <p class="p-support__monthlyText">毎月いくつか作業が出てくる場合は、そのつどお見積もりを出さずに、決めた枠のなかで優先して進める形にできます。ご相談のときにお話しします。</p>
      </div>
    </div>
  </section>

  <?php get_template_part('includes/contact'); ?>
</main>
<?php get_footer(); ?>
