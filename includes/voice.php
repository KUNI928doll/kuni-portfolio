<?php
// includes/voice.php — お客様の声（スライダー）
// 文は営業スライド（Canva）に載せている 6 件をそのまま写したもの。言い回しを整えない
$voices = [
  ['from' => 'Web制作会社 ご担当者様', 'text' => 'M様のLPは、見積もりの切り分けからスムーズにご対応いただき助かりました'],
  ['from' => 'Web制作会社 ご担当者様', 'text' => '保守運用について、大変わかりやすい資料をいただきありがとうございます！料金を確認しようかと思っていたところでしたので、助かりました'],
  ['from' => 'Web制作会社 ご担当者様', 'text' => 'お仕事への姿勢や考え方が素敵だなと感じ、同じ方向を見てお仕事ができる方だと感じております。一緒にお仕事させていただけましたら嬉しいです'],
  ['from' => 'Web制作会社 ご担当者様', 'text' => 'めちゃくちゃ早いご対応ありがとうございます'],
  ['from' => '事業会社 ご担当者様', 'text' => '忙しくててんやわんやしてましたが、やり取りもスムーズでとてもやりやすくて安心してお願いできました！本当に助かりました！！あやかさんにご協力いただけてとても心強いです'],
  ['from' => '事業会社 ご担当者様', 'text' => 'あやかさんコーディングもすごく綺麗で早いから、きっとうまくAI活用されてるんだろうなと思っていました。考え方や方向性に親和性を感じました'],
];
?>
<section class="p-topVoice p-top__voice" id="voice">
  <div class="l-container">
    <h2 class="c-sectionTitle js-reveal js-reveal--stamp">
      <span class="c-sectionTitle__ja">お客様の声</span>
      <span class="c-sectionTitle__en">Voice</span>
      <span class="c-sectionTitle__curl" aria-hidden="true"></span>
    </h2>
    <div class="p-topVoice__slider js-voiceSlider">
      <ul class="p-topVoice__track js-voiceTrack" tabindex="0" aria-label="お客様の声（横にスクロールできます）">
        <?php foreach ($voices as $i => $v) : ?>
          <li class="p-topVoice__card">
            <p class="p-topVoice__num">Voice <?php echo sprintf('%02d', $i + 1); ?></p>
            <p class="p-topVoice__text"><?php echo esc_html($v['text']); ?></p>
            <p class="p-topVoice__from"><?php echo esc_html($v['from']); ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="p-topVoice__nav">
        <button class="p-topVoice__arrow p-topVoice__arrow--prev js-voicePrev" type="button" aria-label="前の声へ"></button>
        <button class="p-topVoice__arrow p-topVoice__arrow--next js-voiceNext" type="button" aria-label="次の声へ"></button>
      </div>
    </div>
    <?php get_template_part('includes/parts/cta', null, [
      'label' => 'まずはメッセージで相談する',
      'note'  => '小さな修正からサイト1本まで、今週から着手できます',
    ]); ?>
  </div>
</section>
