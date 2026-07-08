<?php

// CSS読み込み用の関数を作る
function my_enqueue_styles()
{

  // ress.css を先に読み込む
  wp_enqueue_style('ress', '//unpkg.com/ress/dist/ress.min.css', array(), false, 'all');

  // style.css を ress の後に読み込む
  wp_enqueue_style('style', get_stylesheet_uri(), array('ress'), false, 'all');
}
// WordPressのCSS/JS読み込みタイミングで my_enqueue_styles を実行する
add_action('wp_enqueue_scripts', 'my_enqueue_styles');

//アイキャッチを表示 
add_theme_support('post-thumbnails');

// ページネーションを表示する関数
function pagination($pages = '', $range = 2)
{
  $showitems = ($range * 2) + 1;

  // 現在のページ数
  global $paged;
  if (empty($paged)) {
    $paged = 1;
  }

  // 全ページ数
  if ($pages == '') {
    global $wp_query;
    $pages = $wp_query->max_num_pages;
    if (!$pages) {
      $pages = 1;
    }
  }

  // ページ数が2ページ以上の場合のみ、ページネーションを表示
  if (1 != $pages) {
    echo '<div class="pagination">';
    echo '<ul class="pagination__list">';

    // 1ページ目でなければ、「前のページ」リンクを表示
    if ($paged > 1) {
      echo '<li class="pagination__item pagination__item--prev"><a class="pagination__link" href="' . esc_url(get_pagenum_link($paged - 1)) . '">前のページ</a></li>';
    }

    // ページ番号を表示（現在のページはリンクにしない）
    for ($i = 1; $i <= $pages; $i++) {
      if (1 != $pages && (!($i >= $paged + $range + 1 || $i <= $paged - $range - 1) || $pages <= $showitems)) {
        if ($paged == $i) {
          echo '<li class="pagination__item is-active">' . $i . '</li>';
        } else {
          echo '<li class="pagination__item"><a class="pagination__link" href="' . esc_url(get_pagenum_link($i)) . '">' . $i . '</a></li>';
        }
      }
    }

    // 最終ページでなければ、「次のページ」リンクを表示
    if ($paged < $pages) {
      echo '<li class="pagination__item pagination__item--next"><a class="pagination__link" href="' . esc_url(get_pagenum_link($paged + 1)) . '">次のページ</a></li>';
    }

    echo '</ul>';
    echo '</div>';
  }
}
//ウィジェット機能追加
if (function_exists('register_sidebar')) {
  register_sidebar(array(
    'name' => 'サイドバー',
    'id' => 'sidebar',
    'description' => 'サイドバーウィジェット',
    'before_widget' => '<div>',
    'after_widget' => '</div>',
    'before_title' => '<h3 class="side-title">',
    'after_title' => '</h3>'
  ));
}
