<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>¡Hablemos!</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Fredoka+One:wght@400&family=Space+Grotesk:wght@300;400;600&display=swap');
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Space Grotesk', sans-serif;
            background: #0f0f23;
            color: #fff;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        /* Fondo animado con formas geométricas */
        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 20% 80%, #ff006e 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, #8338ec 0%, transparent 50%),
                        radial-gradient(circle at 40% 40%, #3a86ff 0%, transparent 50%);
            opacity: 0.1;
            z-index: -1;
            animation: backgroundShift 15s ease-in-out infinite;
        }

        @keyframes backgroundShift {
            0%, 100% { transform: rotate(0deg) scale(1); }
            50% { transform: rotate(180deg) scale(1.2); }
        }

        .container {
            max-width: 550px;
            margin: 80px auto;
            padding: 20px;
            position: relative;
        }

        .form-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.1), rgba(255, 255, 255, 0.05));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            padding: 50px 40px;
            position: relative;
            overflow: hidden;
        }

        /* Decoración geométrica */
        .form-card::before {
            content: '';
            position: absolute;
            top: -50px;
            right: -50px;
            width: 100px;
            height: 100px;
            background: #ff006e;
            border-radius: 50%;
            opacity: 0.2;
            animation: float 6s ease-in-out infinite;
        }

        .form-card::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: -30px;
            width: 80px;
            height: 80px;
            background: #8338ec;
            clip-path: polygon(50% 0%, 0% 100%, 100% 100%);
            opacity: 0.3;
            animation: rotate 8s linear infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }

        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        h1 {
            font-family: 'Fredoka One', cursive;
            font-size: 3rem;
            background: linear-gradient(45deg, #ff006e, #8338ec, #3a86ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            text-align: center;
            margin-bottom: 15px;
            animation: textGlow 3s ease-in-out infinite alternate;
        }

        @keyframes textGlow {
            from { filter: drop-shadow(0 0 5px rgba(255, 0, 110, 0.5)); }
            to { filter: drop-shadow(0 0 20px rgba(131, 56, 236, 0.8)); }
        }

        .subtitle {
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 40px;
            font-size: 1.1rem;
            font-style: italic;
        }

        .form-group {
            margin-bottom: 30px;
            position: relative;
        }

        .floating-label {
            position: absolute;
            top: 50%;
            left: 20px;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.6);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
            font-weight: 300;
        }

        .form-input {
            width: 100%;
            padding: 20px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            color: #fff;
            font-size: 16px;
            font-family: inherit;
            transition: all 0.3s ease;
            position: relative;
        }

        .form-input:focus,
        .form-input:not(:placeholder-shown) {
            outline: none;
            border-color: #ff006e;
            background: rgba(255, 255, 255, 0.1);
            box-shadow: 0 0 30px rgba(255, 0, 110, 0.2);
        }

        .form-input:focus + .floating-label,
        .form-input:not(:placeholder-shown) + .floating-label {
            top: -10px;
            left: 15px;
            font-size: 12px;
            color: #ff006e;
            background: #0f0f23;
            padding: 0 8px;
            border-radius: 5px;
        }

        .textarea-group {
            position: relative;
        }

        .floating-label.textarea-label {
            top: 20px;
            transform: none;
        }

        textarea.form-input {
            min-height: 120px;
            resize: vertical;
            padding-top: 20px;
        }

        textarea.form-input:focus + .floating-label,
        textarea.form-input:not(:placeholder-shown) + .floating-label {
            top: -10px;
        }

        .submit-btn {
            width: 100%;
            padding: 18px;
            background: linear-gradient(45deg, #ff006e, #8338ec);
            border: none;
            border-radius: 15px;
            color: white;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
        }

        .submit-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(255, 0, 110, 0.4);
            background: linear-gradient(45deg, #8338ec, #3a86ff);
        }

        .submit-btn:hover::before {
            left: 100%;
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        /* Efecto de partículas */
        .particle {
            position: absolute;
            width: 4px;
            height: 4px;
            background: #ff006e;
            border-radius: 50%;
            animation: particle-float 4s infinite linear;
            opacity: 0.7;
        }

        .particle:nth-child(2) {
            background: #8338ec;
            animation-delay: 1s;
            animation-duration: 5s;
        }

        .particle:nth-child(3) {
            background: #3a86ff;
            animation-delay: 2s;
            animation-duration: 6s;
        }

        @keyframes particle-float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 0.7;
            }
            90% {
                opacity: 0.7;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }

        /* Responsive */
        @media (max-width: 600px) {
            .container {
                margin: 40px auto;
                padding: 15px;
            }
            
            .form-card {
                padding: 30px 25px;
            }
            
            h1 {
                font-size: 2.2rem;
            }
        }
    </style>
</head>
<body>
    <!-- Partículas flotantes -->
    <div class="particle" style="left: 10%; animation-delay: 0s;"></div>
    <div class="particle" style="left: 30%; animation-delay: 1s;"></div>
    <div class="particle" style="left: 60%; animation-delay: 2s;"></div>
    <div class="particle" style="left: 80%; animation-delay: 3s;"></div>

    <div class="container">
        <div class="form-card">
            <h1>¡Hablemos!</h1>
            <p class="subtitle">Cuéntanos qué tienes en mente...</p>
            
            <form action="#" method="POST">
                <div class="form-group">
                    <input type="text" class="form-input" id="nombre" name="nombre" placeholder=" " required>
                    <label class="floating-label" for="nombre">¿Cómo te llamas?</label>
                </div>

                <div class="form-group">
                    <input type="email" class="form-input" id="correo" name="correo" placeholder=" " required>
                    <label class="floating-label" for="correo">Tu email favorito</label>
                </div>

                <div class="form-group textarea-group">
                    <textarea class="form-input" id="mensaje" name="mensaje" placeholder=" " required></textarea>
                    <label class="floating-label textarea-label" for="mensaje">Comparte tu idea genial...</label>
                </div>

                <button type="submit" class="submit-btn">
                    🚀 Enviar al espacio
                </button>
            </form>
        </div>
    </div>
</body>
</html>