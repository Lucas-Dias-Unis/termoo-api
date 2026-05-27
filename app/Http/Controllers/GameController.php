<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    
    public function iniciarJogo()
    {
        $dicionario = $this->obterDicionario();
        
        $palavraSecreta = $dicionario[array_rand($dicionario)];

        $jogo = Game::create([
            'palavra_secreta' => mb_strtolower($palavraSecreta, 'UTF-8'),
            'tentativas_restantes' => 6,
            'venceu' => false
        ]);

        return response()->json([
            'idJogo' => $jogo->id,
            'tamanhoPalavra' => 5,
            'tentativasMaximas' => 6
        ], 200);
    }

    
    public function validarTentativa(Request $request, $idJogoUrl = null)
    {
       
        $id = $idJogoUrl ?? $request->idJogo;

       
        if (!$id || !$request->has('palavra')) {
            return response()->json(['erro' => 'Requisição inválida. ID ou palavra ausentes.'], 400);
        }

        $jogo = Game::find($id);

       
        if (!$jogo) {
            return response()->json(['erro' => 'Jogo não encontrado'], 404);
        }

        $palavraTentativa = mb_strtolower($request->palavra, 'UTF-8');
        $dicionario = $this->obterDicionario();

        
        if (mb_strlen($palavraTentativa, 'UTF-8') !== 5 || !in_array($palavraTentativa, $dicionario)) {
            return response()->json([
                'resultado' => [],
                'venceu' => (bool) $jogo->venceu,
                'tentativasRestantes' => (int) $jogo->tentativas_restantes,
                'palavraValida' => false
            ], 400);
        }

       
        if ($jogo->venceu || $jogo->tentativas_restantes <= 0) {
            return response()->json(['erro' => 'O jogo já foi encerrado.'], 400);
        }

       
        $jogo->tentativas_restantes -= 1;

        
        $secretChars = mb_str_split($jogo->palavra_secreta, 1, 'UTF-8');
        $guessChars = mb_str_split($palavraTentativa, 1, 'UTF-8');
        
        $resultado = [];
        $secretPool = $secretChars;

        
        foreach ($guessChars as $i => $letra) {
            if ($letra === $secretChars[$i]) {
                $resultado[$i] = ['letra' => $letra, 'status' => 'correta'];
                $secretPool[$i] = null;
            } else {
                $resultado[$i] = null;
            }
        }

        
        foreach ($guessChars as $i => $letra) {
            if ($resultado[$i] === null) {
                $poolIndex = array_search($letra, $secretPool);
                if ($poolIndex !== false) {
                    $resultado[$i] = ['letra' => $letra, 'status' => 'presente'];
                    $secretPool[$poolIndex] = null;
                } else {
                    $resultado[$i] = ['letra' => $letra, 'status' => 'ausente'];
                }
            }
        }

        ksort($resultado);

        
        $venceu = ($palavraTentativa === $jogo->palavra_secreta);
        if ($venceu) {
            $jogo->venceu = true;
        }

        $jogo->save();

        return response()->json([
            'resultado' => array_values($resultado),
            'venceu' => $venceu,
            'tentativasRestantes' => $jogo->tentativas_restantes,
            'palavraValida' => true
        ], 200);
    }

    
    private function obterDicionario(): array
    {
        $path = storage_path('app/palavras.json');
        
        if (file_exists($path)) {
           
            $conteudo = file_get_contents($path);
            
            
            $dados = json_decode($conteudo, true);
            
            
            if (is_array($dados)) {
               
                return array_map(function ($palavra) {
                    return mb_strtolower(trim($palavra), 'UTF-8');
                }, $dados);
            }
        }

        
    }
}