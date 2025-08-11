<?php
// バス停タクソノミーを作成
function create_bus_stop_taxonomy() {
    register_taxonomy(
        'bus_stop', // タクソノミーの名前
        'post', // 投稿タイプ
        array(
            'hierarchical' => false, // 階層構造を使わない（タグのように使う）
            'label' => 'バス停',
            'query_var' => true,
            'rewrite' => array('slug' => 'bus-stop'),
            'show_ui' => true, // 管理画面に表示
            'show_admin_column' => true, // カラムに表示

        )
    );
}
add_action('init', 'create_bus_stop_taxonomy');

// バス停タームに緯度・経度を追加
function add_bus_stop_custom_fields($term) {
    // タームメタから緯度・経度を取得
    $lat = get_term_meta($term->term_id, 'latitude', true);
    $lng = get_term_meta($term->term_id, 'longitude', true);

    // 初期値（登録がない場合、京都駅をデフォルトにする）
    $default_lat = !empty($lat) ? $lat : 35.0116;
    $default_lng = !empty($lng) ? $lng : 135.7681;
    ?>
    <div>
        <label for="latitude">緯度:</label>
        <input type="text" id="latitude" name="latitude" value="<?php echo esc_attr($lat); ?>" >
        
        <label for="longitude">経度:</label>
        <input type="text" id="longitude" name="longitude" value="<?php echo esc_attr($lng); ?>" >
    </div>
    <div id="post_bus_stop_map" style="width: 100%; height: 400px;"></div>
    <p>※ 地図をクリックすると位置を変更できます。</p>
    <script>
        function initPostMap() {
            var map = new google.maps.Map(document.getElementById('post_bus_stop_map'), {
                center: { lat: <?php echo $default_lat; ?>, lng: <?php echo $default_lng; ?> },
                zoom: 14
            });

            var marker = new google.maps.Marker({
                position: { lat: <?php echo $default_lat; ?>, lng: <?php echo $default_lng; ?> },
                map: map,
                draggable: true
            });
			
            // 地図をクリックしたらマーカーを移動＆緯度・経度を更新
            map.addListener('click', function(event) {
                var clickedLat = event.latLng.lat();
                var clickedLng = event.latLng.lng();
                marker.setPosition(event.latLng);
                document.getElementById('latitude').value = clickedLat;
                document.getElementById('longitude').value = clickedLng;
            });

            // マーカーのドラッグ終了時に緯度・経度を更新
            marker.addListener('dragend', function(event) {
                document.getElementById('latitude').value = event.latLng.lat();
                document.getElementById('longitude').value = event.latLng.lng();
            });
        }
    </script>

    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyALo_-AB6wRU1Teic5ogullZu4k7GeFLos&callback=initPostMap"></script>
    <?php
}
add_action('bus_stop_edit_form_fields', 'add_bus_stop_custom_fields', 10, 2);

// バス停タームの緯度・経度を保存
function save_bus_stop_custom_fields($term_id) {
    if (isset($_POST['latitude'])) {
        update_term_meta($term_id, 'latitude', sanitize_text_field($_POST['latitude']));
    }
    if (isset($_POST['longitude'])) {
        update_term_meta($term_id, 'longitude', sanitize_text_field($_POST['longitude']));
    }
}
add_action('edited_bus_stop', 'save_bus_stop_custom_fields', 10, 2);

// 投稿編集画面にバス停選択用のメタボックスを追加
function add_bus_stop_selection_meta_box() {
    add_meta_box(
        'bus_stop_selection_meta_box',
        'バス停の選択',
        'display_bus_stop_meta_box',
        'post',
        'side',
        'high'
    );
}
add_action('add_meta_boxes', 'add_bus_stop_selection_meta_box');

