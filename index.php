<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Bingo - Início</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .header {
            margin-bottom: 40px;
        }

        .header h1 {
            color: #e74c3c;
            margin: 0;
            font-size: 3em;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .header p {
            color: #7f8c8d;
            font-size: 1.2em;
            margin-top: 10px;
        }

        .bingo-options {
            display: flex;
            gap: 20px;
            margin-bottom: 40px;
        }

        .option-card {
            flex: 1;
            background: #f8f9fa;
            padding: 30px;
            border-radius: 10px;
            border: 3px solid #e9ecef;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .option-card:hover {
            transform: translateY(-5px);
            border-color: #3498db;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .option-card h3 {
            color: #2c3e50;
            margin-top: 0;
            font-size: 1.5em;
        }

        .option-card p {
            color: #7f8c8d;
            margin-bottom: 20px;
        }

        .btn {
            background: #3498db;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 25px;
            font-size: 1.1em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #2980b9;
            transform: scale(1.05);
        }

        .btn-success {
            background: #27ae60;
        }

        .btn-success:hover {
            background: #219a52;
        }

        .btn-warning {
            background: #f39c12;
        }

        .btn-warning:hover {
            background: #e67e22;
        }

        .form-group {
            margin-bottom: 25px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #2c3e50;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 1.1em;
            box-sizing: border-box;
        }

        .form-group input:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 10px rgba(52, 152, 219, 0.3);
        }

        .active-bingos {
            margin-top: 40px;
            padding: 25px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 2px solid #e9ecef;
        }

        .active-bingos h3 {
            color: #2c3e50;
            margin-top: 0;
        }

        .bingo-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 20px;
        }

        .bingo-item {
            background: white;
            padding: 20px;
            border-radius: 10px;
            border: 2px solid #e9ecef;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: all 0.3s ease;
        }

        .bingo-item:hover {
            border-color: #3498db;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .bingo-info {
            flex: 1;
            text-align: left;
        }

        .bingo-name {
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.2em;
            margin-bottom: 5px;
        }

        .bingo-id {
            color: #7f8c8d;
            font-size: 0.9em;
        }

        .bingo-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 8px 16px;
            border: none;
            border-radius: 20px;
            font-size: 0.9em;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .action-btn.view {
            background: #27ae60;
            color: white;
        }

        .action-btn.view:hover {
            background: #219a52;
        }

        .action-btn.admin {
            background: #e74c3c;
            color: white;
        }

        .action-btn.admin:hover {
            background: #c0392b;
        }

        .empty-message {
            color: #bdc3c7;
            font-style: italic;
            padding: 20px;
        }

        .instructions {
            background: #fff3cd;
            border: 2px solid #ffeaa7;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
            text-align: left;
        }

        .instructions h3 {
            color: #856404;
            margin-top: 0;
        }

        .instructions ol {
            margin-bottom: 0;
            padding-left: 20px;
        }

        .instructions li {
            margin-bottom: 10px;
        }

        .bingo-stats {
            margin-top: 10px;
            font-size: 0.9em;
            color: #7f8c8d;
        }

        .created-at {
            font-style: italic;
        }
    </style>
</head>

