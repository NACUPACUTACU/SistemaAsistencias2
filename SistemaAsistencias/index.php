<!DOCTYPE html>
<html>
<head>
    <title>Sistema de Asistencias - Login</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .login-title {
            text-align: center;
            margin-bottom: 30px;
            color: #333;
            font-size: 2em;
            background: linear-gradient(to right, #667eea, #764ba2);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .login-icon {
            text-align: center;
            margin-bottom: 20px;
            font-size: 3em;
            color: #667eea;
        }
        .form-group label {
            color: #555;
            font-size: 0.9em;
            margin-bottom: 8px;
        }
        .input-with-icon {
            position: relative;
        }
        .input-with-icon i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }
        .input-with-icon {
            width: 100%;
            box-sizing: border-box;
        }
        .input-with-icon input {
            width: 100%;
            padding-left: 35px;
            box-sizing: border-box;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-icon">
            <i class="fas fa-user-circle"></i>
        </div>
        <h2 class="login-title">Control de Asistencias</h2>
        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Usuario:</label>
                <div class="input-with-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" name="usuario" required placeholder="Ingrese su usuario">
                </div>
            </div>
            <div class="form-group">
                <label>Contraseña:</label>
                <div class="input-with-icon">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" required placeholder="Ingrese su contraseña">
                </div>
            </div>
            <button type="submit"><i class="fas fa-sign-in-alt"></i> Ingresar</button>
        </form>
    </div>
</body>
</html>
