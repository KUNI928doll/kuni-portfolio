<?php
// includes/needs.php — こんなときに（相手の困りごとを入口にする）
//
// 「できること」を並べても、相手は自分の状況と結びつけられない。
// 実際に「みんな同じような内容で、何ができる人なのか判断ができない」という
// 返信をもらったことがあるため、相手の状況の言葉から入る置き場所を作った。
//
// 3 つの困りごとは、これまで関わった 7 社のやりとりから抜き出したもの
// （~/docs/kadai-research-kata.md）。思いつきで増やさない。
// それぞれ、答えになるセクションへ送る。

$needs = [
  [
    'voice' => '修正のやりとりが、何往復も続いてしまう',
    'text'  => '着手する前にデザインと仕様を読み込んで、分からない点をまとめてご質問します。制作前と納品前のチェック表で、戻しの回数そのものを減らします。',
    'link'  => '#strength',
    'label' => 'できることを見る',
  ],
  [
    'voice' => 'バックアップも更新も脆弱性の対応も、そのつどの相談になっている',
    'text'  => 'まとめてお引き受けします。毎月なにをするかを決めて、やったことのご報告までお出しします。',
    'link'  => '#continuity',
    'label' => '公開したあとを見る',
  ],
  [
    'voice' => '社内のどなたかが、サイトの更新を自分でやってしまっている',
    'text'  => 'その作業ごと引き取ります。お知らせの入稿、ページの差し替え、公開・サーバーまわりまで。',
    'link'  => '#service',
    'label' => 'サービス内容を見る',
  ],
];
?>
<section class="p-topNeeds p-top__needs" id="needs">
  <div class="l-container">
    <h2 class="c-sectionTitle js-reveal js-reveal--stamp">
      <span class="c-sectionTitle__ja">こんなときに</span>
      <span class="c-sectionTitle__en">When</span>
      <span class="c-sectionTitle__curl" aria-hidden="true"></span>
    </h2>
    <p class="p-topNeeds__lead js-reveal js-reveal--up">ひとつでも当てはまったら、お役に立てるかもしれません。</p>
    <ul class="p-topNeeds__list">
      <?php foreach ($needs as $i => $n) : ?>
        <li class="p-topNeeds__item js-reveal" data-reveal-delay="<?php echo (int) $i * 120; ?>">
          <p class="p-topNeeds__voice">「<?php echo esc_html($n['voice']); ?>」</p>
          <p class="p-topNeeds__text"><?php echo esc_html($n['text']); ?></p>
          <a class="p-topNeeds__link" href="<?php echo esc_attr($n['link']); ?>"><?php echo esc_html($n['label']); ?></a>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>
