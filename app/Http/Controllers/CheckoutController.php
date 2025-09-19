<?php

namespace App\Http\Controllers;

use App\Models\Plano;
use App\Models\Assinatura;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Stripe\Customer;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    public function show(Plano $plano): View|RedirectResponse
    {
        // VERIFICAÇÃO ADICIONADA AQUI
        if ($plano->preco <= 0) {
            return redirect()->route('aluno.solicitacao.create')
                ->with('info', 'Para planos gratuitos, você precisa preencher o formulário de solicitação.');
        }

        return view('checkout.show', compact('plano'));
    }

    public function process(Request $request): RedirectResponse
    {
        $request->validate(['plano_id' => 'required|exists:planos,id']);
        $plano = Plano::findOrFail($request->plano_id);
        $user = auth()->user();
        $aluno = $user->aluno; 

        Stripe::setApiKey(config('services.stripe.secret'));

        if (!$user->stripe_customer_id) {
            $customer = Customer::create([
                'email' => $user->email,
                'name' => $user->first_name . ' ' . $user->last_name,
            ]);
            $user->update(['stripe_customer_id' => $customer->id]);
        }

        $checkout_session = Session::create([
            'payment_method_types' => ['card', 'boleto', 'pix'],
            'customer' => $user->stripe_customer_id,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'brl',
                    'product_data' => [
                        'name' => $plano->nome,
                    ],
                    'unit_amount' => $plano->preco * 100,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'metadata' => [
                'plano_id' => $plano->id,
                'aluno_id' => $aluno->id,
            ],
            'success_url' => route('aluno.checkout.success', [], true) . "?session_id={CHECKOUT_SESSION_ID}",
            'cancel_url' => route('aluno.checkout.cancel', [], true),
        ]);

        return redirect($checkout_session->url);
    }

    public function success(Request $request): RedirectResponse
    {
        Stripe::setApiKey(config('services.stripe.secret'));
        $sessionId = $request->query('session_id');

        try {
            $session = Session::retrieve($sessionId);

            if (!$session || $session->payment_status !== 'paid') {
                return redirect()->route('aluno.planos.index')->with('error', 'Pagamento não confirmado.');
            }

            $planoId = $session->metadata->plano_id;
            $alunoId = $session->metadata->aluno_id;

            $plano = Plano::findOrFail($planoId);
            $aluno = \App\Models\Aluno::findOrFail($alunoId);

            if ($aluno->temAssinaturaAtiva()) {
                return redirect()->route('aluno.dashboard')->with('info', 'Assinatura já estava ativa.');
            }

            Assinatura::create([
                'aluno_id' => $aluno->id,
                'plano_id' => $plano->id,
                'data_inicio' => Carbon::now(),
                'data_fim' => Carbon::now()->addDays($plano->duracao_em_dias),
                'status' => 'ativa',
                'gateway_transacao_id' => $session->id,
            ]);

            return redirect()->route('aluno.dashboard')->with('success', "Parabéns! O plano '{$plano->nome}' foi ativado com sucesso.");

        } catch (\Exception $e) {
            return redirect()->route('aluno.planos.index')->with('error', 'Ocorreu um erro ao verificar o seu pagamento.');
        }
    }

    public function cancel(): RedirectResponse
    {
        return redirect()->route('aluno.planos.index')->with('info', 'A sua compra foi cancelada.');
    }
}