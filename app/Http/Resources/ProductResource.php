<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray($request)
    {
        // Lógica de cores do seu protótipo
        $statusColor = 'preto'; // Normal
        if ($this->manual_status === 'ordered') {
            $statusColor = 'azul'; // Pedido feito
        } elseif ($this->quantity <= $this->min_stock) {
            $statusColor = 'vermelho'; // Crítico
        }

        return [
            'id'         => $this->id,
            'status'     => $statusColor,
            'modelo'     => $this->name,
            'categoria'  => $this->category->name, // Pegamos apenas o nome da categoria
            'quantidade' => $this->quantity,
        ];
    }
}