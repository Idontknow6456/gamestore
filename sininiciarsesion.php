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

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg);
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background-image: 
                radial-gradient(ellipse at 20% 20%, rgba(0,229,255,0.04) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 80%, rgba(255,61,107,0.04) 0%, transparent 50%);
        }

        /* PANTALLA INICIAL - BOTONES IS y CU */
        #divBotonesIS_CU {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
        }

        #divBotonesIS_CU::before {
            content: "GAMESTORE";
            font-family: 'Rajdhani', sans-serif;
            font-size: 48px;
            font-weight: 700;
            letter-spacing: 6px;
            color: var(--accent);
            margin-bottom: 32px;
            text-shadow: 0 0 30px rgba(0,229,255,0.3);
        }

        #botonIS, #botonCU {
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

        #botonIS {
            background: var(--accent);
            border: none;
            color: var(--bg);
        }

        #botonIS:hover {
            opacity: 0.85;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,229,255,0.25);
        }

        #botonCU {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--text-muted);
        }

        #botonCU:hover {
            border-color: var(--accent2);
            color: var(--accent2);
            transform: translateY(-2px);
        }

        /* FORMULARIOS IS y CU */
        #divBotonesIS_CU ~ div {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 360px;
            padding: 36px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        body > div:not(#divBotonesIS_CU) {
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 360px;
            padding: 36px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        label {
            font-family: 'Rajdhani', sans-serif;
            font-size: 12px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        input {
            background: var(--bg3);
            border: 1px solid var(--border);
            border-radius: 6px;
            padding: 10px 14px;
            color: var(--text);
            font-family: 'Barlow', sans-serif;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
            width: 100%;
        }

        input:focus {
            border-color: var(--accent);
        }

        #botonCU_A, #botonIS_A {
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

        #botonCU_A:hover, #botonIS_A:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
</body>
<script src="sininiciarsesion.js"></script>
</html>