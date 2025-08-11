jQuery(document).ready(function ($) {
    var mediaUploader;

    // ボタンがクリックされたときの処理
    $('#admin_upload_slider_image').click(function (e) {
        e.preventDefault();

        // 既存のメディアアップローダーがあれば再利用
        if (mediaUploader) {
            mediaUploader.open();
            return;
        }

        // 新しいメディアアップローダーを作成
        mediaUploader = wp.media({
            title: '画像を選択',
            button: {
                text: '画像を選択'
            },
            multiple: false // 複数画像選択を無効化
        });

        // 画像が選択されたときの処理
        mediaUploader.on('select', function () {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#admin_slider_image').val(attachment.url); // URLを入力フィールドにセット
            $('#admin_slider_image_preview')
                .attr('src', attachment.url) // プレビュー画像のURLを更新
                .css('display', 'block'); // プレビュー画像を表示
        });

        // メディアアップローダーを開く
        mediaUploader.open();
    });
});
