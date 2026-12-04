<?php $img = get_theme_file_uri('/assets/img'); ?>
<section class="p-fv p-top__fv" id="fv">
  <div class="l-container">
    <div class="p-fv__inner">
      <div class="p-fv__body">
        <div class="p-fv__catchWrap">
          <h1 class="p-fv__catch">
            <span class="p-fv__catchLine"><span class="p-fv__catchInner"><span class="p-fv__dots js-fvDots">進行</span>まで任せられるから、</span></span>
            <span class="p-fv__catchLine p-fv__catchLine--indent"><span class="p-fv__catchInner">本来のお仕事に<span class="p-fv__dots js-fvDots">集中</span>できる。</span></span>
          </h1>
          <span class="p-fv__underline" aria-hidden="true"><img src="<?php echo $img; ?>/fv-underline.svg" alt="" loading="eager"></span>
          <span class="p-fv__pencil" aria-hidden="true"><img src="<?php echo $img; ?>/fv-pencil.svg" alt="" loading="eager"></span>
        </div>
        <p class="p-fv__lead js-afterTyping">確認・連絡・進み具合の共有まで、<br><span class="p-fv__mark">安心</span>してお任せいただけるWebコーダーです。</p>
        <div class="p-fv__actions js-afterTyping">
          <a class="c-btn p-fv__btn" href="#works">制作実績を見る</a>
          <a class="c-btn p-fv__btn p-fv__btn--primary" href="#contact">まずはメッセージで相談する</a>
        </div>
      </div>
      <figure class="p-fv__photo js-reveal js-reveal--soft">
        <span class="p-fv__frame" aria-hidden="true"><img src="<?php echo $img; ?>/fv-photo-frame.svg" alt="" loading="eager"></span>
        <picture class="p-fv__photoPicture">
          <source srcset="<?php echo $img; ?>/fv-photo.webp" type="image/webp">
          <img class="p-fv__photoImg" src="<?php echo $img; ?>/fv-photo.png" alt="ノートパソコンを持ってほほえむツムグ" width="673" height="817" loading="eager" fetchpriority="high">
        </picture>
        <span class="p-fv__leaf js-parallax" data-parallax="0.14" aria-hidden="true"><img src="<?php echo $img; ?>/fv-leaf.svg" alt="" loading="eager"></span>
      </figure>
    </div>
  </div>
</section>
