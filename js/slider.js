document.addEventListener('DOMContentLoaded', function () {
    const swiper = new Swiper('.swiper-container', {
        effect: "fade", // フェード効果を適用
        fadeEffect: {
            crossFade: true, // スムーズなフェード
        },
        slidesPerView: 1, // 1枚ずつ表示
        loop: true, // ループを有効化
        centeredSlides: true, // スライドを中央に配置
        spaceBetween: 20, // スライド間の余白を設定
        autoplay: {
            delay: 3000, // 3秒ごとにスライドを切り替え
            disableOnInteraction: false, // ユーザー操作後も自動再生を継続
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        pagination: {
            el: '.swiper-pagination', // ページネーションの要素
            clickable: true, // クリックでスライドを移動可能にする
        },
    });
});