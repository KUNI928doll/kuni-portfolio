<?php // includes/about.php — 自己紹介（About）セクション ?>
<?php $img = get_theme_file_uri('/assets/img'); ?>
<section class="p-topAbout p-top__about" id="about">
  <div class="l-container">
    <h2 class="c-sectionTitle p-topAbout__title js-reveal js-reveal--stamp">
      <span class="c-sectionTitle__ja">自己紹介</span>
      <span class="c-sectionTitle__en">About</span>
      <span class="c-sectionTitle__curl" aria-hidden="true"></span>
    </h2>
    <div class="p-topAbout__columns">
      <figure class="p-topAbout__photo js-reveal js-reveal--left">
        <picture>
          <source srcset="<?php echo $img; ?>/about-photo.webp" type="image/webp">
          <?php // 2026-12-24 alt="" だと読み上げソフトに飛ばされる。本人の写真なので名前を入れる ?>
          <img src="<?php echo $img; ?>/about-photo.png" alt="國崎 彩佳" width="634" height="774" loading="lazy">
        </picture>
        <span class="p-topAbout__flower js-parallax" data-parallax="0.16" aria-hidden="true">
          <img src="<?php echo $img; ?>/about-flower.svg" alt="">
        </span>
      </figure>
      <div class="p-topAbout__body js-reveal js-reveal--right">
        <span class="p-topAbout__tape" aria-hidden="true">
          <img src="<?php echo $img; ?>/about-tape.svg" alt="">
        </span>
        <p class="p-topAbout__career">Webコーダーとして、HTML / CSS / WordPress を中心に<br><strong>Webサイトのコーディングや修正、保守対応</strong>を行っています。<br>塾・教育現場で<strong>10年以上、秘書・庶務</strong>として勤務した後、<br><strong>オンライン秘書として制作現場に関わり、<br>進行管理やコミュニケーション面でのサポート経験を積んできました</strong>。<br>Web制作においてもその経験を活かし、<br>制作前・制作中・納品前にはチェック表を用いた確認を行い、<br><strong>認識のズレや抜け漏れを防ぐ品質管理を徹底</strong>しています。<br>プライベートでは二児の母として日々を過ごしながら、カメラや手芸を趣味に、つくること・記録することを楽しんでいます。<br>仕事でもプライベートでも、<strong>「相手にとって心地よい形」を考えることを大切にし、<br>つくるだけで終わらせない伴走型のWebコーダー</strong>として向き合っています。</p>
      </div>
    </div>
    <dl class="p-topAbout__info js-reveal">
      <div class="p-topAbout__infoItem">
        <dt class="p-topAbout__infoTerm">名前</dt>
        <dd class="p-topAbout__infoDesc">國崎 彩佳<span class="p-topAbout__infoNote">くにざき あやか／屋号：＜.Tsumugu＞</span></dd>
      </div>
      <div class="p-topAbout__infoItem">
        <dt class="p-topAbout__infoTerm">拠点</dt>
        <dd class="p-topAbout__infoDesc">神奈川県横浜市<span class="p-topAbout__infoNote">※オンラインで全国対応しています</span></dd>
      </div>
      <div class="p-topAbout__infoItem">
        <dt class="p-topAbout__infoTerm">稼働時間</dt>
        <dd class="p-topAbout__infoDesc">平日 9:00〜17:00<span class="p-topAbout__infoNote">※時間外も対応できる場合があります</span></dd>
      </div>
      <div class="p-topAbout__infoItem">
        <dt class="p-topAbout__infoTerm">連絡ツール</dt>
        <dd class="p-topAbout__infoDesc">Chatwork／Slack／Google Chat／Microsoft Teams／メール</dd>
      </div>
    </dl>
  </div>
</section>
