<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bingo - Pedras Cantadas</title>
    <style>
        /* Mantenha todo o CSS anterior do index.php */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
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
            color: #e74c3c;
            margin: 0;
            font-size: 2.5em;
        }

        .bingo-info {
            text-align: center;
            margin-bottom: 20px;
            color: #7f8c8d;
        }

        .bingo-grid {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 10px;
        }

        .letter-column {
            flex: 1;
            text-align: center;
            min-height: 500px;
        }

        .letter {
            font-size: 2.5em;
            font-weight: bold;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 8px;
        }

        .letter.B {
            background: #e74c3c;
            color: white;
        }

        .letter.I {
            background: #3498db;
            color: white;
        }

        .letter.N {
            background: #27ae60;
            color: white;
        }

        .letter.G {
            background: #f39c12;
            color: white;
        }

        .letter.O {
            background: #9b59b6;
            color: white;
        }

        .numbers-container {
            display: flex;
            gap: 5px;
            min-height: 400px;
            border: 3px solid #ddd;
            border-radius: 8px;
            padding: 8px;
            background: #f8f9fa;
        }

        .numbers-column {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .number {
            font-size: 1.4em;
            font-weight: bold;
            background: white;
            border-radius: 50%;
            height: 45px;
            width: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2px auto;
            border: 2px solid #ddd;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .number:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .number.B {
            border-color: #e74c3c;
            color: #e74c3c;
        }

        .number.I {
            border-color: #3498db;
            color: #3498db;
        }

        .number.N {
            border-color: #27ae60;
            color: #27ae60;
        }

        .number.G {
            border-color: #f39c12;
            color: #f39c12;
        }

        .number.O {
            border-color: #9b59b6;
            color: #9b59b6;
        }

        .last-number {
            text-align: center;
            font-size: 2.2em;
            color: #e74c3c;
            font-weight: bold;
            margin: 25px 0;
            padding: 15px;
            background: linear-gradient(135deg, #fff3cd, #ffeaa7);
            border-radius: 10px;
            border: 3px solid #f39c12;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .refresh-info {
            text-align: center;
            color: #666;
            font-size: 1em;
            margin-top: 25px;
            padding: 10px;
            background: #ecf0f1;
            border-radius: 5px;
        }

        .counter {
            font-size: 0.9em;
            color: #7f8c8d;
            margin-top: 8px;
            font-weight: bold;
        }

        .empty-message {
            color: #bdc3c7;
            font-style: italic;
            padding: 20px;
            text-align: center;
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
            <h1>🎯 PEDRAS CANTADAS</h1>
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
                echo "<div class='bingo-info'><strong>Bingo:</strong> " . htmlspecialchars($bingo_name) . "</div>";
            }
            ?>
        </div>

        <?php
        // Arquivo para armazenar as pedras cantadas
        $data_file = "bingo_data_{$bingo_id}.txt";

        // Inicializar arrays para cada letra
        $letters = ['B', 'I', 'N', 'G', 'O'];
        $numbers_by_letter = array_fill_keys($letters, []);
        $last_number = '';

        // Ler dados do arquivo se existir
        if (file_exists($data_file)) {
            $data = file_get_contents($data_file);
            $lines = explode("\n", trim($data));

            foreach ($lines as $line) {
                if (!empty($line)) {
                    $parts = explode(':', $line);
                    if (count($parts) == 2) {
                        $letter = trim($parts[0]);
                        $number = trim($parts[1]);

                        if (in_array($letter, $letters)) {
                            $numbers_by_letter[$letter][] = $number;
                        }

                        // Último número é o último da lista
                        $last_number = $letter . ' - ' . $number;
                    }
                }
            }
        }
        ?>

        <?php if ($last_number): ?>
            <div class="last-number">
                🎯 ÚLTIMA PEDRA: <?php echo htmlspecialchars($last_number); ?>
            </div>
        <?php endif; ?>

        <div class="bingo-grid">
            <?php foreach ($letters as $letter): ?>
                <div class="letter-column">
                    <div class="letter <?php echo $letter; ?>"><?php echo $letter; ?></div>
                    <div class="numbers-container">
                        <div class="numbers-column">
                            <?php
                            $numbers = $numbers_by_letter[$letter];
                            $half = ceil(count($numbers) / 2);
                            $first_column = array_slice($numbers, 0, $half);

                            if (count($first_column) > 0):
                                foreach ($first_column as $number): ?>
                                    <div class="number <?php echo $letter; ?>"><?php echo htmlspecialchars($number); ?></div>
                                <?php endforeach;
                            else: ?>
                                <div class="empty-message">-</div>
                            <?php endif; ?>
                        </div>
                        <div class="numbers-column">
                            <?php
                            $second_column = array_slice($numbers, $half);

                            if (count($second_column) > 0):
                                foreach ($second_column as $number): ?>
                                    <div class="number <?php echo $letter; ?>"><?php echo htmlspecialchars($number); ?></div>
                                <?php endforeach;
                            else: ?>
                                <div class="empty-message">-</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="counter">
                        <?php echo count($numbers_by_letter[$letter]); ?> números
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="refresh-info">
            ⏰ A página atualiza automaticamente a cada 5 segundos
        </div>

        <div class="back-link">
            <a href="index.php">← Voltar para a lista de bingos</a>
        </div>
    </div>

    <script>
        // Atualizar a página automaticamente a cada 5 segundos
        setTimeout(function () {
            location.reload();
        }, 5000);

        // Efeito de destaque para novos números
        document.addEventListener('DOMContentLoaded', function () {
            const numbers = document.querySelectorAll('.number');
            numbers.forEach(number => {
                // Adicionar efeito de pulso para números recentes
                setTimeout(() => {
                    number.style.animation = 'pulse 0.5s ease-in-out';
                }, 100);
            });
        });

        // Adicionar animação CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes pulse {
                0% { transform: scale(1); }
                50% { transform: scale(1.1); }
                100% { transform: scale(1); }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>

</html>