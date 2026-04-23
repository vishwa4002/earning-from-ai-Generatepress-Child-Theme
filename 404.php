<?php get_header(); ?>
<main id="main" class="site-main">
<div class="ati-section"><div class="ati-wrap">
<div style="text-align:center;max-width:560px;margin:0 auto;padding:48px 0;">
  <div style="font-size:5rem;margin-bottom:20px;line-height:1;"></div>
  <h1 style="font-size:5rem;font-weight:900;color:var(--c-primary);line-height:1;margin-bottom:14px;">404</h1>
  <h2 style="font-size:1.5rem;font-weight:700;margin-bottom:12px;">Page Not Found</h2>
  <p style="color:var(--c-text-3);margin-bottom:24px;">Oops! The page you're looking for doesn't exist. Maybe it was removed, or you typed the wrong URL.</p>
  <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="ati-btn ati-btn-pri"> Go Home</a>
    <a href="<?php echo esc_url(home_url('/?s=')); ?>" class="ati-btn ati-btn-sec"> Search</a>
  </div>
  <div style="margin-top:36px;">
    <p style="font-weight:700;margin-bottom:14px;color:var(--c-text);">Popular Posts</p>
    <?php
    $q = new WP_Query(['posts_per_page'=>3,'orderby'=>'comment_count','no_found_rows'=>true]);
    while($q->have_posts()):$q->the_post();
    ?>
    <a href="<?php the_permalink(); ?>" style="display:block;padding:10px 14px;background:var(--c-bg-2);border-radius:var(--radius-md);margin-bottom:8px;color:var(--c-text-2);font-size:.875rem;font-weight:500;border:1px solid var(--c-border);">
      <?php the_title(); ?> →
    </a>
    <?php endwhile; wp_reset_postdata(); ?>
  </div>
</div>
</div></div>
</main>
<?php get_footer(); ?>
