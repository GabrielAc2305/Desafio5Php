<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Atividades PHP - Rifa e Jokempô</title>
  <style>
    :root { --bg:#121a2a; --card:#1c2640; --text:#e9f0ff; --accent:#6eb0ff; --success:#28a745; --danger:#dc3545; --warning:#ffc107; }
    * { box-sizing:border-box; }
    body { margin:0; font-family:Inter, system-ui, sans-serif; background:linear-gradient(130deg,#0d111f,#1e2f58 45%,#101827); color:var(--text); min-height:100vh; }
    .page { max-width:1100px; margin:0 auto; padding:20px; }
    h1 { text-align:center; font-size:2rem; margin-bottom:.2rem; }
    .top { text-align:center; margin-bottom:1rem; color:#dce8ff; }
    .grid { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:8px; }
    .card { background:var(--card); border:1px solid rgba(255,255,255,.06); border-radius:14px; padding:16px; box-shadow:0 8px 24px rgba(0,0,0,.35); }
    .card h2 { margin-top:0; color:#fff; }
    label { display:block; margin:.35rem 0 .1rem; font-weight:600; font-size:.95rem; }
    input[type=text], input[type=number], input[type=submit], button, select { width:100%; padding:.55rem .65rem; border-radius:8px; border:1px solid #2f3f65; background:#111f3b; color:#f4f7ff; font-size:.95rem; }
    input[type=submit], button { margin-top:.65rem; cursor:pointer; border:none; background:linear-gradient(90deg,#2d8cff,#1f6acc); font-weight:700; }
    .small { font-size:.85rem; color:#d4dcff; }
    .tickets { display:flex; flex-wrap:wrap; gap:.65rem; margin-top:12px; }
    .ticket { border:2px dashed #2c7fed; border-radius:10px; background:linear-gradient(180deg,#133270,#0d1d43); padding:.6rem .7rem; min-width:92px; text-align:center; box-shadow:0 6px 20px rgba(0,0,0,.35); }
    .ticket strong { display:block; font-size:1rem; color:#fff; }
    .ticket span { font-size:.85rem; color:#cfdfff; }
    .result { margin-top:.7rem; padding:.6rem .85rem; border-radius:10px; background:#142246; border:1px solid rgba(255,255,255,.08); }
    .win { color:#6eea92; font-weight:700; }
    .lose { color:#ff957c; font-weight:700; }
    .draw { color:#ffd369; font-weight:700; }
    .print-btn { margin-top:10px; display:inline-block; background:#2f9c47; border:1px solid #2f9c47; color:#fff; text-decoration:none; padding:.45rem .9rem; border-radius:8px; transition:.2s; }
    .print-btn:hover { background:#1f7a31; border-color:#1f7a31; }
    .outro { margin-top:.2rem; color:#bad2ff; font-size:.92rem; }
    .fullwidth { grid-column:1/-1; text-align:center; }
    @media (max-width:980px) { .grid { grid-template-columns:1fr; } }
  </style>
</head>
<body>
  <div class="page">
    <h1>Atividades PHP</h1>
    <p class="top">Rifa automática + Jokempô divertido em uma mesma página</p>

    <div class="grid">
      <section class="card">
        <h2>Atividade 1: Gerador de Rifas</h2>
        <form method="POST" action="#rifa">
          <input type="hidden" name="action" value="rifa" />
          <label for="campanha">Nome da campanha / título da rifa</label>
          <input id="campanha" name="campanha" type="text" required placeholder="Rifa Solidária do Bairro" />

          <label for="premio">Prêmio(s)</label>
          <input id="premio" name="premio" type="text" required placeholder="TV, Bicicleta ou Celular" />

          <label for="valor">Valor por bilhete (R$)</label>
          <input id="valor" name="valor" type="text" required placeholder="25.00" />

          <label for="quantidade">Quantidade de bilhetes</label>
          <input id="quantidade" name="quantidade" type="number" min="1" max="999" value="50" required />

          <input type="submit" value="Gerar Rifas" />
        </form>
        <div class="outro">Use o botão imprimir para imprimir os bilhetes visualizados abaixo.</div>

        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'rifa') {
          $campanha = htmlspecialchars(trim($_POST['campanha'] ?? ''));
          $premio = htmlspecialchars(trim($_POST['premio'] ?? ''));
          $valor = htmlspecialchars(trim($_POST['valor'] ?? ''));
          $qnt = intval($_POST['quantidade'] ?? 0);
          if ($qnt <= 0) { echo '<div class="result"><strong>Quantidade inválida. Informe um número maior que 0.</strong></div>'; }
          else {
            echo '<div class="result"><strong>Campanha:</strong> ' . $campanha . '<br><strong>Prêmio(s):</strong> ' . $premio . '<br><strong>Valor:</strong> R$ ' . number_format(floatval(str_replace([','], ['.'], $valor)),2,',','.') . '<br><strong>Gerados:</strong> ' . $qnt . ' bilhetes</div>';
            echo '<div class="tickets" id="bilhetes">';
            for ($i = 1; $i <= $qnt; $i++) {
              $num = str_pad($i, 3, '0', STR_PAD_LEFT);
              echo '<div class="ticket"><strong>RIFA ' . $num . '</strong><span>' . $campanha . '</span></div>';
            }
            echo '</div>';
            echo '<a href="javascript:window.print()" class="print-btn">🖨️ Imprimir bilhetes</a>';
          }
        }
        ?>
      </section>

      <section class="card">
        <h2>Atividade 2: Jokempô (Pedra, Papel, Tesoura)</h2>
        <form method="POST" action="#jogo">
          <input type="hidden" name="action" value="jokempo" />
          <label for="jogada">Escolha sua jogada</label>
          <select id="jogada" name="jogada" required>
            <option value="">-- Escolha --</option>
            <option value="1">Pedra</option>
            <option value="2">Papel</option>
            <option value="3">Tesoura</option>
          </select>
          <input type="submit" value="Jogar" />
        </form>

        <?php
        function nomeJogada($n) {
          return match($n) {
            1 => 'Pedra',
            2 => 'Papel',
            3 => 'Tesoura',
            default => 'Inválido',
          };
        }
        function resultadoJogo($player, $pc) {
          if ($player === $pc) return 'Empate';
          if (($player === 1 && $pc === 3) || ($player === 2 && $pc === 1) || ($player === 3 && $pc === 2)) return 'Vitória';
          return 'Derrota';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'jokempo') {
          $player = intval($_POST['jogada'] ?? 0);
          if (!in_array($player, [1,2,3], true)) {
            echo '<div class="result"><strong>Escolha inválida. Selecione Pedra, Papel ou Tesoura.</strong></div>';
          } else {
            $pc = rand(1,3);
            $res = resultadoJogo($player, $pc);
            $class = $res === 'Vitória' ? 'win' : ($res === 'Derrota' ? 'lose' : 'draw');
            echo '<div class="result">';
            echo '<p><strong>Sua escolha:</strong> ' . nomeJogada($player) . '</p>';
            echo '<p><strong>Computador:</strong> ' . nomeJogada($pc) . '</p>';
            echo '<p class="' . $class . '"><strong>Resultado:</strong> ' . $res . '</p>';
            echo '</div>';
          }
        }
        ?>
      </section>
    </div>

    <div class="fullwidth card">
      <p style="margin:0; text-align:center;">Feito para as atividades: Gerador de rifas com IDs padronizados e jogo simples de jokempô com lógica de comparações.</p>
    </div>
  </div>
</body>
</html>