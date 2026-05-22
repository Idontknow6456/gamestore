<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GameStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@500;700&family=Barlow:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0a0f;
            --bg2: #111118;
            --bg3: #1a1a24;
            --accent: #00e5ff;
            --accent2: #ff3d6b;
            --text: #e0e0f0;
            --text-muted: #6b6b8a;
            --border: #2a2a3a;
            --card-bg: #13131e;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse at 20% 20%, rgba(0,229,255,0.04) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(255,61,107,0.04) 0%, transparent 50%);
        }

        /* ── CABECERA ── */
        .cabecera {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 16px 32px;
            background: var(--bg2);
            border-bottom: 1px solid var(--border);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .cabecera img {
            height: 36px;
            width: auto;
        }

        .cabecera input[type="text"] {
            flex: 1;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 8px 14px;
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .cabecera input[type="text"]:focus {
            border-color: var(--accent);
        }

        .cabecera select {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 8px 14px;
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            font-size: 14px;
            outline: none;
            cursor: pointer;
            transition: border-color 0.2s;
        }

        .cabecera select:focus {
            border-color: var(--accent);
        }

        /* Saldo */
        #spanSaldo {
            font-family: 'Rajdhani', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--accent);
            white-space: nowrap;
            padding: 6px 14px;
            border: 1px solid rgba(0,229,255,0.25);
            border-radius: 6px;
            background: rgba(0,229,255,0.05);
        }

        /* Boton configuracion */
        #botonConfig {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-muted);
            padding: 8px 18px;
            border-radius: 6px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            white-space: nowrap;
            transition: all 0.2s;
        }

        #botonConfig:hover {
            border-color: var(--accent2);
            color: var(--accent2);
        }

        /* ── GRID DE VIDEOJUEGOS ── */
        #divVideojuegos {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            padding: 32px;
        }

        /* ── CARD VIDEOJUEGO ── */
        .cardVideojuego {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            transition: border-color 0.2s, transform 0.2s;
        }

        .cardVideojuego:hover {
            border-color: rgba(0,229,255,0.3);
            transform: translateY(-3px);
        }

        .cardVideojuego img {
            width: 100%;
            height: 140px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        .cardVideojuego h3 {
            font-family: 'Rajdhani', sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            color: var(--text);
        }

        .cardVideojuego p {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        .cardVideojuego p:nth-of-type(1) { /* descripcion */
            color: var(--text);
            font-size: 13px;
        }

        /* Precio destacado */
        .cardVideojuego p:nth-of-type(2) {
            font-family: 'Rajdhani', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--accent);
            letter-spacing: 0.5px;
        }

        /* ── BOTON COMPRAR ── */
        .botonComprar {
            margin-top: auto;
            width: 100%;
            padding: 10px;
            background: transparent;
            border: 1px solid var(--accent);
            border-radius: 6px;
            color: var(--accent);
            font-family: 'Rajdhani', sans-serif;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
        }

        .botonComprar:hover {
            background: var(--accent);
            color: var(--bg);
            box-shadow: 0 4px 16px rgba(0,229,255,0.25);
            transform: translateY(-1px);
        }

        .botonComprar:active {
            transform: translateY(0);
        }

        /* ── VISTAS DE CONFIGURACION ── */
        .divConfig,
        .divCV {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            padding: 48px 16px;
        }

        .divConfig::before {
            content: "CONFIGURACIÓN";
            font-family: 'Rajdhani', sans-serif;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: 4px;
            color: var(--accent);
            margin-bottom: 16px;
            text-shadow: 0 0 30px rgba(0,229,255,0.3);
        }

        .divCV {
            max-width: 400px;
            margin: 0 auto;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 36px;
            margin-top: 48px;
        }

        .divCV label,
        .divConfig label {
            font-family: 'Rajdhani', sans-serif;
            font-size: 12px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-muted);
            width: 100%;
        }

        .divCV input,
        .divCV select,
        .divCV textarea {
            width: 100%;
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 10px 14px;
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
            resize: vertical;
        }

        .divCV input:focus,
        .divCV select:focus,
        .divCV textarea:focus {
            border-color: var(--accent);
        }

        #botonCV, #botonVDC {
            width: 280px;
            padding: 14px;
            border-radius: 8px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 16px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            transition: all 0.2s;
        }

        #botonCV {
            background: var(--accent);
            border: none;
            color: var(--bg);
        }

        #botonCV:hover {
            opacity: 0.85;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,229,255,0.25);
        }

        #botonVDC {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-muted);
        }

        #botonVDC:hover {
            border-color: var(--accent2);
            color: var(--accent2);
            transform: translateY(-2px);
        }

        #botonPV {
            width: 100%;
            background: var(--accent);
            border: none;
            color: var(--bg);
            padding: 12px;
            border-radius: 6px;
            font-family: 'Rajdhani', sans-serif;
            font-size: 15px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            cursor: pointer;
            margin-top: 8px;
            transition: opacity 0.2s, transform 0.2s;
        }

        #botonPV:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }

        /* ── DATOS USUARIO ── */
        .dato-valor {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 10px 14px;
            color: var(--text);
            font-size: 14px;
            width: 100%;
        }

        .dato-saldo {
            color: var(--accent);
            font-family: 'Rajdhani', sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            border-color: rgba(0,229,255,0.25);
            background: rgba(0,229,255,0.05);
        }
    </style>
</head>
<body>
</body>
<script src="usuario_normal.js"></script>
</html>