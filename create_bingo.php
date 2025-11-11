<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bingo_id'])) {
    $bingo_id = trim($_POST['bingo_id']);
    $bingo_name = trim($_POST['bingo_name'] ?? '');
    
    // Validar ID
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $bingo_id)) {
        die('ID inválido. Use apenas letras, números e underline.');
    }
    
    // Criar arquivo de dados do bingo
    $data_file = "bingo_data_{$bingo_id}.txt";
    if (!file_exists($data_file)) {
        file_put_contents($data_file, '');
    }
    
    // Criar arquivo de metadados
    $meta_file = "bingo_meta_{$bingo_id}.txt";
    $meta_data = [
        'id' => $bingo_id,
        'name' => $bingo_name ?: $bingo_id,
        'created_at' => date('Y-m-d H:i:s'),
        'numbers_count' => 0
    ];
    file_put_contents($meta_file, json_encode($meta_data));
    
    // Redirecionar para a administração
    header("Location: adm.php?bingo_id=" . urlencode($bingo_id));
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>