<?php
/**
 * 相談ボタン（セクションの途中に置く出口）
 *
 * 使い方:
 *   get_template_part('includes/parts/cta', null, [
 *     // 配列で渡すと、そのかたまりの区切りでだけ折り返す（狭い画面で「相／談」のように割れない）
 *     'label' => ['この中にない作業も、', 'まずは相談する'],
 *     'note'  => '小さな修正からサイト1本まで、今週から着手できます',
 *   ]);
 *
 * 見た目は FV の相談ボタン（p-fv__btn--primary）と同じ塗り。
 * サイト内で「相談する」ボタンの見た目を 1 種類に揃えて迷わせない。
 */
$cta_label = isset($args['label']) ? $args['label'] : 'まずはメッセージで相談する';
$cta_chunks = array_values(array_filter(array_map('strval', (array) $cta_label), 'strlen'));
if (!$cta_chunks) { $cta_chunks = ['まずはメッセージで相談する']; }
$cta_note = isset($args['note']) ? (string) $args['note'] : '';

// span は改行を挟まず続けて出す（inline-block の間に隙間が入るため）
$cta_html = '';
foreach ($cta_chunks as $chunk) {
  $cta_html .= '<span class="p-cta__btnText">' . esc_html($chunk) . '</span>';
}
?>
<div class="p-cta js-reveal">
  <a class="c-btn p-cta__btn" href="#contact"><?php echo $cta_html; ?></a>
  <?php if ($cta_note !== '') : ?>
    <p class="p-cta__note"><?php echo esc_html($cta_note); ?></p>
  <?php endif; ?>
</div>