<body>

    <?php
    $bingos = [];
    $files = glob('bingo_data_*.txt');
    foreach ($files as $file) {
        if (preg_match('/bingo_data_(.+)\.txt$/', $file, $matches)) {
            $bingo_id = $matches[1];
            $bingos[] = $bingo_id;
        }
    }

    // Buscar também arquivos de metadados
    $meta_files = glob('bingo_meta_*.txt');
    foreach ($meta_files as $file) {
        if (preg_match('/bingo_meta_(.+)\.txt$/', $file, $matches)) {
            $bingo_id = $matches[1];
            if (!in_array($bingo_id, $bingos)) {
                $bingos[] = $bingo_id;
            }
        }
    }

    sort($bingos);
    ?>
    <div class="container">
        <div class="header">
            <h1>🎯 SISTEMA DE BINGO</h1>
            <p>Crie e gerencie múltiplos jogos de bingo simultaneamente</p>
        </div>

        <div class="bingo-options">
            <div class="option-card">
                <h3>🎲 Novo Bingo</h3>
                <p>Crie um novo jogo de bingo com um ID único</p>
                <button class="btn" onclick="showCreateForm()">Criar Novo Bingo</button>
            </div>

        </div>

        <!-- Formulário para criar novo bingo -->
        <div id="createForm" style="display: none;">
            <div class="instructions">
                <h3>📝 Como funciona:</h3>
                <ol>
                    <li>Digite um ID único para o seu bingo (ex: "aniversario", "empresa", "igreja")</li>
                    <li>O sistema criará arquivos específicos para este bingo</li>
                    <li>Você poderá acessar a tela de administração e visualização</li>
                    <li>Múltiplos bingos podem rodar ao mesmo tempo sem conflitos</li>
                </ol>
            </div>

            <form method="POST" action="create_bingo.php">
                <div class="form-group">
                    <label for="bingo_id">ID do Bingo (use letras, números e underline):</label>
                    <input type="text" id="bingo_id" name="bingo_id" pattern="[a-zA-Z0-9_]+"
                        title="Use apenas letras, números e underline"
                        placeholder="ex: aniversario_joao, empresa_2024, igreja" required>
                </div>
                <div class="form-group">
                    <label for="bingo_name">Nome Amigável (opcional):</label>
                    <input type="text" id="bingo_name" name="bingo_name"
                        placeholder="ex: Aniversário do João, Bingo da Empresa">
                </div>
                <button type="submit" class="btn">🎯 Criar Bingo</button>
                <button type="button" class="btn" onclick="hideForms()" style="background: #95a5a6;">Cancelar</button>
            </form>
        </div>



        <!-- Lista de bingos ativos -->
        <div class="active-bingos">
            <h3>🎯 Bingos Ativos (<?php echo count($bingos); ?>)</h3>
            <?php if (count($bingos) > 0): ?>
                <div class="bingo-list">
                    <?php foreach ($bingos as $bingo_id):
                        $display_name = $bingo_id;
                        $created_at = '';
                        $numbers_count = 0;

                        // Tentar carregar metadados
                        $meta_file = "bingo_meta_{$bingo_id}.txt";
                        if (file_exists($meta_file)) {
                            $meta_data = json_decode(file_get_contents($meta_file), true);
                            if (isset($meta_data['name']) && !empty($meta_data['name'])) {
                                $display_name = $meta_data['name'];
                            }
                            if (isset($meta_data['created_at'])) {
                                $created_at = $meta_data['created_at'];
                            }
                            if (isset($meta_data['numbers_count'])) {
                                $numbers_count = $meta_data['numbers_count'];
                            }
                        }

                        // Contar números realmente cantados
                        $data_file = "bingo_data_{$bingo_id}.txt";
                        if (file_exists($data_file)) {
                            $data = file_get_contents($data_file);
                            $lines = array_filter(explode("\n", trim($data)));
                            $numbers_count = count($lines);
                        }
                        ?>
                        <div class="bingo-item">
                            <div class="bingo-info">
                                <div class="bingo-name"><?php echo htmlspecialchars($display_name); ?></div>
                                <div class="bingo-id">ID: <?php echo htmlspecialchars($bingo_id); ?></div>
                                <div class="bingo-stats">
                                    <span class="numbers-count">🎯 <?php echo $numbers_count; ?> pedras cantadas</span>
                                    <?php if ($created_at): ?>
                                        <span class="created-at"> • Criado em: <?php echo htmlspecialchars($created_at); ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="bingo-actions">
                                <a href="view.php?bingo_id=<?php echo urlencode($bingo_id); ?>" class="action-btn view"
                                    target="_blank">
                                    👀 Visualizar
                                </a>
                                <a href="adm.php?bingo_id=<?php echo urlencode($bingo_id); ?>" class="action-btn admin"
                                    target="_blank">
                                    🛠️ Administrar
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-message">Nenhum bingo ativo no momento</div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showCreateForm() {
            document.getElementById('createForm').style.display = 'block';
            document.getElementById('manageForm').style.display = 'none';
        }

        function showManageForm() {
            document.getElementById('manageForm').style.display = 'block';
            document.getElementById('createForm').style.display = 'none';
        }

        function hideForms() {
            document.getElementById('createForm').style.display = 'none';
            document.getElementById('manageForm').style.display = 'none';
        }

        function goToAdmin() {
            const bingoId = document.getElementById('existing_bingo_id').value;
            if (bingoId) {
                window.location.href = 'adm.php?bingo_id=' + encodeURIComponent(bingoId);
            } else {
                alert('Por favor, selecione um bingo');
            }
        }

        function goToView() {
            const bingoId = document.getElementById('existing_bingo_id').value;
            if (bingoId) {
                window.location.href = 'view.php?bingo_id=' + encodeURIComponent(bingoId);
            } else {
                alert('Por favor, selecione um bingo');
            }
        }

        // Auto-focus no campo de ID quando mostrar o formulário
        function showCreateForm() {
            document.getElementById('createForm').style.display = 'block';
            document.getElementById('manageForm').style.display = 'none';
            setTimeout(() => {
                document.getElementById('bingo_id').focus();
            }, 100);
        }
    </script>
</body>

</html>