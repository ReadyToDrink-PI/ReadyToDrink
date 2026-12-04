<?php

namespace App\Http\Requests;

use App\Models\Produto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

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
            'imagens' => ['nullable', 'array', 'max:4'],
            'imagens.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remover_imagens' => ['nullable', 'array'],
            'remover_imagens.*' => ['integer'],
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

    /**
     * Garante no máximo 5 imagens por produto: 1 principal + 4 adicionais.
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $produto = $this->route('produto');
                $novas = count($this->file('imagens', []));

                $remover = collect((array) $this->input('remover_imagens', []))
                    ->map(fn ($id) => (int) $id);

                $existentes = $produto instanceof Produto
                    ? $produto->imagens()->whereNotIn('id', $remover)->count()
                    : 0;

                if ($existentes + $novas > 4) {
                    $validator->errors()->add(
                        'imagens',
                        'Um produto pode ter no máximo 5 imagens (1 principal + 4 adicionais).'
                    );
                }
            },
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
            'imagens.max' => 'Envie no máximo 4 fotos adicionais.',
            'imagens.*.image' => 'Cada arquivo precisa ser uma imagem.',
            'imagens.*.mimes' => 'Use imagens JPG, PNG ou WEBP.',
            'imagens.*.max' => 'Cada imagem adicional pode ter no máximo 2 MB.',
            'imagens.*.uploaded' => 'Não foi possível enviar uma das imagens (ela pode ser maior que o limite do servidor).',
        ];
    }
}
