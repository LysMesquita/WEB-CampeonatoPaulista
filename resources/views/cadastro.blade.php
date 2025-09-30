<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro</title>
  <style>
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }

    body {
      height: 100vh;
      background: linear-gradient(135deg, #0a3b0e, #168d20);
      font-family: Arial, sans-serif;
      color: #fff;
    }

    .header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 20px;
      background: linear-gradient(90deg, #03eb03ff, #7CFC00);
      position: sticky;
      top: 0;
      z-index: 999;
    }

    .header img {
      width: 50px;
      height: 50px;
    }

    .header h1 {
      font-size: 24px;
      color: #000;
    }

    .btn-nav {
      display: inline-block;
      margin: 20px;
      padding: 10px 25px;
      background: #0c4b11;
      color: #fff;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      transition: background 0.3s ease;
    }

    .btn-nav:hover {
      background: #0a3b0e;
    }

    .form-container {
      display: flex;
      justify-content: center;
      align-items: center;
      height: calc(100vh - 160px);
      padding: 20px;
    }

    form {
      background: linear-gradient(135deg, #1e1e2f, #2d2d4a);
      padding: 40px 30px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.4);
    }

    form h3 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 20px;
      text-transform: uppercase;
      color: #00ff88;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-size: 14px;
      font-weight: bold;
    }

    input {
      width: 100%;
      padding: 10px 12px;
      margin-bottom: 20px;
      border-radius: 5px;
      border: none;
      font-size: 16px;
      outline: none;
      background: #fff;
      color: #000;
    }

    button {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 5px;
      background: linear-gradient(90deg, #00ff88, #00c26e);
      color: #000;
      font-weight: bold;
      font-size: 16px;
      cursor: pointer;
      transition: 0.3s ease;
    }

    button:hover {
      opacity: 0.8;
    }

    @media (max-width: 500px) {
      .header h1 {
        font-size: 18px;
      }

      form {
        padding: 30px 20px;
      }
    }
  </style>
</head>
<body>
  <div class="header">
    <img src="./img/bola.png" alt="Logo bola">
    <h1>Campeonato Paulista</h1>
  </div>

  <a class="btn-nav" href="/">Página Inicial</a>

  <div class="form-container">
    <form>
      <h3>Cadastre-se para novidades</h3>

      <label for="name">Nome</label>
      <input type="text" id="name" placeholder="Digite seu nome" required>

      <label for="email">E-mail</label>
      <input type="email" id="email" placeholder="exemplo@email.com" required>

      <label for="telefone">Telefone</label>
      <input type="tel" id="telefone" placeholder="(xx) xxxxx-xxxx" required>

      <button type="submit">Cadastrar</button>
    </form>
  </div>
</body>
</html>
