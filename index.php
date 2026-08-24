<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promoção de Aniversário - Madeira e Cia</title>
    <style>
        /* CSS para layout personalizado e agradável */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .card {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h2 {
            text-align: center;
            color: #333333;
            margin-bottom: 20px;
        }
        label {
            font-weight: bold;
            color: #555555;
            display: block;
            margin-bottom: 8px;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #cccccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }
        button {
            width: 100%;
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #218838;
        }
        .resultado {
            margin-top: 20px;
            padding: 15px;
            border-radius: 5px;
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
            font-size: 15px;
            line-height: 1.5;
        }
    </style>
</head>
<body>

    <div class="card">
        <h2>Madeira e Cia Ltda.</h2>
        
        <!-- Formulário Web -->
        <form method="POST" action="">
            <label for="txtNome">Nome do cliente:</label>
            <input type="text" id="txtNome" name="txtNome" required placeholder="Digite seu nome">

            <label for="txtValorCompra">Valor da compra (R$):</label>
            <input type="number" id="txtValorCompra" name="txtValorCompra" step="0.01" min="0" required placeholder="Ex: 150.00">

            <label for="cmbPag">Forma de pagamento:</label>
            <select id="cmbPag" name="cmbPag" required>
                <option value="deposito">Depósito (10% de desconto)</option>
                <option value="boleto">Boleto (8% de desconto)</option>
                <option value="cartaoCredito">Cartão de Crédito (Sem desconto)</option>
            </select>

            <button type="submit">Calcular Desconto</button>
        </form>

        <?php
        // Processamento do PHP
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Coleta de dados com filtro básico de segurança
            $nome = htmlspecialchars($_POST["txtNome"]);
            $valorCompra = floatval($_POST["txtValorCompra"]);
            $formaPagamento = $_POST["cmbPag"];
            
            $desconto = 0;
            $valorFinal = $valorCompra; // Valor inicial antes do desconto

            // Lógica corrigida de cálculo de desconto
            if ($formaPagamento == "cartaoCredito") {
                $desconto = 0;
                $formaStr = "Cartão de Crédito";
            } elseif ($formaPagamento == "boleto") {
                $desconto = $valorCompra * 0.08; // CORRIGIDO: 8% para boleto
                $formaStr = "Boleto";
            } elseif ($formaPagamento == "deposito") {
                $desconto = $valorCompra * 0.10; // CORRIGIDO: 10% para depósito
                $formaStr = "Depósito";
            }

            // Calcula o valor final
            $valorFinal = $valorCompra - $desconto;

            // Formatação dos valores para duas casas decimais (padrão Brasil)
            $valorCompraFmt = number_format($valorCompra, 2, ',', '.');
            $descontoFmt    = number_format($desconto, 2, ',', '.');
            $valorFinalFmt  = number_format($valorFinal, 2, ',', '.');

            // Exibição da mensagem final
            echo "<div class='resultado'>";
            echo "<strong>Olá, $nome!</strong><br>";
            echo "Sua compra foi de R$ $valorCompraFmt via $formaStr.<br>";
            
            if ($desconto > 0) {
                echo "Seu desconto é de: <strong>R$ $descontoFmt</strong><br>";
            } else {
                echo "Não há desconto para esta forma de pagamento.<br>";
            }
            
            echo "<br><strong>Valor final a pagar: R$ $valorFinalFmt</strong>";
            echo "</div>";
        }
        ?>
    </div>

    <!-- 
    ========================================================================
    COMENTÁRIO REFLEXIVO: DESENVOLVIMENTO LÓGICO E CORREÇÃO DE BUGS
    ========================================================================
    O desenvolvimento deste projeto partiu da análise criteriosa do código 
    legado, onde identifiquei dois erros cruciais: a inversão das taxas 
    multiplicadoras (boleto estava com 0.1 e depósito com 0.08) e a ausência 
    da variável que representava o "Valor Final" (valor da compra menos o 
    desconto). 
    
    A correção lógica envolveu:
    1. Ajustar os multiplicadores nos blocos 'elseif' para refletir a regra de 
       negócio correta (boleto * 0.08 e depósito * 0.10).
    2. Criar a variável $valorFinal, garantindo que o usuário saiba o valor 
       exato que sairá do seu bolso.
    3. Aplicar a função 'number_format' do PHP em todas as variáveis monetárias 
       para garantir o rigor visual (duas casas decimais após a vírgula).
       
    Para o layout, optei por uma abordagem "Single Page" por simplicidade. 
    O formulário HTML e o script PHP residem no mesmo arquivo, comunicando-se 
    via método POST. O CSS incorporado utiliza Flexbox para centralizar 
    o conteúdo (card) na tela, proporcionando uma interface limpa, intuitiva 
    e moderna, facilitando a usabilidade do cliente durante o preenchimento.
    ========================================================================
    -->

</body>
</html>