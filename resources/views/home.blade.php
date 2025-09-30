<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Campeonato Paulista</title>
  <style>
    * {
      padding: 0;
      margin: 0;
      box-sizing: border-box;
    }
    body {
      background: linear-gradient(45deg, #168d20ff, #0a3b0eff);
      font-family: Arial, sans-serif;
      color: #fff;
    }
    .header {
      display: flex;
      position: sticky;
      top: 0;
      left: 0;
      justify-content: space-between;
      align-items: center;
      padding: 10px 16px;
      height: 100px;
      background-image: url("./img/bola.png"), linear-gradient(90deg, rgba(124, 252, 0, 0.5), rgba(3, 235, 3, 0.5));
      background-size: auto;
      background-repeat: repeat-x;
    }
    .header img {
      width: 50px;
      height: 50px;
    }
    .header h1 {
      color: #fff;
    }
    .btn-nav {
      display: flex;
      align-items: center;
      width: fit-content;
      background: linear-gradient(45deg, #0c4b11ff, #0a3b0eff);
      border-radius: 5px;
      color: #fff;
      text-decoration: none;
      padding: 10px 20px;
      margin: 10px;
    }
    .btn-nav:hover {
      opacity: 0.8;
    }
    .list-club-container {
      padding: 10px;
      border-radius: 10px;
    }
    .list-club-container h3 {
      text-align: center;
      padding: 10px;
      color: #fff;
    }
    .tabela-paulistao {
      width: 100%;
      border-collapse: collapse;
      margin: 10px 0;
      background: rgba(255, 255, 255, 0.9);
      color: #000;
    }
    .tabela-paulistao th,
    .tabela-paulistao td {
      border: 1px solid #000;
      padding: 8px;
      text-align: center;
      font-size: 0.9rem;
    }
    .tabela-paulistao thead {
      background: #0a3b0e;
      color: #fff;
    }
    .tabela-paulistao tbody tr:nth-child(even) {
      background: rgba(200, 200, 200, 0.3);
    }
    .tabela-paulistao tbody tr:hover {
      background: rgba(0, 0, 0, 0.1);
    }
  </style>
</head>
<body>
  <div class="header">
    <img src="./img/bola.png" alt="bola">
    <h1>Campeonato Paulista</h1>
  </div>
  <a class="btn-nav" href="/cadastro">Cadastre-se</a>

  <div class="list-club-container">
    <h3>Paulistão 2025 – Classificação por Grupos</h3>
    <table class="tabela-paulistao">
      <thead>
        <tr>
          <th>Grupo</th>
          <th>Pos</th>
          <th>Time</th>
          <th>P</th>
          <th>J</th>
          <th>V</th>
          <th>E</th>
          <th>D</th>
          <th>GP</th>
          <th>GC</th>
          <th>SG</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>A</td><td>1</td><td>Corinthians</td><td>27</td><td>12</td><td>8</td><td>3</td><td>1</td><td>20</td><td>13</td><td>7</td></tr>
        <tr><td>A</td><td>2</td><td>Mirassol</td><td>16</td><td>12</td><td>5</td><td>1</td><td>6</td><td>21</td><td>21</td><td>0</td></tr>
        <tr><td>A</td><td>3</td><td>Botafogo‑SP</td><td>11</td><td>12</td><td>2</td><td>5</td><td>5</td><td>8</td><td>13</td><td>-5</td></tr>
        <tr><td>A</td><td>4</td><td>Inter de Limeira</td><td>7</td><td>12</td><td>0</td><td>7</td><td>5</td><td>9</td><td>19</td><td>-10</td></tr>

        <tr><td>B</td><td>1</td><td>Santos</td><td>18</td><td>12</td><td>5</td><td>3</td><td>4</td><td>20</td><td>14</td><td>6</td></tr>
        <tr><td>B</td><td>2</td><td>Red Bull Bragantino</td><td>17</td><td>12</td><td>5</td><td>2</td><td>5</td><td>14</td><td>13</td><td>1</td></tr>
        <tr><td>B</td><td>3</td><td>Guarani</td><td>13</td><td>12</td><td>3</td><td>4</td><td>5</td><td>14</td><td>14</td><td>0</td></tr>
        <tr><td>B</td><td>4</td><td>Portuguesa</td><td>13</td><td>12</td><td>2</td><td>7</td><td>3</td><td>15</td><td>16</td><td>-1</td></tr>

        <tr><td>C</td><td>1</td><td>São Paulo</td><td>19</td><td>12</td><td>5</td><td>4</td><td>3</td><td>15</td><td>12</td><td>3</td></tr>
        <tr><td>C</td><td>2</td><td>Novorizontino</td><td>18</td><td>12</td><td>4</td><td>6</td><td>2</td><td>11</td><td>10</td><td>1</td></tr>
        <tr><td>C</td><td>3</td><td>Noroeste</td><td>8</td><td>12</td><td>1</td><td>5</td><td>6</td><td>11</td><td>18</td><td>-7</td></tr>
        <tr><td>C</td><td>4</td><td>Água Santa</td><td>7</td><td>12</td><td>1</td><td>4</td><td>7</td><td>10</td><td>22</td><td>-12</td></tr>

        <tr><td>D</td><td>1</td><td>São Bernardo</td><td>23</td><td>12</td><td>7</td><td>2</td><td>3</td><td>18</td><td>13</td><td>5</td></tr>
        <tr><td>D</td><td>2</td><td>Palmeiras</td><td>23</td><td>12</td><td>6</td><td>5</td><td>1</td><td>18</td><td>8</td><td>10</td></tr>
        <tr><td>D</td><td>3</td><td>Ponte Preta</td><td>22</td><td>12</td><td>6</td><td>4</td><td>2</td><td>12</td><td>6</td><td>6</td></tr>
        <tr><td>D</td><td>4</td><td>Velo Clube</td><td>13</td><td>12</td><td>3</td><td>4</td><td>5</td><td>12</td><td>16</td><td>-4</td></tr>
      </tbody>
    </table>
  </div>
</body>
</html>
