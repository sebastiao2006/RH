<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Folha de Salário — {{ $empresa->nome }}</title>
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
            background-color: #1a56db;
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
            color: #c7d7f9;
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
            background-color: #f0f4ff;
            border-left: 4px solid #1a56db;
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
            color: #1a56db;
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
            <h1>📋 Folha de Salário</h1>
            <p>Documento emitido pelo Sistema de Gestão de Recursos Humanos</p>
        </div>

        <!-- Corpo -->
        <div class="body">

            <p class="greeting">Prezados,</p>

            <p>
                Segue em anexo a <strong>Folha de Salário</strong> referente à empresa
                <strong>{{ $empresa->nome }}</strong>, emitida pelo Sistema de Gestão de
                Recursos Humanos.
            </p>

            <div class="info-box">
                <p><strong>Empresa:</strong> {{ $empresa->nome }}</p>
                <p><strong>NIF:</strong> {{ $empresa->nif }}</p>
                @if(!empty($empresa->telefone))
                <p><strong>Telefone:</strong> {{ $empresa->telefone }}</p>
                @endif
                @if(!empty($folha->periodo) || !empty($folha->mes) || !empty($folha->ano))
                <p>
                    <strong>Período de referência:</strong>
                    {{ $folha->periodo ?? (($folha->mes ?? '') . '/' . ($folha->ano ?? '')) }}
                </p>
                @endif
            </div>

            <div class="attachment-note">
                📎 O documento da Folha de Salário encontra-se <strong>em anexo</strong> a este e-mail no formato PDF.
            </div>

            <p>
                Caso tenha alguma dúvida sobre os dados apresentados, por favor contacte
                o departamento de Recursos Humanos.
            </p>

            <p>Com os melhores cumprimentos,<br>
            <strong>Sistema de Gestão de Recursos Humanos</strong></p>

        </div>

        <!-- Rodapé -->
        <div class="footer">
            <p>Este e-mail foi gerado automaticamente pelo sistema. Por favor, não responda directamente a este e-mail.</p>
            <p>&copy; {{ date('Y') }} {{ $empresa->nome }}. Todos os direitos reservados.</p>
        </div>

    </div>
</body>
</html>