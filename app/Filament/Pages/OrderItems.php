<?php
namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Order;

class OrderItems extends Page
{
    protected static ?string $slug = 'order-items/{record}';

    protected string $view = 'filament.orders.order-items';

    protected static bool $shouldRegisterNavigation = false;

    public Order $order;

    public function mount($record): void
    {
        $this->order = Order::with('orderItems.product')
            ->where('id', $record)
            ->firstOrFail();
    }

    // 👇 VERY IMPORTANT
    protected function getViewData(): array
    {
        return [
            'order' => $this->order,
        ];
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }
}
