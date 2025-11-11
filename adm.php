<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Bingo</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f0f0;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #2c3e50;
            margin: 0;
        }

        .rules-info {
            background: #e8f4fd;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9em;
        }

        .rules-info h3 {
            margin-top: 0;
            color: #3498db;
        }

        .letter-ranges {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            text-align: center;
        }

        .letter-range {
            flex: 1;
            margin: 0 5px;
            padding: 10px;
            border-radius: 8px;
            font-weight: bold;
        }

        .range-B {
            background: #ffebee;
            color: #e74c3c;
            border: 2px solid #e74c3c;
        }

        .range-I {
            background: #e8f4fd;
            color: #3498db;
            border: 2px solid #3498db;
        }

        .range-N {
            background: #e8f8f0;
            color: #27ae60;
            border: 2px solid #27ae60;
        }

        .range-G {
            background: #fef9e7;
            color: #f39c12;
            border: 2px solid #f39c12;
        }

        .range-O {
            background: #f4ecf7;
            color: #9b59b6;
            border: 2px solid #9b59b6;
        }

        .letters-buttons {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .letter-btn {
            flex: 1;
            margin: 0 5px;
            padding: 20px 0;
            font-size: 1.8em;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .letter-btn:hover {
            transform: scale(1.05);
        }

        .letter-btn.B {
            background: #e74c3c;
            color: white;
        }

        .letter-btn.I {
            background: #3498db;
            color: white;
        }

        .letter-btn.N {
            background: #27ae60;
            color: white;
        }

        .letter-btn.G {
            background: #f39c12;
            color: white;
        }

        .letter-btn.O {
            background: #9b59b6;
            color: white;
        }

        .letter-btn.selected {
            transform: scale(1.1);
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.4);
        }

        .letter-btn:disabled {
            background: #bdc3c7 !important;
            cursor: not-allowed;
            transform: none;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #2c3e50;
        }

        input {
            width: 100%;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 20px;
            text-align: center;
            font-weight: bold;
        }

        .current-selection {
            text-align: center;
            font-size: 1.3em;
            margin: 20px 0;
            padding: 15px;
            background: #ecf0f1;
            border-radius: 5px;
            font-weight: bold;
        }

        .range-info {
            text-align: center;
            color: #7f8c8d;
            margin-bottom: 15px;
            font-size: 1.1em;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .add-btn {
            background: #27ae60;
            color: white;
            padding: 18px;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            flex: 2;
        }

        .add-btn:hover {
            background: #219a52;
        }

        .add-btn:disabled {
            background: #95a5a6;
            cursor: not-allowed;
        }

        .reset-btn {
            background: #e74c3c;
            color: white;
            padding: 18px;
            border: none;
            border-radius: 5px;
            font-size: 18px;
            cursor: pointer;
            flex: 1;
        }

        .reset-btn:hover {
            background: #c0392b;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 1.1em;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 1.1em;
        }

        .numbers-list {
            margin-top: 30px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 5px;
            max-height: 400px;
            overflow-y: auto;
        }

        .number-item {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 1.1em;
        }

        .number-item:last-child {
            border-bottom: none;
        }

        .last-added {
            background: #fff3cd;
            font-weight: bold;
            border-left: 4px solid #f39c12;
        }

        .used-numbers {
            margin-top: 10px;
            font-size: 0.9em;
            color: #7f8c8d;
        }

        .reset-form {
            margin-top: 10px;
        }

        .back-link {
            text-align: center;
            margin-top: 20px;
        }

        .back-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }

        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
         
            <?php
            $bingo_id = $_GET['bingo_id'] ?? '';
            if ($bingo_id) {
                $meta_file = "bingo_meta_{$bingo_id}.txt";
                $bingo_name = $bingo_id;
                if (file_exists($meta_file)) {
                    $meta_data = json_decode(file_get_contents($meta_file), true);
                    if (isset($meta_data['name'])) {
                        $bingo_name = $meta_data['name'];
                    }
                }
                echo "<div class='bingo-info'><strong> 🎯 CONTROLE DO BINGO :</strong> " . htmlspecialchars($bingo_name) . "</div>";
            }
            ?>
        </div>

        <div class="rules-info">
            <h3>📋 Regras do Bingo:</h3>
            <div class="letter-ranges">
                <div class="letter-range range-B">B: 1-15</div>
                <div class="letter-range range-I">I: 16-30</div>
                <div class="letter-range range-N">N: 31-45</div>
                <div class="letter-range range-G">G: 46-60</div>
                <div class="letter-range range-O">O: 61-75</div>
            </div>
        </div>

        <?php

        // Verificar se o bingo_id foi passado por GET ou POST
        $bingo_id = $_GET['bingo_id'] ?? $_POST['bingo_id'] ?? '';

        if (empty($bingo_id)) {
            die("❌ ID do bingo não especificado. Acesse através do index.php");
        }

        // Arquivo para armazenar as pedras cantadas - AGORA COM bingo_id
        $data_file = "bingo_data_{$bingo_id}.txt";

        // Definir faixas de números para cada letra
        $letter_ranges = [
            'B' => ['min' => 1, 'max' => 15],
            'I' => ['min' => 16, 'max' => 30],
            'N' => ['min' => 31, 'max' => 45],
            'G' => ['min' => 46, 'max' => 60],
            'O' => ['min' => 61, 'max' => 75]
        ];

        // Processar o formulário
        $selected_letter = '';
        $last_number = '';
        $error_message = '';
        $success_message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // RESET DO BINGO - deve ser verificado PRIMEIRO
            if (isset($_POST['reset']) && $_POST['reset'] == '1') {
                if (file_put_contents($data_file, '') !== false) {
                    $success_message = '🗑️ Todas as pedras foram removidas com sucesso!';
                    $selected_letter = '';
                    $last_number = '';
                } else {
                    $error_message = '❌ Erro ao resetar as pedras. Verifique as permissões do arquivo.';
                }
            }
            // Adicionar nova pedra - só processa se não for reset
            else if (isset($_POST['letter']) && isset($_POST['number']) && !empty($_POST['number'])) {
                $letter = strtoupper(trim($_POST['letter']));
                $number = intval(trim($_POST['number']));

                if (in_array($letter, ['B', 'I', 'N', 'G', 'O']) && is_numeric($number)) {
                    // Verificar se o número está na faixa correta
                    $range = $letter_ranges[$letter];
                    if ($number >= $range['min'] && $number <= $range['max']) {

                        // Verificar se o número já foi cantado
                        $already_used = false;
                        if (file_exists($data_file)) {
                            $data = file_get_contents($data_file);
                            if (strpos($data, $letter . ':' . $number) !== false) {
                                $already_used = true;
                            }
                        }

                        if (!$already_used) {
                            // Adicionar ao arquivo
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

            // Selecionar letra via botão - só processa se não for reset nem adição
            else if (isset($_POST['select_letter'])) {
                $selected_letter = strtoupper(trim($_POST['select_letter']));
            }
        }

        // Ler números já cantados
        $all_numbers = [];
        $used_numbers_by_letter = [
            'B' => [],
            'I' => [],
            'N' => [],
            'G' => [],
            'O' => []
        ];

        if (file_exists($data_file)) {
            $data = file_get_contents($data_file);
            $lines = explode("\n", trim($data));
            foreach ($lines as $line) {
                if (!empty($line)) {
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
        ?>

        <?php if ($success_message): ?>
            <div class="success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Formulário SEPARADO para reset -->
        <form method="POST" class="reset-form"
            onsubmit="return confirm('⚠️ TEM CERTEZA que deseja apagar TODAS as pedras cantadas? Esta ação não pode ser desfeita!');">
            <input type="hidden" name="reset" value="1">
            <button type="submit" class="reset-btn">
                🗑️ Resetar Todas as Pedras (<?php echo count($all_numbers); ?>)
            </button>
        </form>
        <h1></h1>

        <!-- Formulário para selecionar letra -->
        <form method="POST" id="letterForm">
            <div class="letters-buttons">
                <?php foreach ($letter_ranges as $letter => $range): ?>
                    <button type="submit" name="select_letter" value="<?php echo $letter; ?>"
                        class="letter-btn <?php echo $letter; ?> <?php echo $selected_letter == $letter ? 'selected' : ''; ?>"
                        title="<?php echo $letter . ': ' . $range['min'] . '-' . $range['max']; ?>">
                        <?php echo $letter; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </form>

        <?php if ($selected_letter): ?>
            <?php
            $range = $letter_ranges[$selected_letter];
            $used_count = count($used_numbers_by_letter[$selected_letter]);
            $total_in_range = $range['max'] - $range['min'] + 1;
            ?>
            <div class="current-selection">
                Letra selecionada: <span style="color: #e74c3c; font-size: 1.5em;"><?php echo $selected_letter; ?></span>
            </div>
            <div class="range-info">
                Faixa de números: <strong><?php echo $range['min'] . ' a ' . $range['max']; ?></strong>
                <span class="used-numbers">
                    (<?php echo $used_count . ' de ' . $total_in_range; ?> números usados)
                </span>
            </div>
        <?php endif; ?>

        <!-- Formulário para adicionar número -->
        <form method="POST" id="numberForm">
            <input type="hidden" name="letter" value="<?php echo htmlspecialchars($selected_letter); ?>">

            <div class="form-group">
                <label for="number">Digite o número para a letra
                    <?php echo $selected_letter ?: '[selecione uma letra]'; ?>:</label>
                <input type="number" name="number" id="number"
                    min="<?php echo $selected_letter ? $letter_ranges[$selected_letter]['min'] : 1; ?>"
                    max="<?php echo $selected_letter ? $letter_ranges[$selected_letter]['max'] : 75; ?>" required
                    placeholder="Ex: <?php echo $selected_letter ? $letter_ranges[$selected_letter]['min'] : '1'; ?>"
                    autofocus>
            </div>

            <div class="action-buttons">
                <button type="submit" class="add-btn" <?php echo !$selected_letter ? 'disabled' : ''; ?>>
                    ✅ Adicionar Pedra <?php echo $selected_letter ? $selected_letter : ''; ?>
                </button>
            </div>
        </form>



        <div class="numbers-list">
            <h3>📊 Pedras Cantadas (<?php echo count($all_numbers); ?>):</h3>
            <?php if (count($all_numbers) > 0): ?>
                <?php foreach (array_reverse($all_numbers) as $index => $pedra): ?>
                    <div class="number-item <?php echo $index == 0 && $last_number ? 'last-added' : ''; ?>">
                        <?php
                        $parts = explode(':', $pedra);
                        if (count($parts) == 2) {
                            $letter_color = [
                                'B' => '#e74c3c',
                                'I' => '#3498db',
                                'N' => '#27ae60',
                                'G' => '#f39c12',
                                'O' => '#9b59b6'
                            ];
                            $color = $letter_color[$parts[0]] ?? '#000';
                            echo '<span style="font-weight: bold; color: ' . $color . '; font-size: 1.2em;">' . $parts[0] . '</span> - ' . $parts[1];
                        } else {
                            echo htmlspecialchars($pedra);
                        }
                        ?>
                        <?php if ($index == 0 && $last_number): ?>
                            <span style="color: #27ae60; margin-left: 10px;">← Última</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div>Nenhuma pedra cantada ainda.</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="back-link">
        <a href="index.php">← Voltar para a lista de bingos</a>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const numberInput = document.getElementById('number');
            const numberForm = document.getElementById('numberForm');

            // Focar no campo de número automaticamente
            if (numberInput) {
                numberInput.focus();

                // Validar número quando perder o foco
                numberInput.addEventListener('blur', function () {
                    const selectedLetter = '<?php echo $selected_letter; ?>';
                    if (selectedLetter) {
                        const min = parseInt(this.min);
                        const max = parseInt(this.max);
                        const value = parseInt(this.value);

                        if (value < min || value > max) {
                            this.style.borderColor = '#e74c3c';
                            this.style.backgroundColor = '#ffebee';
                        } else {
                            this.style.borderColor = '#27ae60';
                            this.style.backgroundColor = '#fff';
                        }
                    }
                });
            }

            // Submeter formulário com Enter
            if (numberInput && numberForm) {
                numberInput.addEventListener('keypress', function (e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        numberForm.submit();
                    }
                });
            }

            // Submeter formulário de letra quando um botão for clicado
            const letterButtons = document.querySelectorAll('.letter-btn');
            letterButtons.forEach(button => {
                button.addEventListener('click', function () {
                    document.getElementById('letterForm').submit();
                });
            });
        });
    </script>
</body>

</html>