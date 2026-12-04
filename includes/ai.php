<?php
// includes/ai.php — AI の使い方（営業スライドの 3 段と同じ内容）
$ai_steps = [
  ['when' => '実装前', 'title' => 'デザインの確認ポイントを洗い出す', 'text' => 'AIでデザインを読み、余白・フォント・色の決まりやPC／SPの差を確認リストにします。分からない点は、まとめて1度でご質問します。', 'result' => '確認のやりとりが少なくなります'],
  ['when' => '実装中', 'title' => 'コーディングルールを守る', 'text' => '命名や設計のルールをAIで常に照らし合わせ、ページが増えても書き方をそろえます。独自のルールがある案件では、そちらを優先します。', 'result' => 'あとから誰が触っても直せるコードに'],
  ['when' => '納品前', 'title' => 'チェック表とAIで確認する', 'text' => 'リンク切れ・OGP・favicon・閉じタグ・不要なコメントなどを確認します。頼まれていない実装が入っていないかも見直します。', 'result' => '公開前の確認漏れを減らします'],
];
?>
<section class="p-topAi p-top__ai" id="ai">
  <div class="l-container">
    <h2 class="c-sectionTitle js-reveal js-reveal--stamp">
      <span class="c-sectionTitle__ja">AIの使い方</span>
      <span class="c-sectionTitle__en">AI</span>
      <span class="c-sectionTitle__curl" aria-hidden="true"></span>
    </h2>
    <p class="p-topAi__lead">AIで速く・漏れなく進めながら、<strong>最後は必ず自分の目で確認</strong>してお渡しします。</p>
    <ol class="p-topAi__list">
      <?php foreach ($ai_steps as $i => $step) : ?>
        <li class="p-topAi__item js-reveal" data-reveal-delay="<?php echo $i * 120; ?>">
          <p class="p-topAi__when"><?php echo esc_html($step['when']); ?></p>
          <h3 class="p-topAi__title"><?php echo esc_html($step['title']); ?></h3>
          <p class="p-topAi__text"><?php echo esc_html($step['text']); ?></p>
          <p class="p-topAi__result"><?php echo esc_html($step['result']); ?></p>
        </li>
      <?php endforeach; ?>
    </ol>
    <p class="p-topAi__tools">使っているツール：Claude Code／Cursor／Gemini／NotebookLM</p>
  </div>
</section>
