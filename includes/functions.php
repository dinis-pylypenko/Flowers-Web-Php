<?php
/**
 * Common helpers for the Lillepood project
 * Place this file at includes/functions.php
 */

function h($str) {
    return htmlspecialchars((string)$str, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function detect_delimiter($line) {
    $sc = substr_count($line, ';');
    $cc = substr_count($line, ',');
    if ($sc >= $cc && $sc > 0) return ';';
    return $cc > 0 ? ',' : ';';
}

/** Read data/flowers.csv into array: [name, price, desc, image] */
function read_flowers_csv() {
    $path = __DIR__ . '/../data/flowers.csv';
    if (!file_exists($path)) return [];

    $rows = [];
    $fh = fopen($path, 'r');
    if (!$fh) return $rows;

    // detect delimiter from first non-empty line
    $firstLine = '';
    while (($firstLine = fgets($fh)) !== false) {
        $firstLine = trim($firstLine, "\r\n");
        if ($firstLine !== '') break;
    }
    if ($firstLine === '') { fclose($fh); return $rows; }

    $delim = detect_delimiter($firstLine);
    rewind($fh);

    $raw = [];
    while (($data = fgetcsv($fh, 0, $delim)) !== false) {
        if (count($data) === 1 && trim((string)$data[0]) === '') continue;
        $raw[] = $data;
    }
    fclose($fh);
    if (!$raw) return $rows;

    // header?
    $header = array_map('trim', $raw[0]);
    $lower  = array_map('mb_strtolower', $header);
    $map = ['name'=>-1,'price'=>-1,'desc'=>-1,'image'=>-1];
    foreach ($lower as $i => $c) {
        if (in_array($c, ['nimi','name']))         $map['name']  = $i;
        if (in_array($c, ['hind','price']))        $map['price'] = $i;
        if (in_array($c, ['kirjeldus','desc']))    $map['desc']  = $i;
        if (in_array($c, ['pilt','image','img']))  $map['image'] = $i;
    }
    $hasHeader = max($map) >= 0;
    $start = $hasHeader ? 1 : 0;

    for ($r=$start; $r<count($raw); $r++) {
        $line = array_map(fn($v)=>trim((string)$v), $raw[$r]);

        if ($hasHeader) {
            $name  = $map['name']  >=0 ? ($line[$map['name']]  ?? '') : ($line[0] ?? '');
            $price = $map['price'] >=0 ? ($line[$map['price']] ?? '') : ($line[1] ?? '0');
            $desc  = $map['desc']  >=0 ? ($line[$map['desc']]  ?? '') : ($line[2] ?? '');
            $image = $map['image'] >=0 ? ($line[$map['image']] ?? '') : ($line[3] ?? '');
        } else {
            $name  = $line[0] ?? '';
            $price = $line[1] ?? '0';
            $desc  = $line[2] ?? '';
            $image = $line[3] ?? '';
        }

        $price = str_replace([' ', ','], ['', '.'], $price);
        $price = (float)$price;

        $rows[] = [
            'name'  => $name !== '' ? $name : '—',
            'price' => $price,
            'desc'  => $desc,
            'image' => $image,
        ];
    }
    return $rows;
}

/** Return relative paths of images in /pildid */
function product_images() {
    $dir = __DIR__ . '/../pildid';
    if (!is_dir($dir)) return [];
    $files = glob($dir . '/*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE);
    sort($files, SORT_NATURAL|SORT_FLAG_CASE);
    return array_map(fn($f)=>'pildid/' . basename($f), $files);
}

/* ===== File persistence helpers ===== */

function append_line($path, $line) {
    $dir = dirname($path);
    if (!is_dir($dir)) { @mkdir($dir, 0777, true); }
    $fh = fopen($path, 'ab');
    if ($fh) {
        if (flock($fh, LOCK_EX)) {
            fwrite($fh, $line . PHP_EOL);
            flock($fh, LOCK_UN);
        }
        fclose($fh);
    }
}

/** Save order into data/order.txt (JSON Lines) */
function save_order_to_file(array $order) {
    $path = __DIR__ . '/../data/order.txt'; // <- змінено з orders.txt
    $payload = json_encode($order, JSON_UNESCAPED_UNICODE);
    append_line($path, $payload);
}

/** Save contact into data/contacts.txt (JSON Lines) */
function save_contact_to_file(array $contact) {
    $path = __DIR__ . '/../data/contacts.txt';
    $payload = json_encode($contact, JSON_UNESCAPED_UNICODE);
    append_line($path, $payload);
}

/** Simple order id */
function generate_order_id(): string {
    return 'ORD-' . date('Ymd-His') . '-' . substr((string)mt_rand(100000, 999999), -6);
}

