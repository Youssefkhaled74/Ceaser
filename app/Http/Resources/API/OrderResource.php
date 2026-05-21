<?php
namespace App\Http\Resources\API;

use Illuminate\Http\Request;
use App\Http\Resources\API\OrderDetailResource;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // Calculate total price and total pieces for the order
        $totalPrice = $this->orderDetails->sum(function ($detail) {
            return $detail->product->price * $detail->quantity;
        });

        $totalPieces = $this->orderDetails->sum(function ($detail) {
            return $detail->quantity;
        });

        // Check if the order is associated with an offer
        $offer = $this->offer; // Assuming you have a relationship between Order and Offer

        // Determine the favorite status based on the order status
        $favorite = $this->status == 1 ? 1 : 0;

        return [
            'id' => $this->id,
            'branch' => $this->branch->name ?? null, // Return the branch name
            'branch_id' => $this->branch_id ?? null, // Add branch_id
            'status' => $this->status ?? 1,
            'created_at' => $this->created_at->format('Y-m-d'),
            'updated_at' => $this->updated_at->format('Y-m-d'),
            'total_price' => $totalPrice,
            'total_pieces' => $totalPieces,
            'remaining_days' => $this->remaining_days ?? 0,
            'order_details' => OrderDetailResource::collection($this->orderDetails),
            'update' => $favorite, // Add the favorite key based on status
            'offer' => $offer ? [
                'id' => $offer->id,
                'offer_type' => $offer->offer_type,
                'product_count' => $offer->product_count,
                'products' => $offer->products->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $product->pivot->quantity ?? 1, // Assuming quantity is stored in the pivot table
                        'car_id' => $product->car_id ?? null, // Add car_id
                        'category_id' => $product->category_id ?? null, // Add category_id
                    ];
                }),
            ] : null,
        ];
    }
}