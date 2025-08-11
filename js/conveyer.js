document.addEventListener("DOMContentLoaded", function () {
    const container = document.querySelector(".latest-articles-container");
    const items = document.querySelectorAll(".latest-article-item");

    if (!container || items.length === 0) return;

    // クローンを作成して無限ループを実現
    items.forEach(item => {
        let clone = item.cloneNode(true);
        container.appendChild(clone);
    });

    let scrollSpeed = 1.5; // スクロール速度（px/frame）
    let scrollAmount = 0;

    function scroll() {
        scrollAmount += scrollSpeed;
        container.style.transform = `translateX(-${scrollAmount}px)`;

        let firstItemWidth = items[0].offsetWidth + 15; // 余白を考慮

        // 1つ分スクロールしたらリセット
        if (scrollAmount >= firstItemWidth) {
            container.appendChild(container.firstElementChild); // 先頭要素を最後に移動
            container.style.transition = "none";
            container.style.transform = `translateX(0)`;
            scrollAmount = 0;
        }

        requestAnimationFrame(scroll);
    }

    requestAnimationFrame(scroll);

    // マウスホバーでスクロールを停止
    container.addEventListener("mouseenter", function () {
        scrollSpeed = 0;
    });

    container.addEventListener("mouseleave", function () {
        scrollSpeed = 1.5;
    });
});