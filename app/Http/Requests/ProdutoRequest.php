<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdutoRequest extends FormRequest
{
    /** Aceita preço digitado como "149,90" ou "1.249,90" e converte para "149.90" / "1249.90" */
    protected function prepareForValidation(): void
    {
        $preco = trim((string) $this->preco);

        if (str_contains($preco, ',')) {
            $preco = str_replace(['.', ','], ['', '.'], $preco);
        }

        $this->merge(['preco' => $preco]);
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'descricao' => ['nullable', 'string', 'max:2000'],
            'preco' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'quantidade' => ['required', 'integer', 'min:0', 'max:1000000'],
            'categoria_id' => ['required', 'exists:categorias,id'],
            'imagem' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // até 2 MB
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
            // Usados nos filtros da página de bebidas
            'estabelecimento' => ['nullable', 'string', 'max:120'],
            'origem' => ['nullable', 'in:nacional,internacional'],
            'ingredientes' => ['nullable', 'string', 'max:255'],
            'restricoes' => ['nullable', 'array'],
            'restricoes.*' => ['in:zero lactose,light,diet'],
        ];
    }

    public function messages(): array
    {
        return [
            'nome.required' => 'Informe o nome do produto.',
            'preco.required' => 'Informe o preço.',
            'preco.numeric' => 'Preço inválido. Exemplo: 149,90',
            'preco.min' => 'O preço não pode ser negativo.',
            'quantidade.required' => 'Informe a quantidade em estoque.',
            'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
            'quantidade.min' => 'A quantidade não pode ser negativa.',
            'quantidade.max' => 'A quantidade é muito alta.',
            'categoria_id.required' => 'Escolha uma categoria.',
            'categoria_id.exists' => 'Categoria inválida.',
            'imagem.image' => 'O arquivo precisa ser uma imagem.',
            'imagem.mimes' => 'Use uma imagem JPG, PNG ou WEBP.',
            'imagem.max' => 'A imagem pode ter no máximo 2 MB.',
            'imagem.uploaded' => 'Não foi possível enviar a imagem (ela pode ser maior que o limite do servidor).',
        ];
    }
}