// バス停選択のメタボックス内容
function display_bus_stop_meta_box($post) {
    // 投稿に関連付けられたバス停（タグ）を取得
    $selected_bus_stops = wp_get_post_terms($post->ID, 'bus_stop', array('fields' => 'ids'));
    
    // すべてのバス停（タグ）を五十音順で取得
    $bus_stops = get_terms(array(
        'taxonomy' => 'bus_stop',
        'hide_empty' => false,
        'orderby' => 'name', // 五十音順で並べる
        'order' => 'ASC', // 昇順
    ));

    // チェックボックス形式でバス停をリスト表示
    echo '<div style="display: flex; flex-wrap: wrap;">'; // 横並びにするためのスタイル追加
    foreach ($bus_stops as $bus_stop) {
        $checked = in_array($bus_stop->term_id, $selected_bus_stops) ? 'checked' : '';
        echo '<label style="margin-right: 15px; flex: 0 1 30%;">'; // 各チェックボックス間の余白とサイズ調整
        echo '<input type="checkbox" name="bus_stop_selected[]" value="' . $bus_stop->term_id . '" ' . $checked . '> ' . $bus_stop->name;
        echo '</label>';
    }
    echo '</div>';
}
// 投稿保存時に選択されたバス停を保存
function save_selected_bus_stops($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (isset($_POST['bus_stop_selected'])) {
        $bus_stop_ids = array_map('intval', $_POST['bus_stop_selected']);
        wp_set_post_terms($post_id, $bus_stop_ids, 'bus_stop');
    }
}
add_action('save_post', 'save_selected_bus_stops');
function display_all_bus_stops_map() {
    // すべてのバス停を取得
    $bus_stops = get_terms(array(
        'taxonomy'   => 'bus_stop',
        'hide_empty' => false,
    ));

    // バス停のデータを格納する配列
    $bus_stops_data = [];

    foreach ($bus_stops as $bus_stop) {
        // タームメタから緯度・経度を取得
        $latitude = get_term_meta($bus_stop->term_id, 'latitude', true);
        $longitude = get_term_meta($bus_stop->term_id, 'longitude', true);
        
        if ($latitude && $longitude) {
            // データを格納
            $bus_stops_data[] = [
                'name' => esc_html($bus_stop->name),
                'lat'  => floatval($latitude),
                'lng'  => floatval($longitude),
                'url'  => get_term_link($bus_stop), // バス停のリンクを追加
            ];
        }
    }

    // JSON形式でJavaScriptに渡す
    $bus_stops_json = json_encode($bus_stops_data);
    ob_start();
    ?>
    <div id="bus_stop_map"></div>
    <script>
        function initBusStopMap() {
            var map = new google.maps.Map(document.getElementById('bus_stop_map'), {
                center: { lat: 35.0116, lng: 135.7681 }, // 初期位置（例: 京都）
                zoom: 13.5
            });

            var busStops = <?php echo $bus_stops_json; ?>;

            busStops.forEach(function(stop) {
                var marker = new google.maps.Marker({
                    position: { lat: stop.lat, lng: stop.lng },
                    map: map,
                    title: stop.name
                });

                // カスタムインフォウィンドウの代わりに、マーカー上に表示
                var infowindow = new google.maps.InfoWindow({
                    content: stop.name,
                    disableAutoPan: true // 自動でパンしない
                });

                // マーカーにカーソルを合わせたときに名前を表示
                marker.addListener('mouseover', function() {
                    infowindow.open(map, marker); // 名前を表示
                });

                // マーカーからカーソルを外したときに名前を非表示
                marker.addListener('mouseout', function() {
                    infowindow.close(); // 非表示にする
                });

                // マーカーをクリックしたときに、そのバス停のページに飛ぶ
                marker.addListener('click', function() {
                    window.location.href = stop.url;
                });
            });
        }
    </script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyALo_-AB6wRU1Teic5ogullZu4k7GeFLos&callback=initBusStopMap"></script>
    <?php
    return ob_get_clean();
}
add_shortcode('bus_stop_map', 'display_all_bus_stops_map');