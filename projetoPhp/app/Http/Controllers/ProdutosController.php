<?php

namespace App\Http\Controllers;

use App\Models\Produtos;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;

class ProdutosController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $registros = Produtos::all();
        
        $contador = $registros->count();

        if ($contador > 0) {
            return response()->json([
                'success' => true,
                'mensagem' => 'Produtos encontrados',
                'data' => $registros,
                'total' => $contador
            ], 200);

        } else {
            return response()->json([
                'success' => false,
                'mensagem' => 'Nenhum produto encontrado',
            ], 404);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'descricao' => 'required',
            'marca' => 'required',
            'preco' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'mensagem' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 400);
        }

        $registros = Produtos::create($request->all());

        if ($registros) {
            return response()->json([
                'success' => true,
                'mensagem' => 'Produtos criados com sucesso',
                'data' => $registros
            ], 201);
        } else {
            return response()->json([
                'success' => false,
                'mensagem' => 'Erro ao criar produto',
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $registros = Produtos::find($id);

        if ($registros) {
            return response()->json([
                'success' => true,
                'mensagem' => 'Produto encontrado',
                'data' => $registros
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'mensagem' => 'Produto não encontrado',
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'descricao' => 'required',
            'marca' => 'required',
            'preco' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'mensagem' => 'Erro de validação',
                'errors' => $validator->errors()
            ], 400);
        } 

        $registrosBanco = Produtos::find($id);
        
        if (!$registrosBanco) {
            return response()->json([
                'success' => false,
                'mensagem' => 'Produto não encontrado',
            ], 404);
        }

        $registrosBanco->nome = $request->nome;
        $registrosBanco->descricao = $request->descricao; 
        $registrosBanco->marca = $request->marca;
        $registrosBanco->preco = $request->preco;

        if ($registrosBanco->save()) {
            return response()->json([
                'success' => true,
                'mensagem' => 'Produto atualizado com sucesso',
                'data' => $registrosBanco
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'mensagem' => 'Erro ao atualizar produto',
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $registros = Produtos::find($id);

        if (!$registros) {
            return response()->json([
                'success' => false,
                'mensagem' => 'Produto não encontrado',
            ], 404);
        }

        if ($registros->delete()) {
            return response()->json([
                'success' => true,
                'mensagem' => 'Produto deletado com sucesso',
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'mensagem' => 'Erro ao deletar produto',
            ], 500);
        }
    }
}