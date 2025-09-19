<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeedbackConteudo;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    /**
     * Display a listing of the feedback.
     *
     * @return \Illuminate\View\View
     */
    public function index(): View
    {
        $feedbacks = FeedbackConteudo::with([
            'aluno.user', 
            'conteudoGerado.topico'
        ])
        ->latest()
        ->paginate(20);

        return view('admin.feedback.index', compact('feedbacks'));
    }
}