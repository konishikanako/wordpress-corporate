<?php
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array('wp-block-library'),
        wp_get_theme()->get('Version')
    );
});

// カスタム投稿タイプを登録
function register_custom_post_types() {
    register_post_type('works', array(
        'label'         => '実績',
        'labels'        => array(
            'name'          => '実績',
            'singular_name' => '実績',
            'add_new_item'  => '新しい実績を追加',
            'edit_item'     => '実績を編集',
        ),
        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-portfolio',
        'supports'      => array('title', 'editor', 'thumbnail'),
        'rewrite'       => array('slug' => 'works'),
    ));

    register_post_type('staff', array(
        'label'         => 'スタッフ',
        'labels'        => array(
            'name'          => 'スタッフ',
            'singular_name' => 'スタッフ',
            'add_new_item'  => '新しいスタッフを追加',
            'edit_item'     => 'スタッフを編集',
        ),
        'public'        => true,
        'has_archive'   => true,
        'menu_icon'     => 'dashicons-groups',
        'supports'      => array('title', 'editor', 'thumbnail'),
        'rewrite'       => array('slug' => 'staff'),
    ));
}
add_action('init', 'register_custom_post_types');

// フッターにカスタムHTMLを追加
add_action('wp_footer', function() {
    echo '<div style="text-align:center; padding:20px; background:#333; color:#fff;">';
    echo '<p>© 小西　テスト</p>';
    echo '</div>';
});

// 投稿本文の前後にテキストを追加
add_filter('the_content', function($content) {
    $content = '<p style="color:#0066cc;">【本文開始】</p>' . $content;
    $content = $content . '<p style="color:#0066cc;">【本文終了】</p>';
    return $content;
});

// CF7送信前にログを出力
add_action('wpcf7_before_send_mail', function($contact_form) {
    $submission = WPCF7_Submission::get_instance();
    if($submission) {
        $data = $submission->get_posted_data();
        error_log('CF7送信データ: ' . print_r($data, true));
    }
});

// カスタムJSを読み込む
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_script(
        'my-custom-js',
        get_stylesheet_directory_uri() . '/js/custom.js',
        array('jquery'),
        '1.0.0',
        true
    );
});
