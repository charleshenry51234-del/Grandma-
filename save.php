<?php
// save.php – 100% working
if ($_POST['name'] && $_POST['message']) {
    $entry = [
        "name"    => htmlspecialchars(trim($_POST['name'])),
        "message" => htmlspecialchars(trim($_POST['message'])),
        "support" => htmlspecialchars(trim($_POST['support'] ?? '')),
        "date"    => date("d M Y – h:i A")
    ];

    $file = "messages.json";
    $data = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
    $data[] = $entry;
    file_put_contents($file, json_encode($data));

    // Go back to the page
    header("Location: index.php");
    exit;
}
?>