<?php
// Controller: process input, manage files and prepare variables for the view.

$bingo_id = $_GET['bingo_id'] ?? $_POST['bingo_id'] ?? '';
if (empty($bingo_id)) {
    // minimal response if no id provided
    http_response_code(400);
    echo "❌ ID do bingo não especificado. Acesse através do index.php";
    exit;
}

// meta and data files
$meta_file = __DIR__ . "/../bingo_meta_{$bingo_id}.txt";
$data_file = __DIR__ . "/../bingo_data_{$bingo_id}.txt";

// default bingo name
$bingo_name = $bingo_id;
if (file_exists($meta_file)) {
    $meta_data = json_decode(file_get_contents($meta_file), true);
    if (isset($meta_data['name'])) {
        $bingo_name = $meta_data['name'];
    }
}

// letter ranges
$letter_ranges = [
    'B' => ['min' => 1, 'max' => 15],
    'I' => ['min' => 16, 'max' => 30],
    'N' => ['min' => 31, 'max' => 45],
    'G' => ['min' => 46, 'max' => 60],
    'O' => ['min' => 61, 'max' => 75]
];

// state for the view
$selected_letter = '';
$last_number = '';
$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // RESET - process first
    if (isset($_POST['reset']) && $_POST['reset'] == '1') {
        if (file_put_contents($data_file, '') !== false) {
            $success_message = '🗑️ Todas as pedras foram removidas com sucesso!';
            $selected_letter = '';
            $last_number = '';
        } else {
            $error_message = '❌ Erro ao resetar as pedras. Verifique as permissões do arquivo.';
        }
    }
    // Add a new stone
    else if (isset($_POST['letter']) && isset($_POST['number']) && $_POST['number'] !== '') {
        $letter = strtoupper(trim($_POST['letter']));
        $number = intval(trim($_POST['number']));

        if (in_array($letter, ['B', 'I', 'N', 'G', 'O']) && is_numeric($number)) {
            $range = $letter_ranges[$letter];
            if ($number >= $range['min'] && $number <= $range['max']) {
                $already_used = false;
                if (file_exists($data_file)) {
                    $data = file_get_contents($data_file);
                    if (strpos($data, $letter . ':' . $number) !== false) {
                        $already_used = true;
                    }
                }
                if (!$already_used) {
                    $line = $letter . ':' . $number . "\n";
                    if (file_put_contents($data_file, $line, FILE_APPEND | LOCK_EX) !== false) {
                        $success_message = '✅ Pedra ' . $letter . ' - ' . $number . ' adicionada com sucesso!';
                        $selected_letter = $letter;
                        $last_number = $number;
                    } else {
                        $error_message = '❌ Erro ao salvar a pedra. Verifique as permissões do arquivo.';
                    }
                } else {
                    $error_message = '❌ Este número já foi cantado anteriormente!';
                }
            } else {
                $error_message = '❌ Número ' . $number . ' não pertence à letra ' . $letter . '! Faixa permitida: ' . $range['min'] . '-' . $range['max'];
            }
        }
    }
    // Select letter button
    else if (isset($_POST['select_letter'])) {
        $selected_letter = strtoupper(trim($_POST['select_letter']));
    }
}

// Read existing numbers
$all_numbers = [];
$used_numbers_by_letter = [
    'B' => [], 'I' => [], 'N' => [], 'G' => [], 'O' => []
];

if (file_exists($data_file)) {
    $data = trim(file_get_contents($data_file));
    if ($data !== '') {
        $lines = explode("\n", $data);
        foreach ($lines as $line) {
            if ($line === '') continue;
            $all_numbers[] = $line;
            $parts = explode(':', $line);
            if (count($parts) == 2) {
                $letter = $parts[0];
                $number = $parts[1];
                if (isset($used_numbers_by_letter[$letter])) {
                    $used_numbers_by_letter[$letter][] = $number;
                }
            }
        }
    }
}

// Export variables expected by the view
// $bingo_id, $bingo_name, $letter_ranges, $selected_letter, $last_number, $error_message, $success_message, $all_numbers, $used_numbers_by_letter