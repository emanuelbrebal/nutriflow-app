<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
</script>

<template>
    <Head title="Política de Privacidade - NutriFlow" />

    <main class="mx-auto max-w-3xl px-6 py-12 text-gray-800">
        <Link :href="route('ladingpage.redirect')" class="text-sm text-green-700 hover:underline">&larr; Voltar ao início</Link>

        <h1 class="mt-4 text-3xl font-bold">Política de Privacidade</h1>

        <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
            <strong>Ambiente de demonstração.</strong> O NutriFlow é um projeto de portfólio. Use somente dados fictícios: não informe dados reais de
            saúde ou de pessoas neste ambiente.
        </div>

        <section class="mt-8 space-y-3">
            <h2 class="text-xl font-semibold">Quais dados coletamos</h2>
            <ul class="list-disc space-y-1 pl-6">
                <li>Cadastro: nome, e-mail, tipo de conta (paciente ou nutricionista) e senha (armazenada apenas em forma de hash).</li>
                <li>Perfil: celular e foto (opcionais); para nutricionistas, CRN e especialidade.</li>
                <li>
                    Dados de saúde do paciente: data de nascimento, sexo biológico, altura, peso, objetivo, nível de atividade, avaliações físicas e
                    plano alimentar.
                </li>
                <li>
                    Registros de consentimento (tipo, versão do texto, data de aceite e de revogação) e pedidos de vínculo entre paciente e
                    nutricionista.
                </li>
            </ul>
        </section>

        <section class="mt-8 space-y-3">
            <h2 class="text-xl font-semibold">Para que usamos</h2>
            <p>
                Apenas para o acompanhamento nutricional dentro da aplicação: permitir que o nutricionista vinculado registre avaliações e planos e
                que o paciente os acompanhe.
            </p>
        </section>

        <section class="mt-8 space-y-3">
            <h2 class="text-xl font-semibold">Base legal</h2>
            <p>
                Dados de saúde são dados pessoais sensíveis. O tratamento se baseia no <strong>consentimento</strong> do titular (LGPD, art. 11,
                inciso II, alínea "a"), registrado no cadastro do paciente e no aceite do vínculo com o nutricionista. O nutricionista só acessa os
                dados do paciente enquanto houver vínculo aceito e consentimento ativo.
            </p>
        </section>

        <section class="mt-8 space-y-3">
            <h2 class="text-xl font-semibold">Seus direitos</h2>
            <p>
                Você pode confirmar a existência de tratamento, acessar, corrigir e eliminar seus dados, e revogar o consentimento a qualquer momento
                (LGPD, art. 18). Ao desvincular o nutricionista, o acesso dele aos seus dados é revogado.
            </p>
        </section>

        <section class="mt-8 space-y-3">
            <h2 class="text-xl font-semibold">Como excluir sua conta</h2>
            <p>
                Em <em>Minha Conta</em>, use "Excluir conta" e confirme com a sua senha. Para pacientes, avaliações, medidas, protocolos, refeições,
                diário, consentimentos, pedidos de vínculo e fotos são apagados. Para nutricionistas, os pacientes são desvinculados (os dados deles
                permanecem com eles) e a foto é apagada. Em ambos os casos, o registro de usuário é anonimizado (nome, e-mail e celular originais
                deixam de existir) e a conta não pode mais ser usada para entrar.
            </p>
        </section>

        <section class="mt-8 space-y-3">
            <h2 class="text-xl font-semibold">Limite sobre cópias de segurança</h2>
            <p>
                Cópias de segurança do banco de dados, se existirem, podem conter os dados por um período limitado até serem sobrescritas pela rotina
                de retenção. Elas não são usadas para restaurar contas excluídas.
            </p>
        </section>

        <section class="mt-8 space-y-3">
            <h2 class="text-xl font-semibold">Compartilhamento</h2>
            <p>Os dados não são vendidos nem compartilhados com terceiros para fins de marketing.</p>
        </section>
    </main>
</template>
