<?php
/**
 * Plugin Name: My Custom Plugin
 * Plugin URI: https://example.com
 * Description: オリジナルプラグインのサンプルです
 * Version: 1.0.0
 * Author: Konishi
 * Author URI: https://example.com
 * License: GPL2
 */

// 直接アクセスを禁止
if(!defined('ABSPATH')) {
    exit;
}

// プラグインが有効化されたときの処理
register_activation_hook(__FILE__, function() {
    error_log('My Custom Plugin が有効化されました');
});

// プラグインが無効化されたときの処理
register_deactivation_hook(__FILE__, function() {
    error_log('My Custom Plugin が無効化されました');
});

// サンプル機能：管理画面にお知らせを表示
add_action('admin_notices', function() {
    echo '<div class="notice notice-success"><p>My Custom Plugin が動作しています！</p></div>';
});

// 現在の年を出力するショートコード
add_shortcode('current_year', function() {
    return date('Y');
});

// 挨拶を出力するショートコード
add_shortcode('greeting', function($atts) {
    $atts = shortcode_atts(array(
        'name' => '名無し',
        'color' => 'black',
    ), $atts);

    return '<p style="color:' . esc_attr($atts['color']) . '">こんにちは、' . esc_html($atts['name']) . 'さん！</p>';
});

// ACFフィールド値をショートコードで出力
add_shortcode('acf_field', function($atts) {
    $atts = shortcode_atts(array(
        'field' => '',
        'post_id' => get_the_ID(),
    ), $atts);

    if(empty($atts['field'])) {
        return '';
    }

    $value = get_field($atts['field'], $atts['post_id']);

    if(empty($value)) {
        return '';
    }

    return esc_html($value);
});

// 管理画面に独自メニューを追加
add_action('admin_menu', function() {
    add_menu_page(
        'My Custom Plugin 設定',  // ページタイトル
        'カスタム設定',            // メニュー名
        'manage_options',          // 権限
        'my-custom-plugin',        // スラッグ
        function() {               // 表示する内容
            echo '<div class="wrap">';
            echo '<h1>My Custom Plugin 設定</h1>';
            echo '<p>ここにプラグインの設定画面が表示されます。</p>';
            echo '</div>';
        },
        'dashicons-admin-generic', // アイコン
        80                         // 表示順
    );
});
