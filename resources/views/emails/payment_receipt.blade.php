<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recibo de Pagamento — {{ $funcionario->nome }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
            color: #333333;
        }
        .wrapper {
            max-width: 620px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        .header {
            background-color: #047857;
            padding: 32px 40px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            color: #ffffff;
            font-size: 22px;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 6px 0 0;
            color: #a7f3d0;
            font-size: 14px;
        }
        .body {
            padding: 36px 40px;
        }
        .greeting {
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 16px;
            color: #1a1a2e;
        }
        .body p {
            font-size: 15px;
            line-height: 1.7;
            margin: 0 0 14px;
            color: #444444;
        }
        .info-box {
            background-color: #ecfdf5;
            border-left: 4px solid #047857;
            border-radius: 4px;
            padding: 16px 20px;
            margin: 24px 0;
        }
        .info-box p {
            margin: 4px 0;
            font-size: 14px;
            color: #333;
        }
        .info-box strong {
            color: #047857;
        }
        .attachment-note {
            background-color: #fff7ed;
            border-left: 4px solid #f97316;
            border-radius: 4px;
            padding: 14px 18px;
            margin: 24px 0;
            font-size: 14px;
            color: #7c4a00;
        }
        .footer {
            background-color: #f4f6f8;
            padding: 20px 40px;
            text-align: center;
            font-size: 12px;
            color: #888888;
            border-top: 1px solid #e2e8f0;
        }
        .footer p {
            margin: 4px 0;
        }
    </style>
</head>
<body>
    <div class="wrapper">

        <!-- Cabeçalho -->
        <div class="header">
            <h1>💰 Recibo de Pagamento</h1>
            <p>Documento emitido pelo Sistema de Gestão de Recursos Humanos</p>
        </div>

        <!-- Corpo -->
        <div class="body">

            <p class="greeting">Caro(a) {{ $funcionario->nome }},</p>

            <p>
                Segue em anexo o seu <strong>Recibo de Pagamento</strong>, emitido pelo
                Sistema de Gestão de Recursos Humanos
                @if(!empty($funcionario->empresa->nome))
                    da empresa <strong>{{ $funcionario->empresa->nome }}</strong>
                @endif.
            </p>

            <div class="info-box">
                <p><strong>Funcionário:</strong> {{ $funcionario->nome }}</p>
                @if(!empty($funcionario->cargo))
                <p><strong>Cargo:</strong> {{ $funcionario->cargo }}</p>
                @endif
                @if(!empty($funcionario->empresa->nome))
                <p><strong>Empresa:</strong> {{ $funcionario->empresa->nome }}</p>
                @endif
                @if(!empty($recibo->periodo) || !empty($recibo->mes) || !empty($recibo->ano))
                <p>
                    <strong>Período de referência:</strong>
                    {{ $recibo->periodo ?? (($recibo->mes ?? '') . '/' . ($recibo->ano ?? '')) }}
                </p>
                @endif
                @if(!empty($recibo->salario_liquido))
                <p><strong>Valor líquido:</strong> {{ number_format($recibo->salario_liquido, 2, ',', '.') }} €</p>
                @endif
            </div>

            <div class="attachment-note">
                📎 O seu Recibo de Pagamento encontra-se <strong>em anexo</strong> a este e-mail no formato PDF.
            </div>

            <p>
                Caso tenha alguma questão sobre os valores apresentados, por favor
                contacte o departamento de Recursos Humanos.
            </p>

            <p>Com os melhores cumprimentos,<br>
            <strong>Departamento de Recursos Humanos</strong>
            @if(!empty($funcionario->empresa->nome))
                <br>{{ $funcionario->empresa->nome }}
            @endif
            </p>

        </div>

        <!-- Rodapé -->
        <div class="footer">
            <p>Este e-mail foi gerado automaticamente pelo sistema. Por favor, não responda directamente a este e-mail.</p>
            <p>&copy; {{ date('Y') }}
                @if(!empty($funcionario->empresa->nome))
                    {{ $funcionario->empresa->nome }}.
                @endif
                Todos os direitos reservados.
            </p>
        </div>

    </div>
</body>
</html>