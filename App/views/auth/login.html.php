<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Connexion - Location Auto</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0f1e 0%, #1a1a2e 50%, #16213e 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        /* FORMES FLOTTANTES EN ARRIÈRE-PLAN */
        .bg-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(135deg, #d4af37, #c5a028);
            opacity: 0.08;
            animation: float 20s infinite ease-in-out;
        }

        .shape:nth-child(1) {
            width: 400px;
            height: 400px;
            top: -100px;
            left: -100px;
            animation-delay: 0s;
        }

        .shape:nth-child(2) {
            width: 300px;
            height: 300px;
            bottom: -80px;
            right: -80px;
            animation-delay: -5s;
        }

        .shape:nth-child(3) {
            width: 200px;
            height: 200px;
            top: 50%;
            right: 10%;
            animation-delay: -10s;
        }

        .shape:nth-child(4) {
            width: 150px;
            height: 150px;
            bottom: 20%;
            left: 15%;
            animation-delay: -15s;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(30px, -30px) scale(1.1); }
            50% { transform: translate(-20px, 20px) scale(0.95); }
            75% { transform: translate(20px, 30px) scale(1.05); }
        }

        /* CONTENEUR DE LOGIN */
        .login-container {
            width: 100%;
            display: flex;
            justify-content: center;
            z-index: 1;
            padding: 20px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 440px;
            padding: 45px 40px;
            border-radius: 24px;
            box-shadow: 
                0 25px 60px rgba(0, 0, 0, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.1);
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* LOGO */
        .logo {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #d4af37 0%, #c5a028 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            border-radius: 24px;
            margin: auto;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.4);
            animation: pulse 2s infinite;
            position: relative;
            overflow: hidden;
        }

        .logo-icon::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                45deg,
                transparent 30%,
                rgba(255, 255, 255, 0.3) 50%,
                transparent 70%
            );
            animation: shine 3s infinite;
        }

        @keyframes shine {
            0% { transform: translateX(-100%) rotate(45deg); }
            100% { transform: translateX(100%) rotate(45deg); }
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }

        .logo h1 {
            font-size: 34px;
            color: white;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .logo span {
            color: #d4af37;
        }

        .logo p {
            color: rgba(255, 255, 255, 0.5);
            margin-top: 10px;
            font-size: 14px;
        }

        /* INPUTS */
        .input-group {
            margin-bottom: 22px;
            position: relative;
        }

        .input-group label {
            display: block;
            margin-bottom: 10px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            letter-spacing: 0.3px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .input-group input,
        .input-group select {
            width: 100%;
            padding: 16px 16px 16px 48px;
            border-radius: 12px;
            border: 2px solid rgba(255, 255, 255, 0.1);
            outline: none;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.05);
            color: white;
            transition: all 0.3s ease;
        }

        .input-group select {
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='rgba(255,255,255,0.5)' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3e%3cpolyline points='6 9 12 15 18 9'%3e%3c/polyline%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 18px;
        }

        .input-group select option {
            background: #1a1a2e;
            color: white;
            padding: 10px;
        }

        .input-group input::placeholder {
            color: rgba(255, 255, 255, 0.3);
        }

        .input-group input:focus,
        .input-group select:focus {
            border-color: #d4af37;
            background: rgba(212, 175, 55, 0.05);
            box-shadow: 0 0 0 4px rgba(212, 175, 55, 0.1);
        }

        .input-group input:focus + i,
        .input-group select:focus ~ i {
            color: #d4af37;
        }

        /* BOUTON DE CONNEXION */
        .btn-login {
            width: 100%;
            padding: 17px;
            background: linear-gradient(135deg, #d4af37 0%, #c5a028 100%);
            border: none;
            border-radius: 12px;
            font-weight: 700;
            font-size: 16px;
            color: white;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            letter-spacing: 0.5px;
            margin-top: 10px;
            box-shadow: 0 10px 30px rgba(212, 175, 55, 0.3);
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, 0.3),
                transparent
            );
            transition: left 0.5s ease;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.5);
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:active {
            transform: translateY(-1px);
        }

        /* FOOTER */
        .footer {
            text-align: center;
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.4);
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 480px) {
            .login-card {
                width: 100%;
                padding: 35px 25px;
            }

            .logo h1 {
                font-size: 28px;
            }
        }
    </style>

</head>

<body>

    <!-- FORMES D'ARRIÈRE-PLAN -->
    <div class="bg-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="login-container">

        <div class="login-card">

            <div class="logo">

                <div class="logo-icon">
                    
                </div>

                <h1>
                    Auto<span>Rent</span>
                </h1>

                <p>
                    Gestion de location de véhicules
                </p>

            </div>

            <form>

                <div class="input-group">

                    <label>
                        Identifiant
                    </label>

                    <div class="input-wrapper">
                        <input 
                            type="text" 
                            placeholder="Votre identifiant"
                        >
                        <i class="fas fa-user"></i>
                    </div>

                </div>

                <div class="input-group">

                    <label>
                        Mot de passe
                    </label>

                    <div class="input-wrapper">
                        <input 
                            type="password" 
                            placeholder="Votre mot de passe"
                        >
                        <i class="fas fa-lock"></i>
                    </div>

                </div>

                <div class="input-group">

                    <label>
                        Se connecter en tant que
                    </label>

                    <div class="input-wrapper">
                        <select>
                            <option value="">
                                Choisir un rôle
                            </option>
                            <option>
                                Administrateur
                            </option>
                            <option>
                                Agent
                            </option>
                            <option>
                                Client
                            </option>
                        </select>
                        <i class="fas fa-user-tag"></i>
                    </div>

                </div>

                <button class="btn-login">
                    Se connecter
                </button>

            </form>

            <div class="footer">
                © 2026 AutoRent
            </div>

        </div>

    </div>

</body>

</html>