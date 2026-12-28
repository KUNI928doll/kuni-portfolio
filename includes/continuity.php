<?php // includes/continuity.php — 公開したあと（制作から、どこまで任されているか） ?>
<?php
// 「何ができるか」を並べるだけでは、どこまで任せられるかが伝わらない。
// 実際に任される範囲が広がった案件を、時系列でそのまま出す。
// 売上が立っているのは、新規よりも「すでに関わっている相手から仕事が広がる」経路のため、
// サイトでもその経路を見せる（2026-12-15）。
//
// 載せたのは、社名・URLとも公開OKを確認できている案件だけ（2026-11-19 本人「公開してよい」）。
// 改ざん復旧の案件は「感染した話を前面に出さない」決まりのため、ここには出さない。
// 保守の中身は、相手からは見えない作業（確認・判断・戻せる状態の用意）まで書く。
//
// 2026-12-24 事実の訂正。こっしー様のサイトは本人が制作したものではなく、別の方が作ったサイトを
// 引き取って保守・事務をしている。「2025年2月 ホームページを制作」「3週間でオリジナルテーマを一から制作」は
// 誤りだったので削除した（制作費の請求が1件もなく、制作ファイルもどこにも無い。最初の記録は
// 請求書No.5「事務業務（2026年1月分）」）。ここに制作の話を書き戻さない。最終確認 2026-12-24 本人

$continuity_steps = [
  [
    'when'  => '2026年1月〜',
    'title' => '保守とWebまわりの作業をお任せいただく',
    'text'  => 'ほかの方が作られたサイトです。プラグインの更新、WordPress本体のバージョンアップ、不具合が出たときの原因調査から、お知らせ・記事の入稿、毎月変わるページの差し替えまで。',
  ],
  [
    'when'  => '毎月',
    'title' => '公式LINEの月次配信',
    'text'  => '毎月最後の月曜に翌月分を配信。差し替えるのは3か所だけで済むようにしてあります。',
  ],
  [
    'when'  => 'いま',
    'title' => '教室の事務として',
    'text'  => 'そのほかの事務まで。配信の署名は「こっしー英会話教室 事務のKUNIです」。教室の中の人としてご連絡しています。',
  ],
];

// 保守で毎月していること（相手からは見えないが、実際にやっている作業）
$continuity_maintenance = [
  [
    'title' => 'WordPress本体・プラグインの更新',
    'text'  => '現行環境の確認 → バックアップ → 互換性の確認 → 更新 → 動作確認 → 元に戻せる状態の用意 → ご報告まで。',
  ],
  [
    'title' => '脆弱性の情報は、調べてからご連絡',
    'text'  => '報告をそのまま転送しても判断できないので、担当しているサイトが対象に当たるかを調べてからご連絡します。',
  ],
  [
    'title' => '不具合が出たときの原因調査と復旧',
    'text'  => '表示崩れ・エラー・サーバーまわりまで、どこで起きているかを切り分けてから直します。',
  ],
];
?>
<section class="p-topContinuity p-top__continuity" id="continuity">
  <div class="l-container">
    <h2 class="c-sectionTitle js-reveal js-reveal--stamp">
      <span class="c-sectionTitle__ja">公開したあと</span>
      <span class="c-sectionTitle__en">After</span>
      <span class="c-sectionTitle__curl" aria-hidden="true"></span>
    </h2>
    <p class="p-topContinuity__lead js-reveal js-reveal--up">ほかで作られたサイトでも、引き受けられます。<br>公開したあとの困りごとを、まとめてお任せいただいています。<br>いちばん長いおつきあいの1社で、いまどこまで引き受けているかを、そのまま載せます。</p>

    <div class="p-topContinuity__case js-reveal">
      <p class="p-topContinuity__caseName">こっしー こども英会話様<span class="p-topContinuity__caseNote">（横浜市南区・こども英会話教室）</span></p>
      <ol class="p-topContinuity__steps">
        <?php foreach ($continuity_steps as $i => $step) : ?>
          <li class="p-topContinuity__step js-reveal" data-reveal-delay="<?php echo (int) $i * 150; ?>">
            <p class="p-topContinuity__when"><?php echo esc_html($step['when']); ?></p>
            <h3 class="p-topContinuity__stepTitle"><?php echo esc_html($step['title']); ?></h3>
            <p class="p-topContinuity__stepText"><?php echo esc_html($step['text']); ?></p>
          </li>
        <?php endforeach; ?>
      </ol>
      <p class="p-topContinuity__caseEnd">ほかの方が作られたサイトです。いまは教室の事務として、毎月のご連絡までお任せいただいています。</p>
    </div>

    <div class="p-topContinuity__maintenance js-reveal">
      <h3 class="p-topContinuity__maintenanceTitle">保守で、毎月していること</h3>
      <p class="p-topContinuity__maintenanceLead">「何も起きていない状態」を保つための作業なので、表からは見えません。何をしているかを先にお伝えします。</p>
      <ul class="p-topContinuity__maintenanceList">
        <?php foreach ($continuity_maintenance as $i => $item) : ?>
          <li class="p-topContinuity__maintenanceItem js-reveal" data-reveal-delay="<?php echo (int) $i * 120; ?>">
            <p class="p-topContinuity__maintenanceItemTitle"><?php echo esc_html($item['title']); ?></p>
            <p class="p-topContinuity__maintenanceItemText"><?php echo esc_html($item['text']); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>

    <?php /* 金額は出さない方針（2026-12-17 本人）。
             「小さなことでもご相談ください」だけだと相手が動けないので、
             毎月の枠を決めておく形があることだけ先に伝える */ ?>
    <div class="p-topContinuity__monthly js-reveal">
      <p class="p-topContinuity__monthlyTitle">毎月の枠を決めておく形もあります</p>
      <p class="p-topContinuity__monthlyText">そのつどお見積もりを出さずに、決めた枠のなかで優先して進める形です。制作会社様向けと、事業会社様向けで中身が違うので、ご相談のときにお話しします。</p>
    </div>
  </div>
</section>
