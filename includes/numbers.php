<?php
// includes/numbers.php — 数字で見る実績と、お約束（FV の直下）
// 制作・修正の実績は、実績一覧「これまでの制作実績」の件数を自動で出す（実績を足すと増える）
// ほかの数字は手元の記録（ねこちゃんボードの案件・実績ファイル）から数えたもの。
// 「○月時点」は書かない（日付だけ古くなると、中身まで古く見えるため）。最終確認 2026-12-29
// 最大規模の 42 ページは、制作中の不動産会社様サイト（社名・URL は出さない約束）。本人確認 2026-12-14
// 保守中の 9 サイトの内訳（2026-12-29 本人確認）：制作会社経由 7（1社め 6 サイト・2社め 1 サイト）＋ 直請け 2。
// 社名は書かない。どのサイトかは ~/docs/achievements/brain-maintenance.md を見る
$numbers = [
  ['label' => '制作・修正の実績', 'num' => (string) tsumugu_works_history_count(), 'unit' => '件'],
  ['label' => 'WordPressの最大規模', 'num' => '42', 'unit' => 'ページ'],
  ['label' => '保守中のサイト', 'num' => '9', 'unit' => 'サイト'],   // 本人確認 2026-12-29
  ['label' => '進行中の案件', 'num' => '2', 'unit' => '件'],   // 本人確認 2026-12-15
];
$promises = [
  ['title' => '質問は、1回にまとめて', 'text' => '着手前にデザインと仕様を読み込み、分からない点をまとめてご質問します。'],
  ['title' => '進み具合は、こちらから', 'text' => '「今どこまで？」と聞かれる前に、Chatwork・Slackなどでご報告します。'],
  ['title' => '納品前に、チェック表で確認', 'text' => '表示崩れ・リンク・OGPまで確認してから、お渡しします。'],
];
?>
<section class="p-topNumbers p-top__numbers" aria-label="数字で見る実績とお約束">
  <div class="l-container">
    <ul class="p-topNumbers__list">
      <?php foreach ($numbers as $i => $n) : ?>
        <li class="p-topNumbers__item js-reveal" data-reveal-delay="<?php echo $i * 100; ?>">
          <span class="p-topNumbers__label"><?php echo esc_html($n['label']); ?></span>
          <span class="p-topNumbers__value"><span class="p-topNumbers__num js-countUp" data-count="<?php echo esc_attr($n['num']); ?>"><?php echo esc_html($n['num']); ?></span><span class="p-topNumbers__unit"><?php echo esc_html($n['unit']); ?></span></span>
          <?php if (!empty($n['note'])) : ?>
            <span class="p-topNumbers__note"><?php echo esc_html($n['note']); ?></span>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <ul class="p-topNumbers__promises">
      <?php foreach ($promises as $i => $p) : ?>
        <li class="p-topNumbers__promise js-reveal" data-reveal-delay="<?php echo $i * 120; ?>">
          <p class="p-topNumbers__promiseTitle"><?php echo esc_html($p['title']); ?></p>
          <p class="p-topNumbers__promiseText"><?php echo esc_html($p['text']); ?></p>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
