jQuery(document).ready(function($) {
    $('.thumbnail').on('click', function() {
        var imageUrl = $(this).data('url');
        $('.main-image img').attr('src', imageUrl);
    });
});

jQuery(document).ready(function($) {
    $('.gallery-thumbnail').on('click', function() {
        // アクティブクラスの切り替え
        $('.gallery-thumbnail').removeClass('active');
        $(this).addClass('active');

        // メイン画像の切り替え
        var newImage = $(this).data('image');
        var $mainImage = $('.gallery-main-image');
        
        // フェードアウト -> 画像切り替え -> フェードイン
        $mainImage.fadeOut(200, function() {
            $mainImage.attr('src', newImage).fadeIn(200);
        });
    });
});