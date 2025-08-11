document.addEventListener('DOMContentLoaded', function () {
    // すべての大カテゴリ要素を取得
    const largeCategories = document.querySelectorAll('.street-large');

    largeCategories.forEach(function (category) {
        // 大カテゴリがクリックされたとき
        category.addEventListener('click', function () {
            const categoryId = category.getAttribute('data-category');
            const smallCatContainer = document.getElementById('small-cat-' + categoryId);

            // すでに表示されている小カテゴリをすべて非表示にする
            document.querySelectorAll('.street-small-container').forEach(function (container) {
                container.style.display = 'none'; // すべて非表示にする
            });

            // クリックされたカテゴリの小カテゴリを表示
            if (smallCatContainer) {
                smallCatContainer.style.display = 'flex'; // 表示する
            }

            // すべての大カテゴリ要素の色を薄くする
            largeCategories.forEach(function (cat) {
                cat.style.opacity = '0.5'; // 色を薄くする
            });

            // 選択された大カテゴリ要素の色を元に戻す
            category.style.opacity = '1'; // 色を元に戻す
        });
    });

    // 初期表示設定
    const initialActiveCategory = document.querySelector('.street-large.initial-active');
    if (initialActiveCategory) {
        initialActiveCategory.click(); // 初期表示カテゴリをクリック
    }
});
