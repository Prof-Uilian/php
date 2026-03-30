<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Verificador de Idade - Aula PHP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light"> <div class="container mt-5"> <div class="row justify-content-center"> <div class="col-md-5"> <div class="card shadow"> <div class="card-header bg-primary text-white text-center">
                    <h3>Quem é você?</h3> </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label">Seu Nome:</label>
                            <input type="text" name="nome" class="form-control" placeholder="Ex: João" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ano de Nascimento:</label>
                            <input type="number" name="ano" class="form-control" min="1900" max="<?= date('Y') ?>" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Verificar</button>
                    </form>

                    <?php
                    // Verifica se a página foi acessada via envio de formulário (POST)
                    if ($_SERVER["REQUEST_METHOD"] == "POST") {
                        
                        // htmlspecialchars evita que o usuário insira códigos maliciosos (XSS)
                        $nome = htmlspecialchars($_POST['nome']);
                        
                        // intval garante que o valor recebido seja tratado como um número inteiro
                        $anoNascimento = intval($_POST['ano']);
                        
                        // date('Y') captura o ano atual do servidor com 4 dígitos
                        $anoAtual = date('Y');
                        
                        // Cálculo simples da idade
                        $idade = $anoAtual - $anoNascimento;

                        // Estrutura condicional para definir a categoria e a cor do alerta
                        if ($idade < 12) {
                            $classe = "Criança";
                            $alertColor = "info"; // Azul claro no Bootstrap
                        } elseif ($idade < 18) {
                            $classe = "Adolescente";
                            $alertColor = "warning"; // Amarelo no Bootstrap
                        } elseif ($idade < 60) {
                            $classe = "Adulto";
                            $alertColor = "success"; // Verde no Bootstrap
                        } else {
                            $classe = "Idoso";
                            $alertColor = "secondary"; // Cinza no Bootstrap
                        }

                        // Exibe uma linha separadora
                        echo "<hr>";
                        
                        // Exibe o alerta do Bootstrap usando a cor definida na lógica acima
                        echo "<div class='alert alert-$alertColor text-center'>";
                        echo "Olá, <strong>$nome</strong>! Você tem <strong>$idade anos</strong>.<br>";
                        echo "Classificação: <strong>$classe</strong>";
                        echo "</div>";
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>