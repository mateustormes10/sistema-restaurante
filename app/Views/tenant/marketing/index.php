<div class="mb-6">
  <h1 class="font-display text-3xl">Marketing</h1>
  <p class="text-sm text-slate-500">Campanhas WhatsApp, E-mail e SMS · <?= (int)$clientes_count ?> clientes na base</p>
</div>

<div class="grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 bg-white dark:bg-slate-900 rounded-2xl border overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="text-left text-slate-500 border-b dark:border-slate-700">
        <tr><th class="p-3">Campanha</th><th>Canal</th><th>Status</th><th>Quando</th></tr>
      </thead>
      <tbody>
        <?php foreach ($campanhas as $c): ?>
          <tr class="border-b border-slate-100 dark:border-slate-800 align-top">
            <td class="p-3">
              <p class="font-medium"><?= e($c['titulo']) ?></p>
              <p class="text-xs text-slate-500 line-clamp-2"><?= e($c['mensagem']) ?></p>
            </td>
            <td class="uppercase text-xs"><?= e($c['canal']) ?></td>
            <td class="capitalize"><?= e($c['status']) ?></td>
            <td class="text-xs"><?= e($c['enviada_em'] ?? $c['agendada_para'] ?? $c['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$campanhas): ?><tr><td colspan="4" class="p-8 text-center text-slate-400">Nenhuma campanha</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <form method="post" action="<?= url('restaurante/' . $slug . '/marketing') ?>" class="bg-white dark:bg-slate-900 rounded-2xl border p-5 space-y-3 h-fit">
    <?= csrf_field() ?>
    <h2 class="font-semibold">Nova campanha</h2>
    <input name="titulo" required placeholder="Título / promoção" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <select name="canal" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
      <option value="whatsapp">WhatsApp</option>
      <option value="email">E-mail</option>
      <option value="sms">SMS</option>
    </select>
    <textarea name="mensagem" required rows="5" placeholder="Mensagem da promoção, cupom ou novidade" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800"></textarea>
    <input type="datetime-local" name="agendada_para" class="w-full rounded-lg border px-3 py-2 dark:bg-slate-800">
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="enviar_agora" value="1"> Enviar agora (stub — grava logs)</label>
    <button class="w-full py-2.5 rounded-lg bg-brand-600 text-white font-semibold">Criar</button>
    <p class="text-xs text-slate-400">Integração real WhatsApp Business / SMTP / SMS gateway na próxima etapa de integrações.</p>
  </form>
</div>
