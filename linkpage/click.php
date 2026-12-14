<?php
$links = [
    'comic' => 'https://stvfu.com/comic',
    'instagram' => 'https://www.instagram.com/stvfu.fu/',
    'plurk' => 'https://www.plurk.com/stvfu',
    'live2d' => 'http://stvfu.com/page/live2D/live2D_project_list.html',
    'project2025' => 'http://stvfu.com/page/project/project_2025/index.php',
    'youtube' => 'https://www.youtube.com/@stvfu_fu',
    'threads' => 'https://www.threads.com/@stvfu.fu',
    'twitter' => 'https://x.com/FuStvfu',
    'facebook' => 'https://www.facebook.com/100057120894904',
    'myship' => 'https://myship.7-11.com.tw/general/detail/GM2408231963556',
    'cxc' => 'https://cxc.today/zh/@stvfu/work'
];

$link = $_GET['link'] ?? '';

if (array_key_exists($link, $links)) {
    $clicks_file = 'clicks.txt';
    $clicks = file_exists($clicks_file) ? file_get_contents($clicks_file) : '';
    $clicks_data = [];

    foreach (explode("\n", $clicks) as $line) {
        list($key, $value) = explode(':', $line);
        $clicks_data[$key] = (int)$value;
    }

    if (isset($clicks_data[$link])) {
        $clicks_data[$link]++;
    } else {
        $clicks_data[$link] = 1;
    }

    $new_clicks = '';
    foreach ($clicks_data as $key => $value) {
        $new_clicks .= "$key:$value\n";
    }

    file_put_contents($clicks_file, $new_clicks);

    header("Location: " . $links[$link]);
    exit;
} else {
    echo "Invalid link.";
}
?>
